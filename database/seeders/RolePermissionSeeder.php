<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dosenPermissions = [
            'view-dosen-dashboard',
            'setting-profiles',
            'update-profiles',
        ];

        $mahasiswaPermissions = [
            'view-mahasiswa-dashboard',
            'setting-profiles',
            'update-profiles',
        ];

        $adminPermissionIds = Permission::query()
            ->get(['id', 'modul'])
            ->filter(fn (Permission $permission): bool => in_array(
                strtolower($permission->modul),
                ['user', 'role', 'permission'],
                true
            ))
            ->pluck('id')
            ->all();
        $adminPermissionIds[] = Permission::where('slug', 'view-admin-dashboard')
            ->firstOrFail()
            ->id;

        Role::where('slug', 'admin')
            ->firstOrFail()
            ->syncPermissions(array_values(array_unique($adminPermissionIds)));

        Role::where('slug', 'dosen')
            ->firstOrFail()
            ->syncPermissions($this->permissionIds($dosenPermissions));

        Role::where('slug', 'mahasiswa')
            ->firstOrFail()
            ->syncPermissions($this->permissionIds($mahasiswaPermissions));
    }

    /**
     * @param list<string> $slugs
     * @return list<int>
     */
    private function permissionIds(array $slugs): array
    {
        $permissions = Permission::whereIn('slug', $slugs)->get(['id', 'slug'])->keyBy('slug');
        $missing = array_diff($slugs, $permissions->keys()->all());

        if ($missing !== []) {
            throw new \RuntimeException('Permission belum tersedia: '.implode(', ', $missing));
        }

        return $permissions->pluck('id')->all();
    }
}
