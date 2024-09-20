<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\FixedAd;
use App\Models\User;

class FixedAdPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any FixedAd');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, FixedAd $fixedad): bool
    {
        return $user->checkPermissionTo('view FixedAd');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create FixedAd');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, FixedAd $fixedad): bool
    {
        return $user->checkPermissionTo('update FixedAd');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, FixedAd $fixedad): bool
    {
        return $user->checkPermissionTo('delete FixedAd');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, FixedAd $fixedad): bool
    {
        return $user->checkPermissionTo('restore FixedAd');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, FixedAd $fixedad): bool
    {
        return $user->checkPermissionTo('force-delete FixedAd');
    }
}
