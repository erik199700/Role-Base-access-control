<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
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

    public function test_login_redirects_users_to_the_shared_dashboard(): void
    {
        foreach (['admin', 'dosen', 'mahasiswa'] as $roleSlug) {
            $user = User::factory()->create();
            $user->assignRole(Role::create([
                'nama' => ucfirst($roleSlug),
                'slug' => $roleSlug,
            ]));

            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'password',
            ])->assertRedirect(route('dashboard'));

            auth()->logout();
        }
    }

    public function test_authenticated_mahasiswa_visiting_login_or_home_is_redirected_to_the_shared_dashboard(): void
    {
        $user = User::factory()->create();
        $user->assignRole(Role::create([
            'nama' => 'Mahasiswa',
            'slug' => 'mahasiswa',
        ]));

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route('dashboard'));

        $this->get('/')
            ->assertRedirect(route('dashboard'));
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
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Area mahasiswa');

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('dosen.dashboard'))->assertForbidden();
    }

    public function test_dosen_can_only_access_the_dashboard_permission_granted_to_its_role(): void
    {
        $dosenRole = Role::create([
            'nama' => 'Dosen',
            'slug' => 'dosen',
        ]);
        $dosenRole->givePermissionTo(Permission::create([
            'nama' => 'View Dosen Dashboard',
            'modul' => 'app',
            'slug' => 'view-dosen-dashboard',
        ]));

        $dosen = User::factory()->create();
        $dosen->assignRole($dosenRole);

        $this->actingAs($dosen)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Area dosen')
            ->assertDontSee('Area mahasiswa')
            ->assertDontSee('Total User');

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('mahasiswa.dashboard'))->assertForbidden();
        $this->get(route('admin.user.index'))->assertForbidden();
        $this->get(route('admin.role.index'))->assertForbidden();
        $this->get(route('admin.permission.index'))->assertForbidden();
    }

    public function test_user_with_multiple_roles_sees_each_permitted_dashboard_section(): void
    {
        $dosenRole = Role::create(['nama' => 'Dosen', 'slug' => 'dosen']);
        $mahasiswaRole = Role::create(['nama' => 'Mahasiswa', 'slug' => 'mahasiswa']);
        $dosenRole->givePermissionTo(Permission::create([
            'nama' => 'View Dosen Dashboard',
            'modul' => 'app',
            'slug' => 'view-dosen-dashboard',
        ]));
        $mahasiswaRole->givePermissionTo(Permission::create([
            'nama' => 'View Mahasiswa Dashboard',
            'modul' => 'app',
            'slug' => 'view-mahasiswa-dashboard',
        ]));

        $user = User::factory()->create();
        $user->assignRole($dosenRole);
        $user->assignRole($mahasiswaRole);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Area dosen')
            ->assertSee('Area mahasiswa')
            ->assertDontSee('Total User');

        $this->get(route('dosen.dashboard'))->assertRedirect(route('dashboard'));
        $this->get(route('mahasiswa.dashboard'))->assertRedirect(route('dashboard'));
    }

    public function test_dashboard_reuses_loaded_role_permissions_instead_of_repeating_queries(): void
    {
        $role = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $role->givePermissionTo(Permission::create([
            'nama' => 'View Admin Dashboard',
            'modul' => 'app',
            'slug' => 'view-admin-dashboard',
        ]));

        $admin = User::factory()->create();
        $admin->assignRole($role);

        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk();

        $permissionQueries = array_filter(
            DB::getQueryLog(),
            fn (array $query): bool => strpos($query['query'], 'role_permissions') !== false
        );

        DB::disableQueryLog();

        $this->assertCount(1, $permissionQueries);
    }
}
