<nav class="sidebar-nav">

    @if (auth()->user()->hasRole('admin') || $userPermissions->contains('view-dashboard'))
    <a class="nav-item {{ request()->routeIs($rolePrefix . '.dashboard') ? 'is-active' : '' }}"
       href="{{ route($rolePrefix . '.dashboard') }}"
       @if (request()->routeIs($rolePrefix . '.dashboard')) aria-current="page" @endif>
        <i class="bi bi-house-door" aria-hidden="true"></i>
        <span>Dashboard</span>
    </a>
    @endif

    @if (auth()->user()->hasRole('admin') || $userPermissions->contains('view-user'))
        <a class="nav-item {{ request()->routeIs('admin.user.index') ? 'is-active' : '' }}"
           href="{{ route('admin.user.index') }}">
            <i class="bi bi-people-fill" aria-hidden="true"></i>
            <span>Users</span>
        </a>
    @endif

    @if (auth()->user()->hasRole('admin') || $userPermissions->contains('view-role'))
        <a class="nav-item {{ request()->routeIs('admin.role.index') ? 'is-active' : '' }}"
           href="{{ route('admin.role.index') }}">
            <i class="bi bi-person-gear" aria-hidden="true"></i>
            <span>Role</span>
        </a>
    @endif

    @if (auth()->user()->hasRole('admin') || $userPermissions->contains('view-permission'))
        <a class="nav-item {{ request()->routeIs('admin.permission.index') ? 'is-active' : '' }}"
           href="{{ route('admin.permission.index') }}">
            <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
            <span>Permission</span>
        </a>
    @endif

</nav>