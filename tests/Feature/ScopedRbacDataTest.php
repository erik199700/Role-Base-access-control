<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScopedRbacDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_index_only_shows_the_authenticated_user(): void
    {
        $role = Role::create(['nama' => 'Petugas', 'slug' => 'petugas']);
        $role->givePermissionTo($this->permission('View User', 'view-user', 'User'));

        $user = User::factory()->create(['name' => 'Akun Saya']);
        $user->assignRole($role);
        User::factory()->create(['name' => 'Akun Lain']);

        $this->actingAs($user)
            ->get(route('admin.user.index'))
            ->assertOk()
            ->assertSee('Akun Saya')
            ->assertDontSee('Akun Lain');
    }

    public function test_non_admin_role_index_only_shows_roles_assigned_to_the_user(): void
    {
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $role->givePermissionTo($this->permission('View Role', 'view-role', 'Role'));
        $user = User::factory()->create();
        $user->assignRole($role);

        $otherRole = Role::create(['nama' => 'Dosen', 'slug' => 'dosen']);
        User::factory()->create()->assignRole($otherRole);

        $this->actingAs($user)
            ->get(route('admin.role.index'))
            ->assertOk()
            ->assertSee('Mahasiswa')
            ->assertDontSee('Dosen')
            ->assertDontSee('Jumlah User');
    }

    public function test_non_admin_permission_index_only_shows_permissions_from_their_roles(): void
    {
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $role->givePermissionTo($this->permission('View Permission', 'view-permission', 'Permission'));
        $role->givePermissionTo($this->permission('Lihat Kehadiran', 'view-attendance', 'Attendance'));
        $user = User::factory()->create();
        $user->assignRole($role);

        $otherRole = Role::create(['nama' => 'Dosen', 'slug' => 'dosen']);
        $otherRole->givePermissionTo(
            $this->permission('Hapus Kehadiran', 'delete-attendance', 'Attendance')
        );
        User::factory()->create()->assignRole($otherRole);

        $this->actingAs($user)
            ->get(route('admin.permission.index'))
            ->assertOk()
            ->assertSee('Lihat Kehadiran')
            ->assertDontSee('Hapus Kehadiran');
    }

    public function test_non_admin_cannot_write_roles_or_permissions_even_with_write_permissions(): void
    {
        $role = Role::create(['nama' => 'Petugas', 'slug' => 'petugas']);
        foreach ([
            ['Create Role', 'create-role', 'Role'],
            ['Edit Role', 'edit-role', 'Role'],
            ['Create Permission', 'create-permission', 'Permission'],
            ['Edit Permission', 'edit-permission', 'Permission'],
        ] as [$name, $slug, $module]) {
            $role->givePermissionTo($this->permission($name, $slug, $module));
        }

        $user = User::factory()->create();
        $user->assignRole($role);
        $targetPermission = $this->permission('View User', 'view-user', 'User');

        $this->actingAs($user)
            ->get(route('admin.role.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('admin.role.update', $role), [
                'nama' => 'Petugas Baru',
                'slug' => 'petugas-baru',
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.permission.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('admin.permission.update', $targetPermission), [
                'nama' => 'Lihat Akun',
                'modul' => 'User',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'nama' => 'Petugas',
            'slug' => 'petugas',
        ]);
        $this->assertDatabaseHas('permissions', [
            'id' => $targetPermission->id,
            'nama' => 'View User',
        ]);
    }

    private function permission(string $name, string $slug, string $module): Permission
    {
        return Permission::create([
            'nama' => $name,
            'slug' => $slug,
            'modul' => $module,
        ]);
    }
}
