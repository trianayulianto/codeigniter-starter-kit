<?php

namespace App\Entities\Traits;

use App\Libraries\RecoveryCode;
use App\Models\UserModel;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use PragmaRX\Google2FA\Google2FA;

trait TwoFactorAuthenticatable
{
    /**
     * Fill set two_factor_secret hash.
     *
     * @return $this
     */
    public function setTwoFactorSecret(string $secret)
    {
        $this->attributes['two_factor_secret'] = base64_encode((service('encrypter'))->encrypt($secret));

        return $this;
    }

    /**
     * Fill set two_factor_secret hash.
     *
     * @return $this
     */
    public function setTwoFactorRecoveryCodes(array $codes)
    {
        $this->attributes['two_factor_recovery_codes'] = base64_encode((service('encrypter'))->encrypt(json_encode($codes)));

        return $this;
    }

    /**
     * Determine if two-factor authentication has been enabled.
     *
     * @return bool
     */
    public function hasEnabledTwoFactorAuthentication()
    {
        if (config('Auth')->twoFactor) {
            return ! is_null($this->two_factor_secret) && ! is_null($this->two_factor_confirmed_at);
        }

        return ! is_null($this->two_factor_secret);
    }

    /**
     * Get the user's two factor authentication secret.
     *
     * @return string
     */
    public function secret()
    {
        return service('encrypter')->decrypt(base64_decode($this->two_factor_secret));
    }

    /**
     * Get the user's two factor authentication recovery codes.
     *
     * @return array
     */
    public function recoveryCodes()
    {
        return json_decode((service('encrypter'))->decrypt(base64_decode($this->two_factor_recovery_codes)), true);
    }

    /**
     * Replace the given recovery code with a new one in the user's stored codes.
     *
     * @param  string  $code
     * @return void
     */
    public function replaceRecoveryCode($code)
    {
        $userModel = model(UserModel::class);

        $replaceData = str_replace(
            $code, RecoveryCode::generate(), (service('encrypter'))->decrypt(base64_decode($this->two_factor_recovery_codes))
        );

        $this->fill([
            'two_factor_recovery_codes' => json_decode($replaceData),
        ]);

        $userModel->save($this);
    }

    /**
     * Get the QR code SVG of the user's two factor authentication QR code URL.
     *
     * @return string
     */
    public function twoFactorQrCodeSvg()
    {
        $svg = (new Writer(
            new ImageRenderer(
                new RendererStyle(200, 4, null, null),
                new SvgImageBackEnd
            )
        ))->writeString($this->twoFactorQrCodeUrl());

        return trim(substr($svg, strpos($svg, "\n") + 1));
    }

    /**
     * Generate QR code as inline SVG (base64)
     */
    public function twoFactorQrCodeInline(): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode($this->twoFactorQrCodeSvg());
    }

    /**
     * Get the two factor authentication QR code URL.
     *
     * @return string
     */
    public function twoFactorQrCodeUrl()
    {
        return (new Google2FA)->getQRCodeUrl(
            config('App')->appName,
            $this->email,
            (service('encrypter'))->decrypt(base64_decode($this->two_factor_secret))
        );
    }
}
