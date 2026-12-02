<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // modul aplikasi
            ['nama' => 'view admin dashboard', 'modul' => 'app', 'slug' => 'view-admin-dashboard'],
            ['nama' => 'view dosen dashboard', 'modul' => 'app', 'slug' => 'view-dosen-dashboard'],
            ['nama' => 'view mahasiswa dashboard', 'modul' => 'app', 'slug' => 'view-mahasiswa-dashboard'],

            // Modul User
            ['nama' => 'view user', 'modul' => 'user', 'slug' => 'view-user'],
            ['nama' => 'create user', 'modul' => 'user', 'slug' => 'create-user'],
            ['nama' => 'edit user', 'modul' => 'user', 'slug' => 'edit-user'],
            ['nama' => 'delete user', 'modul' => 'user', 'slug' => 'delete-user'],
            ['nama' => 'user edit role', 'modul' => 'user', 'slug' => 'user-edit-role'],
            ['nama' => 'user update role', 'modul' => 'user', 'slug' => 'user-update-role'],
            ['nama' => 'setting profiles', 'modul' => 'user', 'slug' => 'setting-profiles'],
            ['nama' => 'update profiles', 'modul' => 'user', 'slug' => 'update-profiles'],

            // Modul Role
            ['nama' => 'view role', 'modul' => 'role', 'slug' => 'view-role'],
            ['nama' => 'create role', 'modul' => 'role', 'slug' => 'create-role'],
            ['nama' => 'edit role', 'modul' => 'role', 'slug' => 'edit-role'],
            ['nama' => 'delete role', 'modul' => 'role', 'slug' => 'delete-role'],
            ['nama' => 'role edit permission', 'modul' => 'role', 'slug' => 'role-edit-permission'],
            ['nama' => 'role update permission', 'modul' => 'role', 'slug' => 'role-update-permission'],

            // Modul Permission
            ['nama' => 'view permission', 'modul' => 'permission', 'slug' => 'view-permission'],
            ['nama' => 'create permission', 'modul' => 'permission', 'slug' => 'create-permission'],
            ['nama' => 'edit permission', 'modul' => 'permission', 'slug' => 'edit-permission'],
            ['nama' => 'delete permission', 'modul' => 'permission', 'slug' => 'delete-permission'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['slug' => $permission['slug']],

                [
                    'nama' => $permission['nama'],
                    'modul' => $permission['modul'],
                ],
            );
        }
    }
}
