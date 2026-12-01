<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_role_with_a_generated_slug(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->post(route('role.store'), ['nama' => 'Petugas Akademik'])
            ->assertRedirect(route('role.index'));

        $this->assertDatabaseHas('roles', [
            'nama' => 'Petugas Akademik',
            'slug' => 'petugas-akademik',
        ]);
    }
}
