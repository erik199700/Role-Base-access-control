<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use App\Models\Concerns\HasSearch;
use App\Policies\Admin\User\UserPolicy;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
#[UsePolicy(UserPolicy::class)]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasSearch;

    protected function getSearchableColumns(): array
    {
        return ['name', 'email'];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }



    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'user_id', 'role_id');
    }

    /** Tambahkan role tanpa menghapus role lain yang sudah dimiliki. */
    public function assignRole(Role|string $role): void
    {
        $roleModel = $role instanceof Role
            ? $role
            : Role::where('slug', $role)->firstOrFail();

        $this->roles()->syncWithoutDetaching([$roleModel->id]);
        $this->unsetRelation('roles');
    }

    /** Hapus hubungan role tanpa menghapus data role. */
    public function removeRole(Role|string $role): void
    {
        $roleModel = $role instanceof Role
            ? $role
            : Role::where('slug', $role)->firstOrFail();

        $this->roles()->detach($roleModel->id);
        $this->unsetRelation('roles');
    }

    public function syncRoles(array $roleIds): void
    {
        // Sinkronisasi mengganti seluruh role, jadi cache relasi harus dibuang.
        $this->roles()->sync($roleIds);
        $this->unsetRelation('roles');
    }

    /** Periksa role dari relasi yang sudah dimuat atau gunakan query terarah. */
    public function hasRole(string $role): bool
    {
        if (! $this->relationLoaded('roles')) {
            $this->load('roles:id,slug');
        }

        if (
            $this->relationLoaded('roles')
            && $this->roles->every(
                fn (Role $loadedRole): bool => array_key_exists('slug', $loadedRole->getAttributes())
            )
        ) {
            // Gunakan relasi eager-loaded agar pemeriksaan berulang tidak membuat query.
            return $this->roles->contains('slug', $role);
        }

        return $this->roles()
            ->where('slug', $role)
            ->exists();
    }
    // Redirect ke dashboard bersama setelah login.
    public function getDashboardRouteName(): string
    {
        return 'dashboard';
    }

    /** Permission pengguna merupakan gabungan permission dari seluruh role-nya. */
    public function hasPermissionTo(string $permission): bool
    {
        // Muat permission dari semua role sekali agar beberapa pemeriksaan Gate tidak memicu query berulang.
        $this->loadMissing('roles.permissions');

        if (
            $this->relationLoaded('roles')
            && $this->roles->every(
                fn (Role $role): bool => $role->relationLoaded('permissions')
                    && $role->permissions->every(
                        fn (Permission $loadedPermission): bool => array_key_exists(
                            'slug',
                            $loadedPermission->getAttributes()
                        )
                    )
            )
        ) {
            return $this->roles->contains(
                fn (Role $role): bool => $role->permissions->contains('slug', $permission)
            );
        }

        return $this->roles()
            ->whereHas('permissions', function ($query) use ($permission): void {
                $query->where('slug', $permission);
            })
            ->exists();
    }

    /** @param list<string> $permissions */
    public function hasAnyPermissionTo(array $permissions): bool
    {
        // Berhenti pada permission pertama yang cocok.
        foreach ($permissions as $permission) {
            if ($this->hasPermissionTo($permission)) {
                return true;
            }
        }

        return false;
    }

    public function getPermissionSlugs(): Collection
    {
        // Gunakan relasi yang sudah dimuat jika tersedia; jika tidak, ambil semua slug dalam satu query.
        if (
            $this->relationLoaded('roles')
            && $this->roles->every(
                fn (Role $role): bool => array_key_exists('slug', $role->getAttributes())
                    && $role->relationLoaded('permissions')
                    && $role->permissions->every(
                        fn (Permission $permission): bool => array_key_exists(
                            'slug',
                            $permission->getAttributes()
                        )
                    )
            )
        ) {
            return $this->roles
                ->flatMap(fn (Role $role): Collection => $role->permissions->pluck('slug'))
                ->unique()
                ->sort()
                ->values();
        }

        return Permission::query()
            ->whereHas('roles.users', function ($users): void {
                $users->whereKey($this->getKey());
            })
            // Ambil permission yang diwarisi pengguna dalam satu query.
            ->distinct()
            ->orderBy('slug')
            ->pluck('slug');
    }
}
