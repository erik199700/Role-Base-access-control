<?php

namespace App\Policies\Admin\User;

use App\Models\User;

class UserPolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if (in_array($ability, ['editRoles', 'updateRoles', 'editProfile', 'updateProfile'], true)) {
            return null;
        }

        if (
            $user->hasRole('admin')
            && ! in_array($ability, ['view', 'edit', 'update', 'delete'], true)
        ) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-user');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        if ($model->hasRole('admin')) {
            return $user->is($model);
        }

        return $user->hasRole('admin')
            || ($user->hasPermissionTo('view-user') && $user->is($model));
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-user');
    }

    public function edit(User $user, User $model): bool
    {
        return ! $model->hasRole('admin')
            && ($user->hasRole('admin')
                || ($user->hasPermissionTo('edit-user') && $user->is($model)));
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return ! $model->hasRole('admin')
            && ($user->hasRole('admin')
                || ($user->hasPermissionTo('edit-user') && $user->is($model)));
    }

    public function editProfile(User $user, User $profile): bool
    {
        return $user->is($profile)
            && $user->hasPermissionTo('setting-profiles');
    }

    public function updateProfile(User $user, User $profile): bool
    {
        return $user->is($profile)
            && $user->hasPermissionTo('update-profiles');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        return $user->hasRole('admin')
            && ! $user->is($model)
            && ! $model->hasRole('admin');
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return false;
    }
    public function editRoles(User $user, User $targetUser): bool
    {
        return $this->canManageRoles($user, $targetUser);
    }

    public function updateRoles(User $user, User $targetUser): bool
    {
        return $this->canManageRoles($user, $targetUser);
    }

    private function canManageRoles(User $user, User $targetUser): bool
    {
        if ($user->is($targetUser) || $targetUser->hasRole('admin')) {
            return false;
        }

        return $user->hasRole('admin');
    }

}
