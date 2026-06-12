@php
    $isAdmin = Auth::guard('admin')->check();
    $isWatchmen = Auth::guard('watchmen')->check();
    $isSales = Auth::guard('sales')->check();
    $headerUser = Auth::guard('admin')->user() ?? Auth::guard('watchmen')->user() ?? Auth::guard('sales')->user();
    $profileRoute = $isAdmin ? route('admin.profile') : ($isWatchmen ? route('watchmen.profile') : route('sales.profile'));
    $logoutRoute = $isAdmin ? route('admin.logout') : ($isWatchmen ? route('watchmen.logout') : route('sales.logout'));
    $dashboardRoute = $isAdmin ? url('admin/dashboard') : ($isWatchmen ? url('watchmen/dashboard') : url('sales/dashboard'));
    $roleLabel = $isAdmin ? 'Administrator' : ($isWatchmen ? 'Watchmen' : 'Sales Representative');
    $roleToneClass = $isAdmin ? 'app-header__role-badge--admin' : ($isWatchmen ? 'app-header__role-badge--watchmen' : 'app-header__role-badge--sales');
    $headerInitial = $headerUser && ! empty($headerUser->name) ? strtoupper(substr($headerUser->name, 0, 1)) : 'U';
@endphp

<nav class="main-header navbar navbar-expand navbar-white navbar-light app-header">
    <div class="app-header__left">
        <a class="nav-link app-header__menu-toggle" data-widget="pushmenu" href="#" role="button" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
        </a>

        <div class="app-header__welcome">
            <a href="{{ $dashboardRoute }}" class="app-header__brand">Deccan Staycations</a>
            <div class="app-header__welcome-copy">
                <span class="app-header__eyebrow">Workspace</span>
                <strong>Welcome{{ $headerUser ? ', ' . $headerUser->name : '' }}</strong>
            </div>
        </div>
    </div>

    <div class="app-header__right">
        <div class="app-header__role-badge {{ $roleToneClass }}">
            <span class="app-header__role-dot"></span>
            <span>{{ $roleLabel }}</span>
        </div>

        <a href="{{ $profileRoute }}" class="app-header__profile-card">
            <span class="app-header__avatar">{{ $headerInitial }}</span>
            <span class="app-header__profile-copy">
                <strong>{{ $headerUser->name ?? 'User' }}</strong>
                <span>View Profile</span>
            </span>
        </a>

        <a href="{{ $logoutRoute }}" class="app-header__quick-action confirm-logout" title="Logout">
            <i class="fa-solid fa-arrow-right-from-bracket"></i>
            <span class="d-none d-md-inline">Logout</span>
        </a>
    </div>
</nav>
