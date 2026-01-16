<?php

namespace App\Entities;

use App\Entities\Traits\HidesAttributes;
use App\Entities\Traits\TwoFactorAuthenticatable;
use CodeIgniter\Entity\Entity;
use Fluent\Auth\Contracts\AuthenticatorInterface;
use Fluent\Auth\Contracts\AuthorizableInterface;
use Fluent\Auth\Contracts\HasAccessTokensInterface;
use Fluent\Auth\Contracts\ResetPasswordInterface;
use Fluent\Auth\Contracts\VerifyEmailInterface;
use Fluent\Auth\Facades\Hash;
use Fluent\Auth\Traits\AuthenticatableTrait;
use Fluent\Auth\Traits\AuthorizableTrait;
use Fluent\Auth\Traits\CanResetPasswordTrait;
use Fluent\Auth\Traits\HasAccessTokensTrait;
use Fluent\Auth\Traits\MustVerifyEmailTrait;

class User extends Entity implements AuthenticatorInterface, AuthorizableInterface, HasAccessTokensInterface, ResetPasswordInterface, VerifyEmailInterface
{
    use AuthenticatableTrait;
    use AuthorizableTrait;
    use CanResetPasswordTrait;
    use HasAccessTokensTrait;
    use HidesAttributes;
    use MustVerifyEmailTrait;
    use TwoFactorAuthenticatable;

    /**
     * Array of field names and the type of value to cast them as
     * when they are accessed.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'two_factor_confirmed_at' => 'datetime',
    ];

    /**
     * Fields that should be hidden from serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Fill set password hash.
     *
     * @return $this
     */
    public function setPassword(string $password)
    {
        $this->attributes['password'] = Hash::make($password);

        return $this;
    }

    /**
     * Save the entity.
     */
    public function save(): bool
    {
        $userModel = new \App\Models\UserModel;

        return $userModel->save($this);
    }

    /**
     * Delete the entity.
     */
    public function delete(): bool
    {
        $userModel = new \App\Models\UserModel;

        return $userModel->delete($this->id);
    }
}
