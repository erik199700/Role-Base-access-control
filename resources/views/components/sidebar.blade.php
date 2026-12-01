<nav class="sidebar-nav">

    @if (auth()->user()->hasRole('admin') || $userPermissions->contains('view-dashboard'))
    <a class="nav-item {{ request()->routeIs('dashboard') ? 'is-active' : '' }}"
       href="{{ route('dashboard') }}"
       aria-current="page">
        <i class="bi bi-house-door" aria-hidden="true"></i>
        <span>Dashboard</span>
    </a>
    @endif

    @if (auth()->user()->hasRole('admin') || $userPermissions->contains('view-user'))
        <a class="nav-item {{ request()->routeIs('user.index') ? 'is-active' : '' }}"
           href="{{ route('user.index') }}">
            <i class="bi bi-people-fill" aria-hidden="true"></i>
            <span>Users</span>
        </a>
    @endif

    @if (auth()->user()->hasRole('admin') || $userPermissions->contains('view-role'))
        <a class="nav-item {{ request()->routeIs('role.index') ? 'is-active' : '' }}"
           href="{{ route('role.index') }}">
            <i class="bi bi-person-gear" aria-hidden="true"></i>
            <span>Role</span>
        </a>
    @endif

    @if (auth()->user()->hasRole('admin') || $userPermissions->contains('view-permission'))
        <a class="nav-item {{ request()->routeIs('permission.index') ? 'is-active' : '' }}"
           href="{{ route('permission.index') }}">
            <i class="bi bi-shield-lock-fill" aria-hidden="true"></i>
            <span>Permission</span>
        </a>
    @endif

</nav>