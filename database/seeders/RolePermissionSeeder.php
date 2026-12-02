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
        $admin = Role::where('slug', 'admin')->firstOrFail();
        $dosenDashboard = Permission::where('slug', 'view-dosen-dashboard')->firstOrFail();
        $mahasiswaDashboard = Permission::where('slug', 'view-mahasiswa-dashboard')->firstOrFail();

        Role::where('slug', 'dosen')->firstOrFail()->givePermissionTo($dosenDashboard);
        Role::where('slug', 'mahasiswa')->firstOrFail()->givePermissionTo($mahasiswaDashboard);

        // Admin memiliki seluruh permission sistem.
        $admin->permissions()->sync(Permission::pluck('id')->toArray());

    }
}
