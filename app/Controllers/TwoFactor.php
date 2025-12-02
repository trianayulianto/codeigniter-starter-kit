<?php

namespace App\Controllers;

use App\Entities\User;
use App\Libraries\TwoFactorAuthentication;
use App\Models\UserModel;
use Inertia\Inertia;

class TwoFactor extends BaseController
{
    protected User $user;

    protected $twoFactor;

    protected $userModel;

    public function __construct()
    {
        $this->user = auth()->user();
        $this->twoFactor = new TwoFactorAuthentication;
        $this->userModel = new UserModel;
    }

    /**
     * Enable 2FA
     */
    public function enable()
    {
        $user = $this->user;
        if (! $user) {
            return redirect()->to('/login');
        }

        try {
            // Generate secret & codes
            $secret = $this->twoFactor->generateSecretKey();
            $codes = $this->twoFactor->generateRecoveryCodes();

            // Store secret (unconfirmed)
            $user->two_factor_secret = $secret;
            $user->two_factor_recovery_codes = $codes;
            $user->two_factor_enabled_at = null;

            $this->userModel->save($user);

            session()->setFlashdata('success', '2FA enabled successfully');

            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to enable 2FA');
        }
    }

    /**
     * Show 2FA QR Code
     */
    public function showQRCode()
    {
        $user = $this->user;
        if (! $user) {
            return redirect()->to('/login');
        }

        $secret = $user->secret();

        if (! $secret) {
            return redirect()->back()->with('error', '2FA not enabled');
        }

        return $this->response->setJSON([
            'svg' => $user->twoFactorQrCodeSvg(),
            'url' => $user->twoFactorQrCodeUrl(),
        ]);
    }

    /**
     * Confirm 2FA with verification code
     */
    public function confirm()
    {
        $user = $this->user;
        if (! $user) {
            return redirect()->to('/login');
        }

        $code = $this->request->getVar('code');

        // Validate input
        if (empty($code) || ! preg_match('/^\d{6}$/', $code)) {
            $this->validator->setError('code', 'Invalid code format. Please enter 6 digits.');

            return redirect()->back()->withInput();
        }

        $secret = $user->secret();

        if (! $secret) {
            $this->validator->setError('secret', '2FA not initialized');

            return redirect()->back()->withInput();
        }

        try {
            // Verify code with window tolerance
            if (! $this->twoFactor->verify($secret, $code, 2)) {
                $this->validator->setError('code', 'Invalid verification code');

                return redirect()->back()->withInput();
            }

            // Confirm 2FA
            $this->userModel->confirmTwoFactor($user->id);

            session()->setFlashdata('sucess', '2FA enabled successfully.');

            return redirect()->back();
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'An error occurred. Please try again.');

            return redirect()->back();
        }
    }

    /**
     * Disable 2FA
     */
    public function disable()
    {
        $user = $this->user;
        if (! $user) {
            return redirect()->to('/login');
        }

        try {
            $this->userModel->disableTwoFactor($user->id);

            session()->setFlashdata('success', '2FA disabled successfully');

            return redirect()->back();
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'An error occurred. Please try again.');

            return redirect()->back();
        }
    }

    /**
     * Show 2FA recovery codes
     */
    public function showRecoveryCodes()
    {
        $user = $this->user;
        if (! $user) {
            return redirect()->to('/login');
        }

        $recoveryCodes = $user->recoveryCodes();

        return $this->response->setJSON($recoveryCodes);
    }

    /**
     * Regenerate recovery codes
     */
    public function regenerateRecoveryCodes()
    {
        $user = $this->user;
        if (! $user) {
            return redirect()->to('/login');
        }

        if (! $user->hasEnabledTwoFactorAuthentication()) {
            return redirect()->back()->with('error', '2FA not enabled');
        }

        try {
            $codes = $this->twoFactor->generateRecoveryCodes();

            // restore recovery codes
            $user->two_factor_recovery_codes = $codes;

            $this->userModel->save($user);

            session()->setFlashdata('success', 'Recovery codes regenerated successfully');

            return redirect()->back();
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'An error occurred. Please try again.');

            return redirect()->back();
        }
    }

    /**
     * show secret key
     */
    public function showSecretKey()
    {
        $user = $this->user;
        if (! $user) {
            return redirect()->to('/login');
        }

        return $this->response->setJSON([
            'secretKey' => $user->secret(),
        ]);
    }
}
