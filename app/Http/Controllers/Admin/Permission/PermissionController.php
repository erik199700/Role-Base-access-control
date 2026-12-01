<?php

namespace App\Http\Controllers\Admin\Permission;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Permission\CreatePermissionRequest;
use App\Http\Requests\Admin\Permission\UpdatePermissionRequest;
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

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Permission::class);

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', 'string', Rule::in(['nama', 'modul', 'slug', 'created_at'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', 'integer', Rule::in([10, 20, 50])],
        ], [
            'search.max' => 'Pencarian maksimal :max karakter.',
        ], [
            'search' => 'pencarian',
        ]);
        $search = trim($validated['search'] ?? '');
        $sort = $validated['sort'] ?? 'modul';
        $direction = $validated['direction'] ?? 'asc';
        $perPage = (int) ($validated['per_page'] ?? 20);
        $query = Permission::query();
        $user = $request->user();
        $isAdmin = $user->hasRole('admin');
        $userPermissions = $isAdmin ? $user->getPermissionSlugs() : collect();

        if ($isAdmin) {
            $query->withCount('roles');
        } else {
            $query->whereHas('roles.users', function (Builder $users) use ($user): void {
                $users->whereKey($user->getKey());
            });
        }

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('nama', 'like', $search.'%')
                    ->orWhere('modul', 'like', $search.'%')
                    ->orWhere('slug', 'like', $search.'%');
            });
        }

        $query->orderBy($sort, $direction);

        if ($sort === 'modul') {
            $query->orderBy('slug');
        }

        $permissions = ManualPaginator::fromQuery($query, $request, $perPage);

        return view('admin.permission.index', compact(
            'permissions',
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
        Gate::authorize('create', Permission::class);

        return view('admin.permission.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreatePermissionRequest $request): RedirectResponse
    {
        Gate::authorize('create', Permission::class);

        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $roleAdmin = Role::where('slug', 'admin')->first();

            if (! $roleAdmin) {
                abort(500, 'Role admin tidak ditemukan.');
            }

            $permission = Permission::create($validated);

            $roleAdmin->givePermissionTo($permission);
        });

        return redirect()->route('permission.index')->with('success', 'Permission berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission): View
    {
        Gate::authorize('update', $permission);

        return view('admin.permission.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePermissionRequest $request, Permission $permission): RedirectResponse
    {
        Gate::authorize('update', $permission);

        $permission->update($request->validated());

        return redirect()->route('permission.index')->with('success', 'Permission berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission): RedirectResponse
    {
        Gate::authorize('delete', $permission);

        $permission->delete();

        return back()->with('success', 'Permission berhasil dihapus.');
    }
}
