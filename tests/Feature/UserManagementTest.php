<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_user(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.user.store'), [
                'name' => 'Pengguna Baru',
                'email' => 'pengguna.baru@example.test',
                'password' => 'Strong@123Ab',
                'password_confirmation' => 'Strong@123Ab',
            ])
            ->assertRedirect(route('admin.user.index'));

        $user = User::where('email', 'pengguna.baru@example.test')->firstOrFail();
        $this->assertSame('Pengguna Baru', $user->name);
        $this->assertTrue(Hash::check('Strong@123Ab', $user->password));
    }

    public function test_admin_can_create_a_user_and_return_to_the_create_form(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin)
            ->post(route('admin.user.store'), [
                'name' => 'Pengguna Berikutnya',
                'email' => 'pengguna.berikutnya@example.test',
                'password' => 'Strong@123Ab',
                'password_confirmation' => 'Strong@123Ab',
                'after_create' => 'create_another',
            ])
            ->assertRedirect(route('admin.user.create'))
            ->assertSessionHas('success', 'User berhasil ditambahkan.');

        $this->assertDatabaseHas('users', ['email' => 'pengguna.berikutnya@example.test']);
    }

    public function test_admin_can_update_a_user_without_changing_omitted_password(): void
    {
        $admin = $this->createAdmin();
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'nama.lama@example.test',
            'password' => 'OldPassword123!',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.user.update', $user), [
                'name' => 'Nama Baru',
                'email' => 'nama.baru@example.test',
            ])
            ->assertRedirect(route('admin.user.index'));

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('nama.baru@example.test', $user->email);
        $this->assertTrue(Hash::check('OldPassword123!', $user->password));
    }

    public function test_admin_can_delete_a_user_and_remove_their_role_links(): void
    {
        $admin = $this->createAdmin();
        $role = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $user = User::factory()->create();
        $user->assignRole($role);

        $this->actingAs($admin)
            ->delete(route('admin.user.destroy', $user))
            ->assertRedirect()
            ->assertSessionHas('success', 'User berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $user->id,
            'role_id' => $role->id,
        ]);
    }

    private function createAdmin(): User
    {
        $role = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        foreach ([
            ['Create User', 'create-user'],
            ['Edit User', 'edit-user'],
            ['Delete User', 'delete-user'],
        ] as [$name, $slug]) {
            $role->givePermissionTo(Permission::create([
                'nama' => $name,
                'slug' => $slug,
                'modul' => 'User',
            ]));
        }
        $admin = User::factory()->create();
        $admin->assignRole($role);

        return $admin;
    }
}
