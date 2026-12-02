<?php

namespace App\Policies\Admin\Role;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-role');
    }

    public function view(User $user, Role $role): bool
    {
        // Admin dapat melihat semua role; pengguna lain hanya melihat role yang dimilikinya.
        return $user->hasPermissionTo('view-role')
            && ($user->hasRole('admin')
                || $user->roles()->whereKey($role->getKey())->exists());
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('create-role');
    }

    public function update(User $user, Role $role): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('edit-role');
    }

    public function delete(User $user, Role $role): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('delete-role');
    }

    public function editPermissions(User $user, Role $role): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('role-edit-permission');
    }

    // Permission yang sama melindungi tampilan form dan penyimpanan perubahan.
    public function updatePermissions(User $user, Role $role): bool
    {
        return $user->hasRole('admin')
            && $user->hasPermissionTo('role-edit-permission');
    }
}
