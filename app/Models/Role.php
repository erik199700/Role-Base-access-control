<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Concerns\HasSearch;

class Role extends Model
{
    use HasSearch;

    protected function getSearchableColumns(): array
    {
        return ['nama', 'slug'];
    }

    protected $fillable = [
        'nama',
        'slug',
    ];

   

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles', 'role_id', 'user_id');
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    public function givePermissionTo(Permission|string $permission): void
    {
        $permissionModel = $permission instanceof Permission
            ? $permission
            : Permission::where('slug', $permission)->firstOrFail();

        $this->permissions()->syncWithoutDetaching([$permissionModel->id]);
        $this->unsetRelation('permissions');
    }

    public function revokePermissionTo(Permission|string $permission): void
    {
        $permissionModel = $permission instanceof Permission
            ? $permission
            : Permission::where('slug', $permission)->firstOrFail();

        $this->permissions()->detach($permissionModel->id);
        $this->unsetRelation('permissions');
    }

    public function syncPermissions(array $permissionIds): void
    {
        $this->permissions()->sync($permissionIds);
        $this->unsetRelation('permissions');
    }

    public function hasPermissionTo(string $permission): bool
    {
        if (
            $this->relationLoaded('permissions')
            && $this->permissions->every(
                fn (Permission $loadedPermission): bool => array_key_exists(
                    'slug',
                    $loadedPermission->getAttributes()
                )
            )
        ) {
            // Gunakan relasi eager-loaded agar pemeriksaan berulang tidak membuat query.
            return $this->permissions->contains('slug', $permission);
        }

        return $this->permissions()->where('slug', $permission)->exists();
    }
}
