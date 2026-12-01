<?php

namespace App\Policies\Admin\Permission;

use App\Models\Permission;
use App\Models\User;

class PermissionPolicy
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
        return $user->hasPermissionTo('view-permission');
    }

    public function view(User $user, Permission $permission): bool
    {
        return $user->hasPermissionTo('view-permission')
            && $user->roles()
                ->whereHas('permissions', function ($query) use ($permission): void {
                    $query->whereKey($permission->getKey());
                })
                ->exists();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Permission $permission): bool
    {
        return false;
    }

    public function delete(User $user, Permission $permission): bool
    {
        return false;
    }
}
