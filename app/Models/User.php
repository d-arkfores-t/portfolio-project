<?php

namespace App\Models;

use App\Enums\UserRolesEnum;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;


class User extends Authenticatable
{
    use HasApiTokens, Notifiable;
    const TABLE_NAME = 'users';

    const AUTHENTICATED_ROLES = [
        UserRolesEnum::CLIENT,
        UserRolesEnum::LMS_ADMIN,
        UserRolesEnum::DEVOPS,
        UserRolesEnum::ADMIN,
    ];
    const WDT_ROLES = [
        UserRolesEnum::LMS_ADMIN,
        UserRolesEnum::DEVOPS,
        UserRolesEnum::ADMIN,
    ];
    const DEPLOYMENT_ROLES = [
        UserRolesEnum::DEVOPS,
        UserRolesEnum::ADMIN,
    ];
    const ADMIN_ROLES = [
        UserRolesEnum::LMS_ADMIN,
        UserRolesEnum::ADMIN,
    ];

    // Rest omitted for brevity

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function isRole(UserRolesEnum $role): bool
    {
        return $this->role === $role->value;
    }

    /**
     * @param UserRolesEnum[] $roles
     * @return bool
     */
    public function inRoles(UserRolesEnum ...$roles): bool
    {
        return in_array(
            UserRolesEnum::from($this->role),
            $roles
        );
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * @param UserRolesEnum[] $roles
     * @return bool
     */
    public function notInRoles(UserRolesEnum ...$roles): bool
    {
        return !$this->inRoles(...$roles);
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}
