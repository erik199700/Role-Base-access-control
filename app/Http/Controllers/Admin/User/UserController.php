<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\User\UserCreateRequest;
use App\Http\Requests\Admin\User\UserRoleRequest;
use App\Http\Requests\Admin\User\UserUpdateRequest;
use App\Models\Role;
use App\Models\User;
use App\Support\ManualPaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $validated = $request->validate(
            [
                'search' => ['nullable', 'string', 'max:100'],
                'sort' => ['nullable', 'string', Rule::in(['name', 'email', 'created_at'])],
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

        $authenticatedUser = $request->user();
        $isAdmin = $authenticatedUser->hasRole('admin');
        $userPermissions = $authenticatedUser->getPermissionSlugs();
        $query = User::select(['id', 'name', 'email', 'created_at'])
            ->with('roles:id,nama,slug');

        // Selain admin, daftar hanya memuat akun milik pengguna yang sedang login.
        if (! $isAdmin) {
            $query->whereKey($authenticatedUser->getKey());
        }

        if ($search !== '') {
            $query->search($search);
        }

        $users = ManualPaginator::fromQuery(
            $query->orderBy($sort, $direction),
            $request,
            $perPage,
        );

        return view('admin.user.index', compact(
            'users',
            'userPermissions',
            'search',
            'isAdmin',
            'sort',
            'direction',
        ));
    }

    public function create(): View
    {
        Gate::authorize('create', User::class);

        return view('admin.user.create');
    }

    public function store(UserCreateRequest $request): RedirectResponse
    {
        User::create($request->validated());

        if ($request->input('after_create') === 'create_another') {
            return redirect()->route('admin.user.create')->with('success', 'User berhasil ditambahkan.');
        }

        return redirect()->route('admin.user.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        Gate::authorize('edit', $user);

        return view('admin.user.edit', compact('user'));
    }

    public function update(UserUpdateRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        if (! $request->filled('password')) {
            // Field password kosong berarti kata sandi tidak diminta untuk diubah.
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        // Berikan pesan yang jelas sebelum policy menolak penghapusan akun sendiri.
        if ($request->user()->is($user)) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        Gate::authorize('delete', $user);

        $user->delete();

        return back()->with('success', 'User berhasil dihapus.');
    }

    public function editRoles(Request $request, User $user): View
    {
        Gate::authorize('editRoles', $user);

        // Role admin adalah role sistem dan tidak dapat diberikan lewat formulir user biasa.
        $roles = Role::where('slug', '!=', 'admin')->orderBy('nama')->get();
        $userRoleIds = $user->roles()
            ->pluck('roles.id')
            ->toArray();

        return view('admin.user.role', compact(
            'user',
            'roles',
            'userRoleIds',
        ));
    }

    public function updateRoles(UserRoleRequest $request, User $user): RedirectResponse
    {
        $roles = array_map('intval', $request->validated('roles') ?? []);

        // Validasi ulang di sisi server untuk menolak penyisipan ID role admin secara manual.
        if ($roles !== [] && Role::whereKey($roles)->where('slug', 'admin')->exists()) {
            return back()
                ->withErrors(['roles' => 'Role admin hanya boleh dimiliki admin sistem dan tidak dapat diberikan kepada user lain.'])
                ->withInput();
        }

        // Perubahan pivot role diterapkan sebagai satu operasi atomik.
        DB::transaction(function () use ($user, $roles): void {
            $user->syncRoles($roles);
        });

        return redirect()->route('admin.user.index')->with('success', 'Role user berhasil diperbarui.');
    }
}
