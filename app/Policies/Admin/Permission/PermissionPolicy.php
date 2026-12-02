<?php

namespace App\Policies\Admin\Permission;

use App\Models\Permission;
use App\Models\User;

class PermissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-permission');
    }

    public function view(User $user, Permission $permission): bool
    {
        // Admin melihat semua permission; pengguna lain hanya melihat permission dari role-nya.
        return $user->hasPermissionTo('view-permission')
            && ($user->hasRole('admin')
                || $user->roles()
                    ->whereHas('permissions', function ($query) use ($permission): void {
                        $query->whereKey($permission->getKey());
                    })
                    ->exists());
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('create-permission');
    }

    public function update(User $user, Permission $permission): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('edit-permission');
    }

    public function delete(User $user, Permission $permission): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('delete-permission');
    }
}
