<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderItemPolicy extends BasePolicy
{
    const RESOURCE_NAME = 'Order-item';

    /**
     * Determine whether the user can view any models.
     *
     * @param User $user
     * @return Response|bool
     */
    public function viewAny(User $user): Response|bool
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
     * @param OrderItem $orderItem
     * @return Response
     */
    public function view(User $user, OrderItem $orderItem): Response
    {
        //Get client with matching email to current user, check if orderItem related
        $isClientsOrder = $this->userHasOrderItem($user, $orderItem);

        return $this->respond(
            $isClientsOrder || $user->inRoles(...User::WDT_ROLES)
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
     * @param OrderItem $orderItem
     * @return Response
     */
    public function update(User $user, OrderItem $orderItem): Response
    {
        return $this->respond(
            $user->inRoles(...User::ADMIN_ROLES)
            ,'update'
        );
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param OrderItem $orderItem
     * @return Response
     */
    public function delete(User $user, OrderItem $orderItem): Response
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
     * @param OrderItem $orderItem
     * @return Response
     */
    public function restore(User $user, OrderItem $orderItem): Response
    {
        return $this->deny('Restoration is not permitted through the Dashboard.');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param OrderItem $orderItem
     * @return Response
     */
    public function forceDelete(User $user, OrderItem $orderItem): Response
    {
        return $this->deny('Force-delete is not permitted through the Dashboard.');
    }

    /**
     * Check if current user has current OrderItem as child
     *
     * @param User $user
     * @param OrderItem $orderItem
     * @return bool
     */
    protected function userHasOrderItem(User $user, OrderItem $orderItem): bool
    {
        return Client::whereEmail($user->email)
            ->first()
            ->isOrderItemChild($orderItem->id);
    }
}
