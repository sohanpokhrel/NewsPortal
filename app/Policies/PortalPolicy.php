<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Portal;
use App\Models\User;

class PortalPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Portal');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Portal $portal): bool
    {
        return $user->checkPermissionTo('view Portal');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Portal');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Portal $portal): bool
    {
        return $user->checkPermissionTo('update Portal');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Portal $portal): bool
    {
        return $user->checkPermissionTo('delete Portal');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Portal $portal): bool
    {
        return $user->checkPermissionTo('restore Portal');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Portal $portal): bool
    {
        return $user->checkPermissionTo('force-delete Portal');
    }
}
