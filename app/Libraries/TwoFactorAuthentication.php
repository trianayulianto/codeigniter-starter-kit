<?php

namespace App\Libraries;

use PragmaRX\Google2FA\Google2FA;

class TwoFactorAuthentication
{
    protected $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA;
    }

    /**
     * Generate a new secret key
     */
    public function generateSecretKey(): string
    {
        return $this->google2fa->generateSecretKey();
    }

    /**
     * Verify the code with window tolerance
     */
    public function verify(string $secret, string $code, int $window = 1): bool
    {
        return $this->google2fa->verifyKey($secret, $code, $window);
    }

    /**
     * Generate recovery codes
     */
    public function generateRecoveryCodes(int $count = 8): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = $this->generateRandomCode();
        }

        return $codes;
    }

    /**
     * Generate a random recovery code
     */
    protected function generateRandomCode(): string
    {
        return RecoveryCode::generate();
    }

    /**
     * Verify recovery code
     */
    public function verifyRecoveryCode(string $code, array $recoveryCodes): bool
    {
        foreach ($recoveryCodes as $hashedCode) {
            if (hash_equals($code, $hashedCode)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Set window for verification (default is 1 = 30 seconds before and after)
     */
    public function setWindow(int $window): void
    {
        $this->google2fa->setWindow($window);
    }

    /**
     * Get the secret key length
     */
    public function getKeyLength(): int
    {
        return 16; // Default length for Google2FA
    }
}
