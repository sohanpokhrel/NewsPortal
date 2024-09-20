<?php

namespace App\Policies;

use Illuminate\Auth\Access\Response;
use App\Models\Seo;
use App\Models\User;

class SeoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->checkPermissionTo('view-any Seo');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Seo $seo): bool
    {
        return $user->checkPermissionTo('view Seo');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->checkPermissionTo('create Seo');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Seo $seo): bool
    {
        return $user->checkPermissionTo('update Seo');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Seo $seo): bool
    {
        return $user->checkPermissionTo('delete Seo');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Seo $seo): bool
    {
        return $user->checkPermissionTo('restore Seo');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Seo $seo): bool
    {
        return $user->checkPermissionTo('force-delete Seo');
    }
}
