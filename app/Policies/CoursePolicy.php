<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CoursePolicy extends BasePolicy
{
    const RESOURCE_NAME = 'Course';

    /**
     * Determine whether the user can view any models.
     *
     * @param User $user
     * @return Response
     */
    public function viewAny(User $user): Response
    {
        return $this->respond(
            $user->inRoles(...User::AUTHENTICATED_ROLES)
            ,'view'
        );
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param User $user
     * @param Course $course
     * @return Response
     */
    public function view(User $user, Course $course): Response
    {
        return $this->respond(
            $user->inRoles(...User::AUTHENTICATED_ROLES)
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
     * @param Course $course
     * @return Response
     */
    public function update(User $user, Course $course): Response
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
     * @param Course $course
     * @return Response
     */
    public function delete(User $user, Course $course): Response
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
     * @param Course $course
     * @return Response
     */
    public function restore(User $user, Course $course): Response
    {
        return $this->deny('Restoration is not permitted through the Dashboard.');
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param User $user
     * @param Course $course
     * @return Response
     */
    public function forceDelete(User $user, Course $course): Response
    {
        return $this->deny('Force-delete is not permitted through the Dashboard.');
    }
}
