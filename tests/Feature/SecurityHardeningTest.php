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

    public function test_role_permission_seeder_preserves_non_admin_permissions(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $dosenRole = Role::create(['nama' => 'Dosen', 'slug' => 'dosen']);
        $mahasiswaRole = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $permission = Permission::create([
            'nama' => 'View Attendance',
            'slug' => 'view-attendance',
            'modul' => 'Attendance',
        ]);
        foreach (['admin', 'dosen', 'mahasiswa'] as $dashboardRole) {
            Permission::create([
                'nama' => 'View '.ucfirst($dashboardRole).' Dashboard',
                'slug' => 'view-'.$dashboardRole.'-dashboard',
                'modul' => 'app',
            ]);
        }
        $dosenRole->givePermissionTo($permission);
        $mahasiswaRole->givePermissionTo($permission);

        (new RolePermissionSeeder)->run();

        $this->assertTrue($dosenRole->fresh()->hasPermissionTo('view-attendance'));
        $this->assertTrue($mahasiswaRole->fresh()->hasPermissionTo('view-attendance'));
        $this->assertTrue($adminRole->fresh()->hasPermissionTo('view-attendance'));
        $this->assertTrue($dosenRole->fresh()->hasPermissionTo('view-dosen-dashboard'));
        $this->assertTrue($mahasiswaRole->fresh()->hasPermissionTo('view-mahasiswa-dashboard'));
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
