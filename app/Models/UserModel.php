<?php

namespace App\Models;

use App\Entities\User;
use App\Libraries\TwoFactorAuthentication;
use CodeIgniter\Model;
use Faker\Generator;
use Fluent\Auth\Contracts\UserProviderInterface;
use Fluent\Auth\Traits\UserProviderTrait;

class UserModel extends Model implements UserProviderInterface
{
    use UserProviderTrait;

    /**
     * Name of database table
     *
     * @var string
     */
    protected $table = 'users';

    /**
     * The format that the results should be returned as.
     * Will be overridden if the as* methods are used.
     *
     * @var User
     */
    protected $returnType = User::class;

    /**
     * An array of field names that are allowed
     * to be set by the user in inserts/updates.
     *
     * @var array
     */
    protected $allowedFields = [
        'email',
        'username',
        'password',
        'email_verified_at',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    /**
     * If true, will set created_at, and updated_at
     * values during insert and update routines.
     *
     * @var bool
     */
    protected $useTimestamps = true;

    /**
     * Generate fake data.
     *
     * @return array
     */
    public function fake(Generator &$faker)
    {
        return [
            'email' => $faker->email,
            'username' => $faker->userName,
            'password' => 'secret',
        ];
    }

    /**
     * Confirm two factor authentication
     */
    public function confirmTwoFactor(int $userId): bool
    {
        return $this->update($userId, [
            'two_factor_confirmed_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Disable two factor authentication
     */
    public function disableTwoFactor(int $userId): bool
    {
        return $this->update($userId, [
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);
    }
}
