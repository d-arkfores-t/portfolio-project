<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

abstract class BasePolicy
{
    use HandlesAuthorization;

    const RESOURCE_NAME = 'resource';

    protected function respond(bool $isAuthorised, string $action = 'interact with'): Response
    {
        if ($isAuthorised) {
            return $this->allow();
        } else {
            $message = "You don't have permission to $action this " . static::RESOURCE_NAME;
            return $this->deny($message, 403);
        }
    }
}
