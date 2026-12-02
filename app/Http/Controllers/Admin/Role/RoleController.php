<?php

namespace App\Http\Controllers\Admin\Role;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Role\RoleCreateRequest;
use App\Http\Requests\Admin\Role\RolePermissionRequest;
use App\Http\Requests\Admin\Role\RoleUpdateRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Support\ManualPaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Role::class);

        $validated = $request->validate(
            [
                'search' => ['nullable', 'string', 'max:100'],
                'sort' => ['nullable', 'string', Rule::in(['nama', 'slug', 'created_at'])],
                'direction' => ['nullable', Rule::in(['asc', 'desc'])],
                'per_page' => ['nullable', 'integer', Rule::in([10, 20, 50])],
            ],
            [
                'search.max' => 'Pencarian maksimal :max karakter.',
            ],
            [
                'search' => 'pencarian',
            ]
        );
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'created_at';
        $direction = $validated['direction'] ?? ($sort === 'created_at' ? 'desc' : 'asc');
        $perPage = (int) ($validated['per_page'] ?? 10);
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');
        $userPermissions = $user->getPermissionSlugs();
        $query = Role::withCount('permissions');

        if ($isAdmin) {
            $query->withCount('users');
        } else {
            // Pengguna non-admin hanya melihat role yang benar-benar dimilikinya.
            $query->whereHas('users', function (Builder $users) use ($user): void {
                $users->whereKey($user->getKey());
            });
        }

        if ($search !== '') {
           $query->search($search);
        }

        $roles = ManualPaginator::fromQuery(
            $sort === 'created_at'
                ? $query->orderBy('created_at', $direction)
                : $query->orderBy($sort, $direction),
            $request,
            $perPage,
        );

        return view('admin.role.index', compact(
            'roles',
            'search',
            'isAdmin',
            'userPermissions',
            'sort',
            'direction',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        Gate::authorize('create', Role::class);

        return view('admin.role.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleCreateRequest $request): RedirectResponse
    {
        Role::create($request->validated());

        if ($request->input('after_create') === 'create_another') {
            return redirect()->route('admin.role.create')->with('success', 'Role berhasil ditambahkan.');
        }

        return redirect()->route('admin.role.index')->with('success', 'Role berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role): View
    {
        Gate::authorize('update', $role);

        return view('admin.role.edit', compact('role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleUpdateRequest $request, Role $role): RedirectResponse
    {
        $role->update($request->validated());

        return redirect()->route('admin.role.index')->with('success', 'Role berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role): RedirectResponse
    {
        Gate::authorize('delete', $role);

        // Role admin merupakan role sistem dan tidak boleh dihapus.
        if ($role->slug === 'admin') {
            return back()->with('error', 'Role admin tidak dapat dihapus.');
        }

        $role->delete();

        return back()->with('success', 'Role berhasil dihapus.');
    }

    public function editPermissions(Role $role): View
    {
        Gate::authorize('editPermissions', $role);

        $role->loadMissing('permissions');

        $permissions = Permission::orderBy('modul')->orderBy('nama')->get();
        $rolePermissionIds = $role->permissions->modelKeys();

        return view('admin.role.permission', compact('role', 'permissions', 'rolePermissionIds'));

    }

    public function updatePermissions(RolePermissionRequest $request, Role $role): RedirectResponse
    {
        $validated = $request->validated();

        // Daftar kosong berarti mencabut semua permission; transaksi menjaga sinkronisasi pivot tetap utuh.
        DB::transaction(function () use ($role, $validated): void {
            $role->syncPermissions($validated['permissions'] ?? []);
        });

        return redirect()->route('admin.role.index')->with('success', 'Permission role berhasil diperbarui.');
    }
}
