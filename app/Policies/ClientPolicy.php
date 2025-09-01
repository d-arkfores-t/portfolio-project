<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class ClientPolicy extends BasePolicy
{
    const RESOURCE_NAME = 'Client';

    /**
     * Determine whether the user can view any models.
     *
     * @param User $user
     * @return Response
     */
    public function viewAny(User $user): Response
    {
        //If user is WDT employee
        return $this->respond(
            $user->inRoles(...User::WDT_ROLES)
            ,'view'
        );
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param User $user
     * @param Client $client
     * @return Response
     */
    public function view(User $user, Client $client): Response
    {
        return $this->respond(
            $this->userCanCRUD($user, $client)
            ,'view'
        );
    }

    /**
     * Determine whether the user can create models.
     *
     * @param User $user
     * @return Response
     */
    public function create(User $user): Response
    {
        return $this->respond(
            $user->inRoles(...User::ADMIN_ROLES)
            ,'create'
        );
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param User $user
     * @param Client $client
     * @return Response
     */
    public function update(User $user, Client $client): Response
    {
        return $this->respond(
            $this->userCanCRUD($user, $client)
            ,'update'
        );
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Client $client
     * @return Response
     */
    public function delete(User $user, Client $client): Response
    {
        return $this->respond(
            $user->inRoles(...User::ADMIN_ROLES)
            ,'delete'
        );
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param User $user
     * @param Client $client
     * @return Response
     */
    public function restore(User $user, Client $client): Response
    {
        return $this->deny('Restoration is not permitted through the Dashboard.');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Client $client
     * @return Response
     */
    public function forceDelete(User $user, Client $client): Response
    {
        return $this->deny('Force-delete is not permitted through the Dashboard.');
    }

    /**
     * Reusable permission check for either own resource, or WDT employee
     *
     * @param User $user
     * @param Client $client
     * @return bool
     */
    protected function userCanCRUD(User $user, Client $client): bool
    {
        //If client belongs to user OR user is WDT employee
        return $client->email === $user->email
            || $user->inRoles(...User::WDT_ROLES);
    }
}
