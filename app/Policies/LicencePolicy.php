<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class LicencePolicy extends BasePolicy
{
    /**
     * Determine whether the user can reset the licence.
     */
    public function reset(User $user): Response
    {
        return $this->respond(
            $user->inRoles(...User::ADMIN_ROLES)
            ,'reset'
        );
    }
}
