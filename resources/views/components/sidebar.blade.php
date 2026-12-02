<nav class="sidebar-nav">

    {{-- Pemeriksaan di sidebar hanya mengatur tampilan menu; route tetap dilindungi authorization. --}}
    @if (auth()->user()->hasAnyPermissionTo(['view-admin-dashboard', 'view-dosen-dashboard', 'view-mahasiswa-dashboard']))
    <a class="nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}"
       href="{{ route('dashboard') }}"
       @if (request()->routeIs('dashboard')) aria-current="page" @endif>
        <i class="bi bi-house-door" aria-hidden="true"></i>
        <span>Dashboard</span>
    </a>
    @endif

    @if ($userPermissions->contains('view-user'))
        <a class="nav-item {{ request()->routeIs('admin.user.index') ? 'is-active' : '' }}"
           href="{{ route('admin.user.index') }}">
            <i class="bi bi-people-fill" aria-hidden="true"></i>
            <span>Users</span>
        </a>
    @endif

    @if ($userPermissions->contains('view-role'))
        <a class="nav-item {{ request()->routeIs('admin.role.index') ? 'is-active' : '' }}"
           href="{{ route('admin.role.index') }}">
            <i class="bi bi-person-gear" aria-hidden="true"></i>
            <span>Role</span>
        </a>
    @endif

    @if ($userPermissions->contains('view-permission'))
        <a class="nav-item {{ request()->routeIs('admin.permission.index') ? 'is-active' : '' }}"
           href="{{ route('admin.permission.index') }}">
            <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
            <span>Permission</span>
        </a>
    @endif

</nav>