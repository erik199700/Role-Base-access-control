<?php

namespace Tests\Feature;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ManualPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_manual_pagination_works_for_all_rbac_tables_and_keeps_search_query(): void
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

        foreach (range(1, 11) as $index) {
            User::factory()->create([
                'name' => sprintf('Paginatable User %02d', $index),
                'email' => sprintf('paginatable-user-%02d@example.test', $index),
            ]);

            Role::create([
                'nama' => sprintf('Paginatable Role %02d', $index),
                'slug' => sprintf('paginatable-role-%02d', $index),
            ]);
        }

        foreach (range(1, 21) as $index) {
            Permission::create([
                'nama' => sprintf('Paginatable Permission %02d', $index),
                'slug' => sprintf('paginatable-permission-%02d', $index),
                'modul' => 'Paginatable',
            ]);
        }

        $this->actingAs($admin);

        $this->assertPaginatorPageTwo(
            $this->get(route('admin.user.index', [
                'search' => 'Paginatable',
                'sort' => 'email',
                'direction' => 'asc',
                'per_page' => 10,
                'page' => 2,
            ])),
            'users',
            total: 11,
            perPage: 10,
            sort: 'email',
            expectedFirstValue: 'paginatable-user-11@example.test',
        );

        $this->assertPaginatorPageTwo(
            $this->get(route('admin.role.index', [
                'search' => 'Paginatable',
                'sort' => 'slug',
                'direction' => 'asc',
                'per_page' => 10,
                'page' => 2,
            ])),
            'roles',
            total: 11,
            perPage: 10,
            sort: 'slug',
            expectedFirstValue: 'paginatable-role-11',
        );

        $this->assertPaginatorPageTwo(
            $this->get(route('admin.permission.index', [
                'search' => 'Paginatable',
                'sort' => 'slug',
                'direction' => 'asc',
                'per_page' => 20,
                'page' => 2,
            ])),
            'permissions',
            total: 21,
            perPage: 20,
            sort: 'slug',
            expectedFirstValue: 'paginatable-permission-21',
        );
    }

    public function test_table_page_size_accepts_supported_values_and_rejects_others(): void
    {
        $adminRole = Role::create(['nama' => 'Admin', 'slug' => 'admin']);
        $adminRole->givePermissionTo(Permission::create([
            'nama' => 'View User',
            'slug' => 'view-user',
            'modul' => 'User',
        ]));
        $admin = User::factory()->create();
        $admin->assignRole($adminRole);

        $this->actingAs($admin)
            ->get(route('admin.user.index', ['per_page' => 20]))
            ->assertOk()
            ->assertViewHas('users', fn (LengthAwarePaginator $users): bool => $users->perPage() === 20);

        $this->get(route('admin.user.index', ['per_page' => 100]))
            ->assertSessionHasErrors(['per_page']);

        $this->get(route('admin.user.index', ['sort' => 'password']))
            ->assertSessionHasErrors(['sort']);
    }

    private function assertPaginatorPageTwo(
        TestResponse $response,
        string $viewKey,
        int $total,
        int $perPage,
        string $sort,
        string $expectedFirstValue,
    ): void {
        $response->assertOk()->assertViewHas(
            $viewKey,
            function (LengthAwarePaginator $paginator) use ($total, $perPage, $sort, $expectedFirstValue): bool {
                $query = [];
                parse_str(parse_url($paginator->url(1), PHP_URL_QUERY) ?? '', $query);

                return $paginator->currentPage() === 2
                    && $paginator->total() === $total
                    && $paginator->perPage() === $perPage
                    && $paginator->count() === 1
                    && $paginator->first()->getAttribute($sort) === $expectedFirstValue
                    && ($query['search'] ?? null) === 'Paginatable'
                    && ($query['page'] ?? null) === '1'
                    && ($query['sort'] ?? null) === $sort
                    && ($query['direction'] ?? null) === 'asc'
                    && ($query['per_page'] ?? null) === (string) $perPage;
            },
        );
    }
}
