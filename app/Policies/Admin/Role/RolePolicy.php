<?php

namespace App\Policies\Admin\Role;

use App\Models\Role;
use App\Models\User;

class RolePolicy
{
    public function before(User $user, string $ability): bool|null
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-role');
    }

    public function view(User $user, Role $role): bool
    {
        return $user->hasPermissionTo('view-role')
            && $user->roles()->whereKey($role->getKey())->exists();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Role $role): bool
    {
        return false;
    }

    public function delete(User $user, Role $role): bool
    {
        return false;
    }

    public function editPermissions(User $user, Role $role): bool
    {
        return false;
    }

    public function updatePermissions(User $user, Role $role): bool
    {
        return false;
    }
}
