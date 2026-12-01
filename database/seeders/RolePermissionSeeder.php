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
        // Admin memiliki seluruh permission sistem.
        $admin->permissions()->sync(Permission::pluck('id')->toArray());

    }
}
