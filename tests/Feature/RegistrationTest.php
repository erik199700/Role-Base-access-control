<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_assigns_mahasiswa_role_and_ignores_submitted_roles(): void
    {
        $mahasiswaRole = Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]);
        $mahasiswaRole->givePermissionTo(Permission::create([
            'nama' => 'View Mahasiswa Dashboard',
            'modul' => 'app',
            'slug' => 'view-mahasiswa-dashboard',
        ]));
        $adminRole = Role::create([
            'nama' => 'Admin',
            'slug' => 'admin',
        ]);

        $this->post(route('registrasi.store'), [
            'name' => 'Mahasiswa Baru',
            'email' => 'mahasiswa.baru@example.test',
            'password' => 'Strong@123Ab',
            'password_confirmation' => 'Strong@123Ab',
            'roles' => [$adminRole->id],
            'role' => 'admin',
        ])
            ->assertRedirect(route('login'));

        $user = User::where('email', 'mahasiswa.baru@example.test')->firstOrFail();

        $this->assertNull($user->email_verified_at);
        $this->assertDatabaseHas('user_roles', [
            'user_id' => $user->id,
            'role_id' => $mahasiswaRole->id,
        ]);
        $this->assertDatabaseMissing('user_roles', [
            'user_id' => $user->id,
            'role_id' => $adminRole->id,
        ]);

        $this->post(route('login.store'), [
            'email' => 'mahasiswa.baru@example.test',
            'password' => 'Strong@123Ab',
        ])->assertRedirect(route('mahasiswa.dashboard'));

        $this->get(route('mahasiswa.dashboard'))->assertOk();
    }

    public function test_registration_does_not_create_user_when_mahasiswa_role_is_missing(): void
    {
        $this->post(route('registrasi.store'), [
            'name' => 'Mahasiswa Baru',
            'email' => 'mahasiswa.baru@example.test',
            'password' => 'Strong@123Ab',
            'password_confirmation' => 'Strong@123Ab',
        ])->assertInternalServerError();

        $this->assertDatabaseMissing('users', [
            'email' => 'mahasiswa.baru@example.test',
        ]);
    }
}
