<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RbacModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_role_checks_reuse_and_invalidate_loaded_relations(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);

        $user->load('roles');
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->assertFalse($user->hasRole('mahasiswa'));
        $this->assertCount(0, DB::getQueryLog());
        DB::disableQueryLog();

        $user->assignRole($role);
        $this->assertTrue($user->hasRole('mahasiswa'));

        $user->removeRole($role);
        $this->assertFalse($user->hasRole('mahasiswa'));
    }

    public function test_role_permission_checks_reuse_and_invalidate_loaded_relations(): void
    {
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $permission = Permission::create([
            'nama' => 'View Attendance',
            'slug' => 'view-attendance',
            'modul' => 'Attendance',
        ]);

        $role->load('permissions');
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->assertFalse($role->hasPermissionTo('view-attendance'));
        $this->assertCount(0, DB::getQueryLog());
        DB::disableQueryLog();

        $role->givePermissionTo($permission);
        $this->assertTrue($role->hasPermissionTo('view-attendance'));

        $role->revokePermissionTo($permission);
        $this->assertFalse($role->hasPermissionTo('view-attendance'));
    }

    public function test_partial_loaded_relations_fall_back_to_database_checks(): void
    {
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $permission = Permission::create([
            'nama' => 'View Attendance',
            'slug' => 'view-attendance',
            'modul' => 'Attendance',
        ]);
        $role->givePermissionTo($permission);

        $user = User::factory()->create();
        $user->assignRole($role);
        $user->load('roles:id,nama');
        $role->load('permissions:id,nama');

        $this->assertTrue($user->hasRole('mahasiswa'));
        $this->assertTrue($role->hasPermissionTo('view-attendance'));
    }

    public function test_user_permission_slugs_are_unique_across_assigned_roles(): void
    {
        $permission = Permission::create([
            'nama' => 'View Attendance',
            'slug' => 'view-attendance',
            'modul' => 'Attendance',
        ]);
        $user = User::factory()->create();

        foreach ([
            ['nama' => 'Dosen', 'slug' => 'dosen'],
            ['nama' => 'Petugas', 'slug' => 'petugas'],
        ] as $attributes) {
            $role = Role::create($attributes);
            $role->givePermissionTo($permission);
            $user->assignRole($role);
        }

        $this->assertSame(
            ['view-attendance'],
            $user->getPermissionSlugs()->all()
        );
    }

    public function test_user_permission_checks_reuse_complete_loaded_relations(): void
    {
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $role->givePermissionTo(Permission::create([
            'nama' => 'View Attendance',
            'slug' => 'view-attendance',
            'modul' => 'Attendance',
        ]));
        $user = User::factory()->create();
        $user->assignRole($role);
        $user->load('roles.permissions');

        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->assertTrue($user->hasPermissionTo('view-attendance'));
        $this->assertSame(['view-attendance'], $user->getPermissionSlugs()->all());
        $this->assertCount(0, DB::getQueryLog());
        DB::disableQueryLog();
    }
}
