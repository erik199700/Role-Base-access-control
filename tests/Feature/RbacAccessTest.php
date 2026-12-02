<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RbacAccessTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_user_without_permission_cannot_access_user_index(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.user.index'))
            ->assertForbidden();
    }

    // memastikan  Admin yang memiliki Permission view-user dapat membuka halaman User.
    // Apa yang diuji di sini?
    // - Membuat User.
    // - Membuat Role Admin.
    // - Membuat Permission view-user.
    // - Menghubungkan Permission ke Role Admin.
    // - Menghubungkan Role Admin ke User.
    // - Mengakses halaman User dan memastikan HTTP 200.

    public function test_admin_with_view_user_permission_can_access_user_index(): void
    {
        $user = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'nama' => 'View User',
            'slug' => 'view-user',
            'modul' => 'User',
        ]);

        $adminRole->givePermissionTo($permission);
        $user->assignRole($adminRole);

        $this->actingAs($user)
            ->get(route('admin.user.index'))
            ->assertOk();
    }
    //  Tahap 3 — Menguji pemisahan Permission
    // penguian  apakah Permission benar-benar bekerja secara spesifik.

    // Contohnya:
    // - User memiliki view-user.
    // - User tidak memiliki delete-user.
    // - User boleh membuka daftar User.
    // - User tidak boleh menghapus User.

    public function test_user_with_view_permission_cannot_delete_user(): void
    {
        $actor = User::factory()->create();
        $target = User::factory()->create();

        $role = Role::create([
            'nama' => 'Petugas',
            'slug' => 'petugas',
        ]);

        $permission = Permission::create([
            'nama' => 'View User',
            'slug' => 'view-user',
            'modul' => 'User',
        ]);

        $role->givePermissionTo($permission);
        $actor->assignRole($role);

        $this->actingAs($actor)
            ->delete(route('admin.user.destroy', $target))
            ->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $target->id,
        ]);
    }

    // Tahap 4 — Menguji Permission otomatis untuk Admin
    // Setiap Permission baru harus otomatis diberikan kepada Role admin,
    // sedangkan Role lainnya tidak mendapatkan Permission tersebut secara otomatis.

    // resting tujuan:
    // 1. Mencari Role admin.
    // 2. Membuat Permission baru di dalam transaksi database.
    // 3. Memberikan Permission tersebut kepada Role admin.
    // Jika Role Admin tidak ditemukan,
    // abort(500) menghentikan proses sehingga transaksi tidak dilanjutkan.

    public function test_new_permission_is_automatically_assigned_to_admin(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        // Permission yang diperlukan untuk membuat Permission baru.
        $createPermission = Permission::create([
            'nama' => 'Create Permission',
            'slug' => 'create-permission',
            'modul' => 'Permission',
        ]);

        $adminRole->givePermissionTo($createPermission);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $permissionData = [
            'nama' => 'Export User',
            'slug' => 'export-user',
            'modul' => 'User',
        ];

        $this->actingAs($admin)
            ->post(route('admin.permission.store'), $permissionData)
            ->assertRedirect(route('admin.permission.index'));

        $permission = Permission::where('slug', 'export-user')->first();

        $this->assertNotNull($permission);

        $this->assertDatabaseHas('role_permissions', [
            'role_id' => $adminRole->id,
            'permission_id' => $permission->id,
        ]);

        $this->assertTrue(
            $adminRole->fresh()->hasPermissionTo('export-user')
        );
    }

    public function test_admin_can_create_a_permission_and_return_to_the_create_form(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $createPermission = Permission::create([
            'nama' => 'Create Permission',
            'slug' => 'create-permission',
            'modul' => 'Permission',
        ]);
        $adminRole->givePermissionTo($createPermission);
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->post(route('admin.permission.store'), [
                'nama' => 'Export Attendance',
                'modul' => 'Attendance',
                'after_create' => 'create_another',
            ])
            ->assertRedirect(route('admin.permission.create'))
            ->assertSessionHas('success', 'Permission berhasil ditambahkan.');

        $this->assertDatabaseHas('permissions', [
            'nama' => 'Export Attendance',
            'slug' => 'export-attendance',
        ]);
    }

    public function test_non_admin_cannot_create_permission_even_when_they_have_permission(): void
    {
        $createPermission = Permission::create([
            'nama' => 'Create Permission',
            'slug' => 'create-permission',
            'modul' => 'Permission',
        ]);

        $role = Role::create([
            'nama' => 'Petugas',
            'slug' => 'petugas',
        ]);

        $role->givePermissionTo($createPermission);

        $user = User::factory()->create();
        $user->assignRole($role);

        $permissionData = [
            'nama' => 'Export User',
            'slug' => 'export-user',
            'modul' => 'User',
        ];

        $this->actingAs($user)
            ->post(route('admin.permission.store'), $permissionData)
            ->assertForbidden();

        $this->assertDatabaseMissing('permissions', [
            'slug' => 'export-user',
        ]);
    }

    // 6 — Menguji perlindungan UserPolicy

    // kebijakan sistem:
    // - Hanya Admin yang boleh mengelola Role milik User lain.
    // - User biasa tidak boleh mengubah Role milik pengguna lain.
    // - Pemeriksaan harus dilakukan oleh Gate::authorize().
    // menguji apakah pengguna biasa benar-benar ditolak ketika mencoba
    // membuka halaman pengaturan Role milik pengguna lain.

    public function test_non_admin_cannot_manage_another_users_roles(): void
    {
        $actor = User::factory()->create();
        $target = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $permission = Permission::create([
            'nama' => 'Edit User Role',
            'slug' => 'user-edit-role',
            'modul' => 'User',
        ]);

        $role->givePermissionTo($permission);
        $actor->assignRole($role);

        $this->actingAs($actor)
            ->get(route('admin.user.roles.edit', $target))
            ->assertForbidden();
    }
    // 7 — Menguji keamanan endpoint updateRoles
    // Alasannya, bisa saja halaman edit sudah dilindungi Policy,
    // tetapi endpoint PUT tidak. Jika itu terjadi, pengguna dapat mencoba mengubah
    // Role melalui request langsung tanpa membuka halaman edit.

    public function test_non_admin_cannot_update_another_users_roles(): void
    {
        $actor = User::factory()->create();
        $target = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $permission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);

        $role->givePermissionTo($permission);
        $actor->assignRole($role);

        $newRole = Role::create([
            'nama' => 'Dosen',
            'slug' => 'dosen',
        ]);

        $this->actingAs($actor)
            ->put(route('admin.user.roles.update', $target), [
                'roles' => [$newRole->id],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $newRole->id,
        ]);
    }
    // Admin tidak boleh mengubah Role miliknya sendiri.

    public function test_admin_cannot_remove_own_admin_role(): void
    {
        $admin = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);

        $adminRole->givePermissionTo($permission);
        $admin->assignRole($adminRole);

        $mahasiswaRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.user.roles.update', $admin), [
                'roles' => [$mahasiswaRole->id],
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('user_roles', [
            'user_id' => $admin->id,
            'role_id' => $adminRole->id,
        ]);

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $admin->id,
            'role_id' => $mahasiswaRole->id,
        ]);
    }

    public function test_admin_cannot_change_roles_of_another_admin(): void
    {
        $actor = User::factory()->create();
        $target = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);

        $adminRole->givePermissionTo($permission);

        $actor->assignRole($adminRole);
        $target->assignRole($adminRole);

        $mahasiswaRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $this->actingAs($actor)
            ->put(route('admin.user.roles.update', $target), [
                'roles' => [$mahasiswaRole->id],
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('user_roles', [
            'user_id' => $target->id,
            'role_id' => $adminRole->id,
        ]);

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $mahasiswaRole->id,
        ]);
    }

    public function test_non_admin_cannot_assign_admin_role_to_another_user(): void
    {
        $actor = User::factory()->create();
        $target = User::factory()->create();

        $actorRole = Role::create([
            'nama' => 'Petugas',
            'slug' => 'petugas',
        ]);
        $updateRolePermission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);
        $actorRole->givePermissionTo($updateRolePermission);
        $actor->assignRole($actorRole);

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $this->actingAs($actor)
            ->put(route('admin.user.roles.update', $target), [
                'roles' => [$adminRole->id],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $adminRole->id,
        ]);
    }

    public function test_admin_without_view_role_permission_cannot_access_role_panel(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->get(route('admin.role.index'))
            ->assertForbidden();
    }

    public function test_role_slug_does_not_change_when_role_name_is_updated(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Edit Role',
            'slug' => 'edit-role',
            'modul' => 'Role',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->put(route('admin.role.update', $adminRole), [
                'nama' => 'Super Admin',
                'slug' => 'superadmin',
            ])
            ->assertRedirect(route('admin.role.index'));

        $this->assertDatabaseHas('roles', [
            'id' => $adminRole->id,
            'nama' => 'Super Admin',
            'slug' => 'admin',
        ]);
    }

    public function test_permission_slug_is_generated_from_updated_name(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Edit Permission',
            'slug' => 'edit-permission',
            'modul' => 'Permission',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $permission = Permission::create([
            'nama' => 'View User',
            'slug' => 'view-user',
            'modul' => 'User',
        ]);
        $adminRole->givePermissionTo($permission);

        $this->actingAs($admin)
            ->patch(route('admin.permission.update', $permission), [
                'nama' => 'See User',
                'modul' => 'User',
            ])
            ->assertRedirect(route('admin.permission.index'));

        $this->assertDatabaseHas('permissions', [
            'id' => $permission->id,
            'nama' => 'See User',
            'slug' => 'see-user',
        ]);
        $this->assertDatabaseHas('role_permissions', [
            'role_id' => $adminRole->id,
            'permission_id' => $permission->id,
        ]);
    }

    public function test_permission_update_rejects_slug_generated_from_another_permission_name(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Edit Permission',
            'slug' => 'edit-permission',
            'modul' => 'Permission',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $permission = Permission::create([
            'nama' => 'Old Name',
            'slug' => 'old-name',
            'modul' => 'User',
        ]);
        Permission::create([
            'nama' => 'Another Permission',
            'slug' => 'new-name',
            'modul' => 'User',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.permission.update', $permission), [
                'nama' => 'New Name',
                'modul' => 'User',
            ])
            ->assertSessionHasErrors(['slug']);

        $this->assertDatabaseHas('permissions', [
            'id' => $permission->id,
            'nama' => 'Old Name',
            'slug' => 'old-name',
        ]);
    }

    public function test_role_slug_longer_than_100_characters_is_rejected(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Create Role',
            'slug' => 'create-role',
            'modul' => 'Role',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $slug = str_repeat('a', 101);

        $this->actingAs($admin)
            ->post(route('admin.role.store'), [
                'nama' => 'Role Panjang',
                'slug' => $slug,
            ])
            ->assertSessionHasErrors(['slug']);

        $this->assertDatabaseMissing('roles', [
            'slug' => $slug,
        ]);
    }

    public function test_user_cannot_promote_self_to_admin(): void
    {
        $user = User::factory()->create();
        $userRole = Role::create([
            'nama' => 'Petugas',
            'slug' => 'petugas',
        ]);
        $updateRolePermission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);
        $userRole->givePermissionTo($updateRolePermission);
        $user->assignRole($userRole);

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $this->actingAs($user)
            ->put(route('admin.user.roles.update', $user), [
                'roles' => [$adminRole->id],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $user->id,
            'role_id' => $adminRole->id,
        ]);
    }

    public function test_user_index_search_filters_by_name_prefix(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'View User',
            'slug' => 'view-user',
            'modul' => 'User',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        User::factory()->create(['name' => 'Alya Putri', 'email' => 'alya@example.test']);
        User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@example.test']);

        $this->actingAs($admin)
            ->get(route('admin.user.index', ['search' => 'Alya']))
            ->assertOk()
            ->assertSee('Alya Putri')
            ->assertDontSee('Budi Santoso');
    }

    public function test_role_index_search_filters_by_slug_prefix(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'View Role',
            'slug' => 'view-role',
            'modul' => 'Role',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        Role::create(['nama' => 'Dosen', 'slug' => 'dosen']);
        Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);

        $this->actingAs($admin)
            ->get(route('admin.role.index', ['search' => 'maha']))
            ->assertOk()
            ->assertSee('Mahasiswa')
            ->assertDontSee('Dosen');
    }

    public function test_permission_index_search_filters_by_module_prefix(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'View Permission',
            'slug' => 'view-permission',
            'modul' => 'Permission',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        Permission::create([
            'nama' => 'View User',
            'slug' => 'view-user',
            'modul' => 'User',
        ]);
        Permission::create([
            'nama' => 'View Role',
            'slug' => 'view-role',
            'modul' => 'Role',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.permission.index', ['search' => 'Use']))
            ->assertOk()
            ->assertSee('View User')
            ->assertDontSee('View Role');
    }
    // 10: validasi ID Role yang tidak terdaftar.

    // Tujuannya  memastikan UserRoleRequest
    // menolak ID Role yang tidak ada di tabel roles,
    // sehingga data Role pengguna tidak berubah.

    public function test_user_cannot_be_assigned_nonexistent_role(): void
    {
        $admin = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);

        $adminRole->givePermissionTo($permission);
        $admin->assignRole($adminRole);

        $target = User::factory()->create();

        $mahasiswaRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $target->assignRole($mahasiswaRole);

        $nonexistentRoleId = 999999;

        $this->actingAs($admin)
            ->put(route('admin.user.roles.update', $target), [
                'roles' => [$nonexistentRoleId],
            ])
            ->assertSessionHasErrors(['roles.0']);

        // Role lama harus tetap dimiliki target.
        $this->assertDatabaseHas('user_roles', [
            'user_id' => $target->id,
            'role_id' => $mahasiswaRole->id,
        ]);

        // Role yang tidak terdaftar tidak boleh masuk ke pivot.
        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $nonexistentRoleId,
        ]);
    }
    //  11: menolak ID Role duplikat
    // Tujuannya memastikan pengguna tidak dapat dikirim
    // dengan ID Role yang sama lebih dari satu kali.

    public function test_user_cannot_be_assigned_duplicate_roles(): void
    {
        $admin = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);

        $adminRole->givePermissionTo($permission);
        $admin->assignRole($adminRole);

        $target = User::factory()->create();

        $mahasiswaRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $target->assignRole($mahasiswaRole);

        $this->actingAs($admin)
            ->put(route('admin.user.roles.update', $target), [
                'roles' => [
                    $mahasiswaRole->id,
                    $mahasiswaRole->id,
                ],
            ])
            ->assertSessionHasErrors(['roles.1']);

        $this->assertDatabaseHas('user_roles', [
            'user_id' => $target->id,
            'role_id' => $mahasiswaRole->id,
        ]);

        $this->assertSame(
            1,
            DB::table('user_roles')
                ->where('user_id', $target->id)
                ->where('role_id', $mahasiswaRole->id)
                ->count()
        );
    }

    //  12: mengirim array Role kosong
    // Sekarang kita uji perilaku ketika Admin mengirim:
    // 'roles' => []
    // Berdasarkan UserRoleRequest saat ini:
    // 'roles' => ['nullable', 'array'],
    // 'roles.*' => ['integer', 'distinct', Rule::exists('roles', 'id')],
    // Array kosong merupakan input yang valid.
    // Artinya, untuk pengguna biasa,
    // Admin dapat menghapus seluruh Role yang dimiliki pengguna tersebut.

    public function test_admin_can_remove_all_roles_from_another_user(): void
    {
        $admin = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);

        $adminRole->givePermissionTo($permission);
        $admin->assignRole($adminRole);

        $target = User::factory()->create();

        $mahasiswaRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $dosenRole = Role::create([
            'nama' => 'Dosen',
            'slug' => 'dosen',
        ]);

        $target->assignRole($mahasiswaRole);
        $target->assignRole($dosenRole);

        $this->actingAs($admin)
            ->put(route('admin.user.roles.update', $target), [
                'roles' => [],
            ])
            ->assertRedirect(route('admin.user.index'));

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $mahasiswaRole->id,
        ]);

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $dosenRole->id,
        ]);
    }
    // 13: request tanpa field roles
    // Ada satu kondisi yang perlu kita bedakan dari array kosong.
    // - roles: [] berarti Admin secara eksplisit mengirim daftar Role kosong.
    // - Field roles tidak dikirim sama sekali berarti request tidak menyertakan daftar Role.

    public function test_admin_can_remove_all_roles_when_roles_field_is_missing(): void
    {
        $admin = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]);

        $adminRole->givePermissionTo($permission);
        $admin->assignRole($adminRole);

        $target = User::factory()->create();

        $mahasiswaRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $target->assignRole($mahasiswaRole);

        $this->actingAs($admin)
            ->put(route('admin.user.roles.update', $target), [])
            ->assertRedirect(route('admin.user.index'));

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $mahasiswaRole->id,
        ]);
    }

    public function test_admin_can_remove_all_roles_when_roles_field_is_null(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Update User Role',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $targetRole = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $target = User::factory()->create();
        $target->assignRole($targetRole);

        $this->actingAs($admin)
            ->put(route('admin.user.roles.update', $target), ['roles' => null])
            ->assertRedirect(route('admin.user.index'))
            ->assertSessionHas('success', 'Role user berhasil diperbarui.');

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $targetRole->id,
        ]);
    }
    // 14: User dengan view-role tidak boleh membuka halaman edit Role

    public function test_user_with_view_role_cannot_access_role_edit(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $permission = Permission::create([
            'nama' => 'View Role',
            'slug' => 'view-role',
            'modul' => 'Role',
        ]);

        $role->givePermissionTo($permission);
        $user->assignRole($role);

        $targetRole = Role::create([
            'nama' => 'Dosen',
            'slug' => 'dosen',
        ]);

        $this->actingAs($user)
            ->get(route('admin.role.edit', $targetRole))
            ->assertForbidden();
    }

    // 15: User hanya memiliki view-role, tetapi mencoba memperbarui Role

    public function test_user_with_view_role_cannot_update_role(): void
    {
        $user = User::factory()->create();

        $userRole = Role::create([
            'nama' => 'Petugas',
            'slug' => 'petugas',
        ]);

        $permission = Permission::create([
            'nama' => 'View Role',
            'slug' => 'view-role',
            'modul' => 'Role',
        ]);

        $userRole->givePermissionTo($permission);
        $user->assignRole($userRole);

        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $this->actingAs($user)
            ->put(route('admin.role.update', $targetRole), [
                'nama' => 'Mahasiswa Baru',
                'slug' => 'mahasiswa-baru',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('roles', [
            'id' => $targetRole->id,
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);
    }

    // 16: Pengguna tanpa view-permission tidak boleh membuka daftar Permission

    public function test_user_without_view_permission_cannot_access_permission_index(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('admin.permission.index'))
            ->assertForbidden();
    }
    // 17: User tanpa create-permission tidak boleh membuat Permission

    public function test_user_without_create_permission_cannot_create_permission(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewPermission = Permission::create([
            'nama' => 'View Permission',
            'slug' => 'view-permission',
            'modul' => 'Permission',
        ]);

        $role->givePermissionTo($viewPermission);
        $user->assignRole($role);

        $this->actingAs($user)
            ->post(route('admin.permission.store'), [
                'nama' => 'Export Data',
                'slug' => 'export-data',
                'modul' => 'Permission',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('permissions', [
            'slug' => 'export-data',
        ]);
    }
    // 18: User tanpa edit-permission tidak boleh membuka halaman edit Permission

    public function test_user_without_edit_permission_cannot_access_permission_edit(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewPermission = Permission::create([
            'nama' => 'View Permission',
            'slug' => 'view-permission',
            'modul' => 'Permission',
        ]);

        $role->givePermissionTo($viewPermission);
        $user->assignRole($role);

        $targetPermission = Permission::create([
            'nama' => 'Export Data',
            'slug' => 'export-data',
            'modul' => 'Permission',
        ]);

        $this->actingAs($user)
            ->get(route('admin.permission.edit', $targetPermission))
            ->assertForbidden();
    }

    // 19: User tanpa edit-permission tidak boleh memperbarui Permission

    public function test_user_without_edit_permission_cannot_update_permission(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewPermission = Permission::create([
            'nama' => 'View Permission',
            'slug' => 'view-permission',
            'modul' => 'Permission',
        ]);

        $role->givePermissionTo($viewPermission);
        $user->assignRole($role);

        $targetPermission = Permission::create([
            'nama' => 'Export Data',
            'slug' => 'export-data',
            'modul' => 'Permission',
        ]);

        $this->actingAs($user)
            ->put(route('admin.permission.update', $targetPermission), [
                'nama' => 'Import Data',
                'slug' => 'import-data',
                'modul' => 'Permission',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('permissions', [
            'id' => $targetPermission->id,
            'nama' => 'Export Data',
            'slug' => 'export-data',
        ]);

        $this->assertDatabaseMissing('permissions', [
            'slug' => 'import-data',
        ]);
    }

    public function test_permission_update_requires_name_and_module(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Edit Permission',
            'slug' => 'edit-permission',
            'modul' => 'Permission',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);
        $permission = Permission::create([
            'nama' => 'View User',
            'slug' => 'view-user',
            'modul' => 'User',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.permission.update', $permission), [
                'nama' => '',
                'modul' => '',
            ])
            ->assertSessionHasErrors(['nama', 'modul']);

        $errors = session('errors')->getBag('default');
        $this->assertSame('nama wajib diisi.', $errors->first('nama'));
        $this->assertSame('modul wajib diisi.', $errors->first('modul'));

        $this->assertDatabaseHas('permissions', [
            'id' => $permission->id,
            'nama' => 'View User',
            'modul' => 'User',
        ]);
    }
    // -20 akan memastikan pengguna yang
    // hanya memiliki view-permission tidak bisa menghapus Permission.

    public function test_user_without_delete_permission_cannot_delete_permission(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewPermission = Permission::create([
            'nama' => 'View Permission',
            'slug' => 'view-permission',
            'modul' => 'Permission',
        ]);

        $role->givePermissionTo($viewPermission);
        $user->assignRole($role);

        $targetPermission = Permission::create([
            'nama' => 'Export Data',
            'slug' => 'export-data',
            'modul' => 'Permission',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.permission.destroy', $targetPermission))
            ->assertForbidden();

        $this->assertDatabaseHas('permissions', [
            'id' => $targetPermission->id,
            'slug' => 'export-data',
        ]);
    }
    // 21: Admin dapat menghapus Permission

    public function test_admin_with_delete_permission_can_delete_permission(): void
    {
        $admin = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $deletePermission = Permission::create([
            'nama' => 'Delete Permission',
            'slug' => 'delete-permission',
            'modul' => 'Permission',
        ]);

        $adminRole->givePermissionTo($deletePermission);
        $admin->assignRole($adminRole);

        $targetPermission = Permission::create([
            'nama' => 'Export Data',
            'slug' => 'export-data',
            'modul' => 'Permission',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.permission.destroy', $targetPermission))
            ->assertRedirect('/');

        $this->assertDatabaseMissing('permissions', [
            'id' => $targetPermission->id,
        ]);
    }

    public function test_permission_in_use_by_a_role_can_be_deleted_and_detached(): void
    {
        $admin = User::factory()->create();

        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $deletePermission = Permission::create([
            'nama' => 'Delete Permission',
            'slug' => 'delete-permission',
            'modul' => 'Permission',
        ]);

        $adminRole->givePermissionTo($deletePermission);
        $admin->assignRole($adminRole);

        $targetPermission = Permission::create([
            'nama' => 'Export Data',
            'slug' => 'export-data',
            'modul' => 'Permission',
        ]);

        $mahasiswaRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $mahasiswaRole->givePermissionTo($targetPermission);

        $this->assertDatabaseHas('role_permissions', [
            'role_id' => $mahasiswaRole->id,
            'permission_id' => $targetPermission->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.permission.destroy', $targetPermission))
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Permission berhasil dihapus.');

        $this->assertDatabaseMissing('permissions', [
            'id' => $targetPermission->id,
        ]);

        $this->assertDatabaseMissing('role_permissions', [
            'role_id' => $mahasiswaRole->id,
            'permission_id' => $targetPermission->id,
        ]);
    }

    public function test_admin_can_delete_a_seeded_permission(): void
    {
        (new PermissionSeeder)->run();

        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);
        $adminRole->givePermissionTo('delete-permission');
        $seededPermission = Permission::where('slug', 'view-user')->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.permission.destroy', $seededPermission))
            ->assertRedirect()
            ->assertSessionHas('success', 'Permission berhasil dihapus.');

        $this->assertDatabaseMissing('permissions', ['id' => $seededPermission->id]);
    }
    //  23: Cascade delete user_roles
    // menguji tabel pivot satunya, yaitu user_roles.
    // Tujuannya memastikan ketika sebuah User dihapus,
    // seluruh relasi Role miliknya ikut terhapus dari tabel pivot.

    public function test_deleting_user_also_deletes_user_role_pivot(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $user->assignRole($role);

        $this->assertDatabaseHas('user_roles', [
            'user_id' => $user->id,
            'role_id' => $role->id,
        ]);

        $user->delete();

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $user->id,
            'role_id' => $role->id,
        ]);
    }

    //  24 — User tanpa permission tidak dapat membuat Role
    // Tujuannya memastikan endpoint role.
    // store benar-benar dilindungi oleh permission create-role.
    public function test_user_without_create_role_permission_cannot_create_role(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('admin.role.store'), [
                'nama' => 'Dosen',
                'slug' => 'dosen',
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('roles', [
            'slug' => 'dosen',
        ]);
    }
    //     25 — User tanpa permission tidak dapat menghapus Role
    // Sekarang kita uji perlindungan endpoint role.destroy.
    // Pengguna hanya memiliki Role biasa tanpa permission delete-role.

    public function test_user_without_delete_role_permission_cannot_delete_role(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $this->actingAs($user)
            ->delete(route('admin.role.destroy', $role))
            ->assertForbidden();

        $this->assertDatabaseHas('roles', [
            'id' => $role->id,
            'slug' => 'mahasiswa',
        ]);
    }

    // 26 — Admin dengan permission delete-role dapat menghapus Role
    // Sekarang kita uji jalur sebaliknya: pengguna yang memiliki
    // permission delete-role seharusnya dapat menghapus Role.
    public function test_admin_with_delete_role_permission_can_delete_role(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $permission = Permission::create([
            'nama' => 'Delete Role',
            'modul' => 'Role',
            'slug' => 'delete-role',
        ]);

        $adminRole->givePermissionTo($permission);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.role.destroy', $targetRole))
            ->assertRedirect();

        $this->assertDatabaseMissing('roles', [
            'id' => $targetRole->id,
        ]);
    }

    public function test_admin_without_delete_role_permission_cannot_see_or_use_delete_action(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'View Role',
            'slug' => 'view-role',
            'modul' => 'Role',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);
        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.role.index'))
            ->assertOk()
            ->assertDontSee('Hapus role Mahasiswa')
            ->assertDontSee('Hapus role Admin');

        $this->actingAs($admin)
            ->delete(route('admin.role.destroy', $targetRole))
            ->assertForbidden();

        $this->assertDatabaseHas('roles', ['id' => $targetRole->id]);
    }

    public function test_role_in_use_by_a_user_can_be_deleted_and_detached(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);
        $deleteRolePermission = Permission::create([
            'nama' => 'Delete Role',
            'modul' => 'Role',
            'slug' => 'delete-role',
        ]);
        $adminRole->givePermissionTo($deleteRolePermission);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);
        $targetUser = User::factory()->create();
        $targetUser->assignRole($targetRole);

        $this->actingAs($admin)
            ->delete(route('admin.role.destroy', $targetRole))
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Role berhasil dihapus.');

        $this->assertDatabaseMissing('roles', ['id' => $targetRole->id]);
        $this->assertDatabaseMissing('user_roles', [
            'role_id' => $targetRole->id,
            'user_id' => $targetUser->id,
        ]);
    }

    public function test_admin_cannot_delete_the_admin_role(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Delete Role',
            'slug' => 'delete-role',
            'modul' => 'Role',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->delete(route('admin.role.destroy', $adminRole))
            ->assertRedirect('/')
            ->assertSessionHas('error', 'Role admin tidak dapat dihapus.');

        $this->assertDatabaseHas('roles', ['id' => $adminRole->id, 'slug' => 'admin']);
    }

    public function test_admin_cannot_assign_admin_role_to_another_user(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Edit User Roles',
            'slug' => 'user-edit-role',
            'modul' => 'User',
        ]));
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'Update User Roles',
            'slug' => 'user-update-role',
            'modul' => 'User',
        ]));
        $mahasiswaRole = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);
        $target = User::factory()->create();
        $target->assignRole($mahasiswaRole);

        $this->actingAs($admin)
            ->get(route('admin.user.roles.edit', $target))
            ->assertOk()
            ->assertDontSee('value="'.$adminRole->id.'"', false);

        $this->put(route('admin.user.roles.update', $target), [
            'roles' => [$adminRole->id],
        ])
            ->assertRedirect()
            ->assertSessionHasErrors([
                'roles' => 'Role admin hanya boleh dimiliki admin sistem dan tidak dapat diberikan kepada user lain.',
            ]);

        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $target->id,
            'role_id' => $adminRole->id,
        ]);
        $this->assertDatabaseHas('user_roles', [
            'user_id' => $target->id,
            'role_id' => $mahasiswaRole->id,
        ]);
    }

    // 27 — User tanpa permission tidak dapat mengakses
    // halaman pengaturan Permission pada Role
    // Kita lanjut menguji endpoint role.permissions.edit.
    // Pengguna yang hanya memiliki view-role tidak boleh membuka
    // halaman pengaturan Permission suatu Role karena endpoint tersebut
    // membutuhkan role-edit-permission.
    public function test_user_without_role_edit_permission_cannot_access_role_permissions_edit(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewRole = Permission::create([
            'nama' => 'View Role',
            'modul' => 'Role',
            'slug' => 'view-role',
        ]);

        $role->givePermissionTo($viewRole);
        $user->assignRole($role);

        $this->actingAs($user)
            ->get(route('admin.role.permissions.edit', $role))
            ->assertForbidden();
    }

    // 28 — User tanpa permission tidak dapat memperbarui Permission pada Role
    // uji endpoint role.permissions.update.
    // Pengguna hanya memiliki role-edit-permission,
    // tetapi tidak memiliki role-update-permission. Dengan demikian,
    // ia tidak boleh menyimpan perubahan.
    public function test_user_without_role_update_permission_cannot_update_role_permissions(): void
    {
        $user = User::factory()->create();

        $role = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $editPermission = Permission::create([
            'nama' => 'Role Edit Permission',
            'modul' => 'Role',
            'slug' => 'role-edit-permission',
        ]);

        $newPermission = Permission::create([
            'nama' => 'View User',
            'modul' => 'User',
            'slug' => 'view-user',
        ]);

        $role->givePermissionTo($editPermission);
        $user->assignRole($role);

        $this->actingAs($user)
            ->put(route('admin.role.permissions.update', $role), [
                'permissions' => [$newPermission->id],
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('role_permissions', [
            'role_id' => $role->id,
            'permission_id' => $newPermission->id,
        ]);
    }

    //     29 — Admin dengan permission dapat memperbarui Permission pada Role
    // Sekarang kita uji jalur yang diizinkan.
    // Admin memiliki role-update-permission,
    // sehingga seharusnya dapat menambahkan Permission ke Role Mahasiswa.
    public function test_admin_with_role_update_permission_can_update_role_permissions(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $updatePermission = Permission::create([
            'nama' => 'Role Update Permission',
            'modul' => 'Role',
            'slug' => 'role-update-permission',
        ]);

        $adminRole->givePermissionTo($updatePermission);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewUser = Permission::create([
            'nama' => 'View User',
            'modul' => 'User',
            'slug' => 'view-user',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.role.permissions.update', $targetRole), [
                'permissions' => [$viewUser->id],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('role_permissions', [
            'role_id' => $targetRole->id,
            'permission_id' => $viewUser->id,
        ]);
    }

    //  30 — Menolak ID Permission yang tidak valid
    // Sekarang kita uji validasi input.
    // Jika Admin mengirimkan ID Permission yang tidak terdaftar,
    // sistem seharusnya menolak perubahan dan tidak menyimpan relasi tersebut.
    public function test_admin_cannot_assign_nonexistent_permission_to_role(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $updatePermission = Permission::create([
            'nama' => 'Role Update Permission',
            'modul' => 'Role',
            'slug' => 'role-update-permission',
        ]);

        $adminRole->givePermissionTo($updatePermission);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.role.permissions.update', $targetRole), [
                'permissions' => [999999],
            ])
            ->assertSessionHasErrors(['permissions.0']);

        $this->assertDatabaseMissing('role_permissions', [
            'role_id' => $targetRole->id,
            'permission_id' => 999999,
        ]);
    }
    //     31 — Menolak ID Permission duplikat
    // menguji apakah sistem
    // menolak ID Permission yang dikirim dua kali dalam satu permintaan.

    public function test_admin_cannot_assign_duplicate_permissions_to_role(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $updatePermission = Permission::create([
            'nama' => 'Role Update Permission',
            'modul' => 'Role',
            'slug' => 'role-update-permission',
        ]);

        $adminRole->givePermissionTo($updatePermission);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewUser = Permission::create([
            'nama' => 'View User',
            'modul' => 'User',
            'slug' => 'view-user',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.role.permissions.update', $targetRole), [
                'permissions' => [$viewUser->id, $viewUser->id],
            ])
            ->assertSessionHasErrors(['permissions.1']);

        $this->assertDatabaseMissing('role_permissions', [
            'role_id' => $targetRole->id,
            'permission_id' => $viewUser->id,
        ]);
    }

    //     32 — Admin dapat menghapus seluruh Permission dari sebuah Role
    // Berikutnya kita uji apakah Admin dapat mengosongkan
    // seluruh Permission milik Role lain.
    // Ini penting karena pengguna mungkin perlu mencabut semua akses dari suatu Role.
    public function test_admin_can_remove_all_permissions_from_role(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $updatePermission = Permission::create([
            'nama' => 'Role Update Permission',
            'modul' => 'Role',
            'slug' => 'role-update-permission',
        ]);

        $adminRole->givePermissionTo($updatePermission);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewUser = Permission::create([
            'nama' => 'View User',
            'modul' => 'User',
            'slug' => 'view-user',
        ]);

        $targetRole->givePermissionTo($viewUser);

        $this->assertDatabaseHas('role_permissions', [
            'role_id' => $targetRole->id,
            'permission_id' => $viewUser->id,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.role.permissions.update', $targetRole), [
                'permissions' => [],
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('role_permissions', [
            'role_id' => $targetRole->id,
            'permission_id' => $viewUser->id,
        ]);
    }

    //     33 — Admin dapat menghapus seluruh Permission ketika
    // field permissions tidak dikirim
    // Kita perlu menguji satu kondisi tambahan:
    // bagaimana jika formulir dikirim tanpa field permissions sama sekali?
    public function test_admin_can_remove_all_permissions_when_permissions_field_is_missing(): void
    {
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $updatePermission = Permission::create([
            'nama' => 'Role Update Permission',
            'modul' => 'Role',
            'slug' => 'role-update-permission',
        ]);

        $adminRole->givePermissionTo($updatePermission);

        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $targetRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);

        $viewUser = Permission::create([
            'nama' => 'View User',
            'modul' => 'User',
            'slug' => 'view-user',
        ]);

        $targetRole->givePermissionTo($viewUser);

        $this->actingAs($admin)
            ->put(route('admin.role.permissions.update', $targetRole), [])
            ->assertRedirect();

        $this->assertDatabaseMissing('role_permissions', [
            'role_id' => $targetRole->id,
            'permission_id' => $viewUser->id,
        ]);
    }
}
