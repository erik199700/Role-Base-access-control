<?php

namespace App\Policies\Admin\User;

use App\Models\User;

class UserPolicy
{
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
        if (! $user->hasPermissionTo('view-user')) {
            return false;
        }

        // Akun admin tidak dapat dibuka oleh admin lain melalui pengelolaan user.
        if ($model->hasRole('admin')) {
            return $user->is($model);
        }

        return $user->hasRole('admin') || $user->is($model);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('create-user');
    }

    public function edit(User $user, User $model): bool
    {
        // Admin boleh mengubah user biasa; user lain hanya dapat mengubah dirinya sendiri.
        return ! $model->hasRole('admin')
            && $user->hasPermissionTo('edit-user')
            && ($user->hasRole('admin') || $user->is($model));
    }


    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return ! $model->hasRole('admin')
            && $user->hasPermissionTo('edit-user')
            && ($user->hasRole('admin') || $user->is($model));
    }

    public function editProfile(User $user, User $profile): bool
    {
        // Pengaturan profil hanya berlaku untuk akun yang sedang login.
        return $user->is($profile)
            && $user->hasPermissionTo('setting-profiles');
    }

    public function updateProfile(User $user, User $profile): bool
    {
        return $user->is($profile)
            && $user->hasPermissionTo('setting-profiles');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Mencegah penghapusan akun sendiri maupun akun admin.
        return $user->hasRole('admin')
            && $user->hasPermissionTo('delete-user')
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
        // Role hanya dapat dikelola admin untuk user lain yang bukan admin.
        return $user->hasRole('admin')
            && $user->hasPermissionTo('user-edit-role')
            && ! $user->is($targetUser)
            && ! $targetUser->hasRole('admin');
    }

}
