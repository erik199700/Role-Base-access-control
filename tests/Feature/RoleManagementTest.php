<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_role_with_a_generated_slug(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Create Role',
            'slug' => 'create-role',
            'modul' => 'Role',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->post(route('admin.role.store'), ['nama' => 'Petugas Akademik'])
            ->assertRedirect(route('admin.role.index'));

        $this->assertDatabaseHas('roles', [
            'nama' => 'Petugas Akademik',
            'slug' => 'petugas-akademik',
        ]);
    }

    public function test_admin_can_create_a_role_and_return_to_the_create_form(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Create Role',
            'slug' => 'create-role',
            'modul' => 'Role',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->post(route('admin.role.store'), [
                'nama' => 'Petugas Perpustakaan',
                'after_create' => 'create_another',
            ])
            ->assertRedirect(route('admin.role.create'))
            ->assertSessionHas('success', 'Role berhasil ditambahkan.');

        $this->assertDatabaseHas('roles', [
            'nama' => 'Petugas Perpustakaan',
            'slug' => 'petugas-perpustakaan',
        ]);
    }
}
