<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Concerns\HasSearch;
use App\Policies\Admin\Role\RolePolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;

#[UsePolicy(RolePolicy::class)]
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
        // URL role memakai slug agar ID database tidak perlu ditampilkan.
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

        // Menambah satu permission tanpa mencabut permission lain pada role.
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
        // Mengganti seluruh assignment; dipakai ketika admin menyimpan daftar permission role.
        $this->permissions()->sync($permissionIds);
        $this->unsetRelation('permissions');
    }

    public function hasPermissionTo(string $permission): bool
    {
        // Relasi yang telah dimuat dipakai ulang agar pemeriksaan permission berikutnya bebas query.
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
