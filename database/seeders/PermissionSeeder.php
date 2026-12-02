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
            ['nama' => 'setting profiles', 'modul' => 'app', 'slug' => 'setting-profiles'],
            ['nama' => 'role edit permission', 'modul' => 'app', 'slug' => 'role-edit-permission'],
            ['nama' => 'user edit role', 'modul' => 'app', 'slug' => 'user-edit-role'],

            // Modul User
            ['nama' => 'view user', 'modul' => 'user', 'slug' => 'view-user'],
            ['nama' => 'create user', 'modul' => 'user', 'slug' => 'create-user'],
            ['nama' => 'edit user', 'modul' => 'user', 'slug' => 'edit-user'],
            ['nama' => 'delete user', 'modul' => 'user', 'slug' => 'delete-user'],

            // Modul Role
            ['nama' => 'view role', 'modul' => 'role', 'slug' => 'view-role'],
            ['nama' => 'create role', 'modul' => 'role', 'slug' => 'create-role'],
            ['nama' => 'edit role', 'modul' => 'role', 'slug' => 'edit-role'],
            ['nama' => 'delete role', 'modul' => 'role', 'slug' => 'delete-role'],

            // Modul Permission
            ['nama' => 'view permission', 'modul' => 'permission', 'slug' => 'view-permission'],
            ['nama' => 'create permission', 'modul' => 'permission', 'slug' => 'create-permission'],
            ['nama' => 'edit permission', 'modul' => 'permission', 'slug' => 'edit-permission'],
            ['nama' => 'delete permission', 'modul' => 'permission', 'slug' => 'delete-permission'],
        ];

        foreach ($permissions as $permission) {
            // firstOrCreate menjaga nama/modul yang mungkin sudah disunting dari panel admin.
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
