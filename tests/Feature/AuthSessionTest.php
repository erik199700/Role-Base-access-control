<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_invalidates_the_authenticated_session(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_redirects_users_to_the_dashboard_for_their_role(): void
    {
        $routesByRole = [
            'admin' => 'admin.dashboard',
            'dosen' => 'dosen.dashboard',
            'mahasiswa' => 'mahasiswa.dashboard',
        ];

        foreach ($routesByRole as $roleSlug => $routeName) {
            $user = User::factory()->create();
            $user->assignRole(Role::create([
                'nama' => ucfirst($roleSlug),
                'slug' => $roleSlug,
            ]));

            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])->assertRedirect(route($routeName));

            auth()->logout();
        }
    }

    public function test_authenticated_mahasiswa_visiting_login_or_home_is_redirected_to_their_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]));

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('mahasiswa.dashboard'));

        $this->get('/')
            ->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_mahasiswa_can_only_access_the_dashboard_permission_granted_to_their_role(): void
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

        $mahasiswa = User::factory()->create();
        $mahasiswa->assignRole($mahasiswaRole);

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.dashboard'))
            ->assertOk();

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('dosen.dashboard'))->assertForbidden();
    }
}
