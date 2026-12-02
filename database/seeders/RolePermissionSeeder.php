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
        $adminPermissions = [
            'view-admin-dashboard',
            'setting-profiles',
            'view-user',
            'create-user',
            'edit-user',
            'delete-user',
            'user-edit-role',
            'view-role',
            'create-role',
            'edit-role',
            'delete-role',
            'role-edit-permission',
            'view-permission',
            'create-permission',
            'edit-permission',
            'delete-permission',
        ];

        $dosenPermissions = [
            'view-dosen-dashboard',
            'setting-profiles',
        ];

        $mahasiswaPermissions = [
            'view-mahasiswa-dashboard',
            'setting-profiles',
        ];

        // syncPermissions menjadikan daftar seeder sebagai assignment lengkap untuk tiap role.
        Role::where('slug', 'admin')
            ->firstOrFail()
            ->syncPermissions($this->permissionIds($adminPermissions));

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
        // Gagal eksplisit jika daftar permission belum disediakan oleh PermissionSeeder.
        $permissions = Permission::whereIn('slug', $slugs)->get(['id', 'slug'])->keyBy('slug');
        $missing = array_diff($slugs, $permissions->keys()->all());

        if ($missing !== []) {
            throw new \RuntimeException('Permission belum tersedia: '.implode(', ', $missing));
        }

        return $permissions->pluck('id')->all();
    }
}
