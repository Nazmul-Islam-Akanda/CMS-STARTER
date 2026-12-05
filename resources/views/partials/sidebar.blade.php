<style>
    .sidebar-theme {
        background: linear-gradient(180deg, #f7fbfb 0%, #eef8f8 52%, #f7fbfb 100%);
        border-right: 1px solid #c8e3e5;
        box-shadow: 12px 0 34px rgba(43, 137, 143, .08);
        color: #1f2937;
        height: 100vh;
    }

    .sidebar-brand-wrap, .sidebar-logout-wrap { flex-shrink: 0; padding: 14px 12px; }
    .sidebar-brand {
        align-items: center; background: rgba(255,255,255,.88); border: 1px solid #c5e5e7;
        border-radius: 15px; display: flex; gap: 10px; min-height: 64px; padding: 10px;
    }
    .sidebar-brand-mark, .sidebar-nav-icon, .sidebar-logout-icon {
        align-items: center; display: flex; flex-shrink: 0; justify-content: center;
    }
    .sidebar-brand-mark {
        background: #fff; border: 1px solid #c5e5e7; border-radius: 999px;
        color: #fff; height: 46px; overflow: hidden; width: 46px;
    }
    .sidebar-brand-logo { height: 100%; object-fit: cover; width: 100%; }
    .sidebar-brand-copy { min-width: 0; }
    .sidebar-brand-eyebrow { color: #2b898f; display: block; font-size: 9px; font-weight: 900; letter-spacing: .1em; text-transform: uppercase; }
    .sidebar-brand-name { color: #17171f; display: block; font-size: 15px; font-weight: 900; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .sidebar-close {
        align-items: center; background: #e8f6f7; border: 1px solid #b8dde0; border-radius: 9px;
        color: #1f6f74; display: flex; height: 32px; justify-content: center; margin-left: auto; width: 32px;
    }
    @media (min-width: 769px) { .sidebar-close { display: none; } }
    .sidebar-menu-scroll { flex: 1; overflow-y: auto; padding: 6px 12px 14px; }
    .sidebar-menu-label { color: #668177; font-size: 10px; font-weight: 900; letter-spacing: .1em; margin: 8px 10px 7px; text-transform: uppercase; }
    .sidebar-nav-list { display: flex; flex-direction: column; gap: 5px; }
    .sidebar-nav-item, .sidebar-logout {
        align-items: center; border: 1px solid transparent; border-radius: 12px; color: #46564f;
        display: flex; font-size: 13px; font-weight: 800; gap: 10px; min-height: 45px;
        padding: 7px 9px; text-decoration: none; transition: .2s ease; width: 100%;
    }
    .sidebar-nav-item:hover, .sidebar-nav-item.is-active { background: #fff; border-color: #c8e3e5; color: #1f6f74; }
    .sidebar-nav-icon { background: #e5f5f6; border-radius: 9px; color: #239aa7; height: 30px; width: 30px; }
    .sidebar-nav-arrow { margin-left: auto; transition: transform .2s ease; }
    .sidebar-submenu { border-left: 1px dashed #99d0d5; margin: 4px 0 6px 15px; padding: 2px 0 2px 16px; }
    .sidebar-submenu-link { align-items: center; border-radius: 9px; color: #607169; display: flex; font-size: 12px; font-weight: 700; gap: 9px; padding: 9px; text-decoration: none; }
    .sidebar-submenu-link:hover, .sidebar-submenu-link.is-active { background: #e1f1f3; color: #00775b; }
    .sidebar-logout-wrap { border-top: 1px solid #d1e7e9; }
    .sidebar-logout { background: #fff7f7; border-color: #fecaca; color: #c81e1e; }
    .sidebar-logout-icon { background: #feecec; border-radius: 9px; height: 30px; width: 30px; }
</style>

<aside id="sidebar" class="sidebar sidebar-theme flex flex-col">
    <div class="sidebar-brand-wrap">
        <div class="sidebar-brand">
            <div class="sidebar-brand-mark">
                <img src="{{ $settings?->logo ?: asset('images/default.svg') }}"
                    alt="{{ $settings?->business_name ?: config('app.name') }} logo" class="sidebar-brand-logo">
            </div>
            <div class="sidebar-brand-copy">
                <span class="sidebar-brand-name">{{ $settings->business_name ?? config('app.name') }}</span>
            </div>
            <button id="closeSidebar" type="button" class="sidebar-close md:hidden" aria-label="Close sidebar">
                <i class="fa-solid fa-arrow-left"></i>
            </button>
        </div>
    </div>

    @php
        $settingsActive = request()->routeIs('user.roles.*', 'users.*', 'business-settings.*');
        $settingsVisible = checkAdminPermission('user.roles.list')
            || checkAdminPermission('users.list')
            || checkAdminPermission('business-settings.edit');
    @endphp

    <nav class="sidebar-menu-scroll" aria-label="Admin navigation">
        <div class="sidebar-menu-label">Workspace</div>
        <div class="sidebar-nav-list">
            <a href="{{ route('user.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('user.dashboard') ? 'is-active' : '' }}">
                <span class="sidebar-nav-icon"><i class="fas fa-house"></i></span>
                <span>Dashboard</span>
            </a>

            @hasPermission('media.index')
                <a href="{{ route('media.index') }}" class="sidebar-nav-item {{ request()->routeIs('media.*') ? 'is-active' : '' }}">
                    <span class="sidebar-nav-icon"><i class="fas fa-photo-film"></i></span>
                    <span>Media Library</span>
                </a>
            @endHasPermission

            @if($settingsVisible)
                <div class="menu-section" data-toggle="settings">
                    <button type="button" class="sidebar-nav-item {{ $settingsActive ? 'is-active' : '' }}">
                        <span class="sidebar-nav-icon"><i class="fas fa-cog"></i></span>
                        <span>Settings</span>
                        <i class="fas fa-chevron-down sidebar-nav-arrow drop-arrow {{ $settingsActive ? 'rotate-180' : '-rotate-90' }}"></i>
                    </button>
                    <div class="sidebar-submenu {{ $settingsActive ? '' : 'hidden' }}" data-target="settings">
                        @hasPermission('user.roles.list')
                            <a href="{{ route('user.roles.list') }}" class="sidebar-submenu-link {{ request()->routeIs('user.roles.*') ? 'is-active' : '' }}">
                                <i class="fas fa-user-shield"></i><span>Role</span>
                            </a>
                        @endHasPermission
                        @hasPermission('users.list')
                            <a href="{{ route('users.list') }}" class="sidebar-submenu-link {{ request()->routeIs('users.*') ? 'is-active' : '' }}">
                                <i class="fas fa-user"></i><span>User</span>
                            </a>
                        @endHasPermission
                        @hasPermission('business-settings.edit')
                            <a href="{{ route('business-settings.edit') }}" class="sidebar-submenu-link {{ request()->routeIs('business-settings.*') ? 'is-active' : '' }}">
                                <i class="fas fa-briefcase"></i><span>Business Setting</span>
                            </a>
                        @endHasPermission
                    </div>
                </div>
            @endif
        </div>
    </nav>

    <div class="sidebar-logout-wrap">
        @hasPermission('error-logs.index')
            <a href="{{ route('error-logs.index') }}" class="sidebar-nav-item mb-2 {{ request()->routeIs('error-logs.*') ? 'is-active' : '' }}">
                <span class="sidebar-nav-icon"><i class="fa-solid fa-triangle-exclamation"></i></span>
                <span>Error Log</span>
            </a>
        @endHasPermission
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="sidebar-logout">
                <span class="sidebar-logout-icon"><i class="fas fa-sign-out-alt"></i></span><span>Logout</span>
            </button>
        </form>
    </div>
</aside>
