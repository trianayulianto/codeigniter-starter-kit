<?php

namespace App\Libraries;

use function random_string;

class RecoveryCode
{
    /**
     * Generate a new recovery code.
     *
     * @return string
     */
    public static function generate()
    {
        return random_string('alnum', 10).'-'.random_string('alnum', 10);
    }
}
