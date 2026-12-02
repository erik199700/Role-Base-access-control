<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormRequestMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_validation_messages_are_in_indonesian(): void
    {
        $response = $this->from(route('registrasi'))->post(route('registrasi.store'), [
            'name' => 'A',
            'email' => 'alamat-tidak-valid',
            'password' => 'pendek',
            'password_confirmation' => 'berbeda',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);

        $errors = session('errors')->getBag('default');
        $this->assertSame('nama minimal 3 karakter.', $errors->first('name'));
        $this->assertSame('Format email tidak valid.', $errors->first('email'));
        $this->assertContains('Kata sandi minimal 12 karakter.', $errors->get('password'));
        $this->assertContains('Konfirmasi kata sandi tidak cocok.', $errors->get('password'));
    }

    public function test_invalid_login_messages_are_in_indonesian(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'alamat-tidak-valid',
                'password' => 'kata-sandi',
            ])
            ->assertSessionHasErrors(['email']);

        $this->assertSame(
            'Format email tidak valid.',
            session('errors')->getBag('default')->first('email')
        );
    }

    public function test_failed_login_uses_an_indonesian_authentication_message(): void
    {
        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'tidak.ada@example.test',
                'password' => 'kata-sandi-valid',
            ])
            ->assertSessionHasErrors(['email']);

        $this->assertSame(
            'email atau password salah',
            session('errors')->getBag('default')->first('email')
        );
    }

    public function test_role_form_validation_messages_are_in_indonesian(): void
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
            ->from(route('admin.role.create'))
            ->post(route('admin.role.store'), ['nama' => ''])
            ->assertSessionHasErrors(['nama', 'slug']);

        $errors = session('errors')->getBag('default');
        $this->assertSame('nama wajib diisi.', $errors->first('nama'));
        $this->assertSame('slug wajib diisi.', $errors->first('slug'));
    }

    public function test_search_validation_messages_are_in_indonesian_for_all_rbac_tables(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        foreach ([
            ['View User', 'view-user', 'User'],
            ['View Role', 'view-role', 'Role'],
            ['View Permission', 'view-permission', 'Permission'],
        ] as [$name, $slug, $module]) {
            $adminRole->givePermissionTo(Permission::create([
                'nama' => $name,
                'slug' => $slug,
                'modul' => $module,
            ]));
        }
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);
        $query = str_repeat('a', 101);

        foreach (['admin.user.index', 'admin.role.index', 'admin.permission.index'] as $route) {
            $this->actingAs($admin)
                ->get(route($route, ['search' => $query]))
                ->assertSessionHasErrors(['search']);

            $this->assertSame(
                'Pencarian maksimal 100 karakter.',
                session('errors')->getBag('default')->first('search')
            );
        }
    }
}
