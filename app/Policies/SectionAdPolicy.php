<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\SectionAd;
use App\Models\User;

class SectionAdPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any SectionAd');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SectionAd $sectionad): bool
    {
        return $user->checkPermissionTo('view SectionAd');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create SectionAd');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SectionAd $sectionad): bool
    {
        return $user->checkPermissionTo('update SectionAd');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SectionAd $sectionad): bool
    {
        return $user->checkPermissionTo('delete SectionAd');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, SectionAd $sectionad): bool
    {
        return $user->checkPermissionTo('restore SectionAd');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, SectionAd $sectionad): bool
    {
        return $user->checkPermissionTo('force-delete SectionAd');
    }
}
