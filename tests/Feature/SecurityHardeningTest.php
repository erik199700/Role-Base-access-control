<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_accounts_cannot_be_edited_or_deleted(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Edit User',
            'slug' => 'edit-user',
            'modul' => 'User',
        ]));
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Delete User',
            'slug' => 'delete-user',
            'modul' => 'User',
        ]));
        $actingAdmin = User::factory()->create();
        $actingAdmin->assignRole($adminRole);

        $targetAdmin = User::factory()->create([
            'name' => 'Admin Target',
            'email' => 'admin.target@example.test',
        ]);
        $targetAdmin->assignRole($adminRole);

        $this->actingAs($actingAdmin)
            ->get(route('admin.user.edit', $targetAdmin))
            ->assertForbidden();

        $this->actingAs($actingAdmin)
            ->patch(route('admin.user.update', $targetAdmin), [
                'name' => 'Nama Diubah',
                'email' => 'admin.target@example.test',
            ])
            ->assertForbidden();

        $this->actingAs($actingAdmin)
            ->delete(route('admin.user.destroy', $targetAdmin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $targetAdmin->id,
            'name' => 'Admin Target',
            'email' => 'admin.target@example.test',
        ]);
    }

    public function test_role_seeder_does_not_duplicate_a_renamed_role(): void
    {
        Role::create(['nama' => 'Administrator', 'slug' => 'admin']);

        (new RoleSeeder)->run();

        $this->assertDatabaseHas('roles', [
            'nama' => 'Administrator',
            'slug' => 'admin',
        ]);
        $this->assertDatabaseCount('roles', 3);
    }

    public function test_role_permission_seeder_assigns_only_allowed_permissions_per_role(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $dosenRole = Role::create(['nama' => 'Dosen', 'slug' => 'dosen']);
        $mahasiswaRole = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        Permission::create([
            'nama' => 'View Attendance',
            'slug' => 'view-attendance',
            'modul' => 'Attendance',
        ]);

        (new PermissionSeeder)->run();
        (new RolePermissionSeeder)->run();

        foreach ([
            'role-edit-permission',
            'setting-profiles',
            'user-edit-role',
            'view-admin-dashboard',
            'view-dosen-dashboard',
            'view-mahasiswa-dashboard',
        ] as $slug) {
            $this->assertDatabaseHas('permissions', [
                'slug' => $slug,
                'modul' => 'app',
            ]);
        }
        foreach (['role-update-permission', 'update-profiles', 'user-update-role'] as $removedSlug) {
            $this->assertDatabaseMissing('permissions', ['slug' => $removedSlug]);
        }

        $this->assertEqualsCanonicalizing([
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
        ], $adminRole->fresh()->permissions()->pluck('slug')->all());
        $this->assertEqualsCanonicalizing([
            'view-dosen-dashboard',
            'setting-profiles',
        ], $dosenRole->fresh()->permissions()->pluck('slug')->all());
        $this->assertEqualsCanonicalizing([
            'view-mahasiswa-dashboard',
            'setting-profiles',
        ], $mahasiswaRole->fresh()->permissions()->pluck('slug')->all());
    }

    public function test_admin_role_does_not_bypass_missing_permissions(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole(Role::create(['nama' => 'Admin', 'slug' => 'admin']));

        $this->actingAs($admin)
            ->get(route('admin.user.index'))
            ->assertForbidden();

        $this->get(route('dashboard'))
            ->assertForbidden();
    }

    public function test_seeded_admin_can_manage_core_modules_but_only_sees_admin_dashboard_section(): void
    {
        (new RoleSeeder)->run();
        (new PermissionSeeder)->run();
        (new RolePermissionSeeder)->run();

        $admin = User::factory()->create();
        $admin->assignRole(Role::where('slug', 'admin')->firstOrFail());

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Total User')
            ->assertDontSee('Area dosen')
            ->assertDontSee('Area mahasiswa')
            ->assertViewHas('counts', fn (array $counts): bool => (int) $counts['users'] === 1
                && (int) $counts['roles'] === 3
                && (int) $counts['permissions'] === 21);

        $this->get(route('admin.user.index'))->assertOk();
        $this->get(route('admin.role.index'))->assertOk();
        $this->get(route('admin.permission.index'))->assertOk();
        $this->get(route('dosen.dashboard'))->assertForbidden();
        $this->get(route('mahasiswa.dashboard'))->assertForbidden();
    }

    public function test_permission_seeder_creates_default_permissions(): void
    {
        (new PermissionSeeder)->run();

        $this->assertDatabaseHas('permissions', [
            'slug' => 'delete-user',
        ]);
    }

    public function test_database_cascades_deleting_a_role_assigned_to_a_user(): void
    {
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $user = User::factory()->create();
        $user->assignRole($role);

        $role->delete();

        $this->assertDatabaseMissing('roles', ['id' => $role->id]);
        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $user->id,
            'role_id' => $role->id,
        ]);
    }

    public function test_database_cascades_deleting_a_permission_assigned_to_a_role(): void
    {
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $permission = Permission::create([
            'nama' => 'View Attendance',
            'slug' => 'view-attendance',
            'modul' => 'Attendance',
        ]);
        $role->givePermissionTo($permission);

        $permission->delete();

        $this->assertDatabaseMissing('permissions', ['id' => $permission->id]);
        $this->assertDatabaseMissing('role_permissions', [
            'role_id' => $role->id,
            'permission_id' => $permission->id,
        ]);
    }
}
