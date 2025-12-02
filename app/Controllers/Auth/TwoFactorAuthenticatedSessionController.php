<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Entities\User;
use App\Libraries\TwoFactorAuthentication;
use App\Models\UserModel;
use Fluent\Auth\Facades\Auth;
use Inertia\Inertia;

class TwoFactorAuthenticatedSessionController extends BaseController
{
    protected $twoFactor;

    protected $userModel;

    public function __construct()
    {
        $this->twoFactor = new TwoFactorAuthentication;
        $this->userModel = new UserModel;
    }

    /**
     * Show 2FA challenge page
     */
    public function challenge()
    {
        if (! session()->get('login.id')) {
            return redirect()->to('/login');
        }

        return Inertia::render('auth/two-factor-challenge');
    }

    /**
     * Verify 2FA code during login
     */
    public function verify()
    {
        $userId = session()->get('login.id');
        if (! $userId) {
            session()->setFlashdata('error', 'Session expired');

            return redirect()->to('/login');
        }

        // Validate input
        if (
            ! $this->validate([
                'code' => 'required_without[recovery_code]',
                'recovery_code' => 'permit_empty|required_without[code]',
            ])
        ) {
            return redirect()->back()->withInput();
        }

        $code = $this->request->getVar('code');
        $recovery = $this->request->getVar('recovery_code');

        try {
            $verified = false;

            /** @var User $user */
            $user = Auth::getProvider()->findById($userId);
            if (! $user) {
                throw new \Exception('User not found');
            }

            if (! $user->hasEnabledTwoFactorAuthentication()) {
                session()->setFlashdata('error', '2FA not enabled');

                return redirect()->back();
            }

            if (strlen($recovery) > 0) {
                // Verify recovery code
                $recoveryCodes = $user->recoveryCodes();
                if ($recoveryCodes && $this->twoFactor->verifyRecoveryCode($recovery, $recoveryCodes)) {
                    $verified = true;
                    // Remove used recovery code
                    $user->replaceRecoveryCode($recovery);
                }
            } else {
                // Validate TOTP code format
                if (! preg_match('/^\d{6}$/', $code)) {
                    $this->validator->setError('code', 'Invalid code format');

                    return redirect()->back()->withInput();
                }

                // Verify TOTP code
                $secret = $user->secret();
                $verified = $this->twoFactor->verify($secret, $code, 2);
            }

            if (! $verified) {
                if (strlen($recovery) > 0) {
                    $this->validator->setError('recovery_code', 'The provided two factor recovery code was invalid.');
                } else {
                    $this->validator->setError('code', 'The provided two factor authentication code was invalid.');
                }

                return redirect()->back()->withInput();
            }

            // Complete login
            Auth::login($user, (bool) session()->get('login.remember'));

            session()->remove('login.id');
            session()->remove('login.remember');

            return redirect()->to('/dashboard');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'An error occurred. Please try again.');

            return redirect()->back();
        }
    }
}
