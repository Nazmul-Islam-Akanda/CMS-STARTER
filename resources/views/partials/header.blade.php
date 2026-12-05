<style>
    .site-header {
        align-items: center;
        backdrop-filter: blur(14px);
        background: rgba(248, 255, 252, .92);
        border-bottom: 1px solid #d2e9eb;
        box-shadow: 0 8px 24px rgba(43, 137, 143, .06);
        display: flex;
        justify-content: space-between;
        min-height: 76px;
        padding: 11px 20px;
        position: sticky;
        top: 0;
        z-index: 90;
    }

    .header-left {
        align-items: center;
        display: flex;
        gap: 11px;
        min-width: 0;
    }

    .header-menu-button {
        align-items: center;
        background: #fff;
        border: 1px solid #c8e3e5;
        border-radius: 11px;
        color: #1f6f74;
        height: 42px;
        justify-content: center;
        transition: .2s ease;
        width: 42px;
    }

    .header-menu-button:hover {
        background: #2b898f;
        border-color: #2b898f;
        color: #fff;
    }

    .header-context-icon {
        align-items: center;
        background: #e1f3f4;
        border: 1px solid #c3e3e5;
        border-radius: 11px;
        color: #2b898f;
        display: flex;
        flex-shrink: 0;
        height: 42px;
        justify-content: center;
        width: 42px;
    }

    .header-context-copy {
        min-width: 0;
    }

    .header-eyebrow {
        color: #2b898f;
        display: block;
        font-size: 9px;
        font-weight: 900;
        letter-spacing: .1em;
        line-height: 1.2;
        text-transform: uppercase;
    }

    .header-title {
        color: #17171f;
        font-size: 18px;
        font-weight: 900;
        line-height: 1.25;
        margin: 2px 0 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .header-profile-wrap {
        position: relative;
    }

    .header-profile-trigger {
        align-items: center;
        background: #fff;
        border: 1px solid #c8e3e5;
        border-radius: 999px;
        box-shadow: 0 8px 22px rgba(43, 137, 143, .08);
        color: #33443d;
        display: flex;
        gap: 9px;
        padding: 5px 9px 5px 5px;
        transition: .2s ease;
    }

    .header-profile-trigger:hover,
    .header-profile-trigger[aria-expanded="true"] {
        background: #eff9f9;
        border-color: #89c9ce;
        box-shadow: 0 10px 24px rgba(43, 137, 143, .12);
    }

    .header-avatar-wrap {
        flex-shrink: 0;
        position: relative;
    }

    .header-avatar,
    .header-avatar-placeholder {
        border: 2px solid #fff;
        border-radius: 999px;
        box-shadow: 0 0 0 1px #b8dde0;
        height: 40px;
        width: 40px;
    }

    .header-avatar {
        object-fit: cover;
    }

    .header-avatar-placeholder {
        align-items: center;
        background: #dff1f2;
        color: #2b898f;
        display: flex;
        font-size: 15px;
        justify-content: center;
    }

    .header-online-dot {
        background: #22c55e;
        border: 2px solid #fff;
        border-radius: 999px;
        bottom: 0;
        height: 11px;
        position: absolute;
        right: -1px;
        width: 11px;
    }

    .header-online-dot.is-inactive {
        background: #94a3b8;
    }

    .header-user-copy {
        min-width: 0;
        text-align: left;
    }

    .header-user-name {
        color: #1f2937;
        display: block;
        font-size: 12px;
        font-weight: 900;
        line-height: 1.2;
        max-width: 145px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .header-user-role {
        color: #708078;
        display: block;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.2;
        margin-top: 2px;
        max-width: 145px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .header-profile-chevron {
        color: #2b898f;
        font-size: 10px;
        transition: transform .2s ease;
    }

    .header-profile-trigger[aria-expanded="true"] .header-profile-chevron {
        transform: rotate(180deg);
    }

    .header-profile-card {
        background: #fff;
        border: 1px solid #c8e3e5;
        border-radius: 16px;
        box-shadow: 0 22px 52px rgba(16, 24, 40, .16);
        min-width: 290px;
        overflow: hidden;
        position: absolute;
        right: 0;
        top: calc(100% + 10px);
        z-index: 1000;
    }

    .header-profile-card.hidden {
        display: none;
    }

    .header-profile-summary {
        align-items: center;
        background: linear-gradient(135deg, #f7fbfb 0%, #e8f6f7 100%);
        border-bottom: 1px solid #d2e9eb;
        display: flex;
        gap: 12px;
        padding: 16px;
    }

    .header-card-avatar,
    .header-card-avatar-placeholder {
        border: 3px solid #fff;
        border-radius: 13px;
        box-shadow: 0 8px 18px rgba(16, 24, 40, .12);
        flex-shrink: 0;
        height: 52px;
        width: 52px;
    }

    .header-card-avatar {
        object-fit: cover;
    }

    .header-card-avatar-placeholder {
        align-items: center;
        background: #dff1f2;
        color: #2b898f;
        display: flex;
        font-size: 19px;
        justify-content: center;
    }

    .header-card-name {
        color: #17171f;
        font-size: 14px;
        font-weight: 900;
        line-height: 1.25;
        margin: 0;
    }

    .header-card-role {
        color: #2b898f;
        font-size: 11px;
        font-weight: 800;
        margin: 2px 0;
    }

    .header-card-email {
        color: #718078;
        display: block;
        font-size: 11px;
        max-width: 185px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .header-profile-actions {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 10px;
    }

    .header-profile-action {
        align-items: center;
        background: transparent;
        border: 0;
        border-radius: 10px;
        color: #46564f;
        display: flex;
        font-size: 13px;
        font-weight: 800;
        gap: 10px;
        min-height: 42px;
        padding: 8px 10px;
        text-decoration: none;
        transition: .2s ease;
        width: 100%;
    }

    .header-profile-action-icon {
        align-items: center;
        background: #e1f3f4;
        border-radius: 8px;
        color: #2b898f;
        display: flex;
        height: 28px;
        justify-content: center;
        width: 28px;
    }

    .header-profile-action:hover {
        background: #eff9f9;
        color: #1f6f74;
    }

    .header-profile-action.is-logout {
        color: #b42318;
    }

    .header-profile-action.is-logout .header-profile-action-icon {
        background: #fff0f0;
        color: #dc2626;
    }

    .header-profile-action.is-logout:hover {
        background: #fff5f5;
        color: #991b1b;
    }

    @media (max-width: 768px) {
        .site-header {
            min-height: 68px;
            padding: 9px 12px;
        }

        .header-menu-button {
            display: flex;
        }

        .header-context-icon,
        .header-user-copy,
        .header-profile-chevron {
            display: none;
        }

        .header-title {
            font-size: 16px;
            max-width: 170px;
        }

        .header-profile-trigger {
            padding: 4px;
        }

        .header-profile-card {
            min-width: 280px;
            right: -2px;
        }
    }
</style>

@php
    $headerUser = auth()->user();
    $headerRole = optional($headerUser?->roles)->name ?? 'Super Admin';

    $headerPageTitle = match (true) {
        request()->routeIs('user.dashboard') => 'Dashboard',
        request()->routeIs('media.*') => 'Media Library',
        request()->routeIs('user.roles.*') => 'Roles',
        request()->routeIs('profile.*') => 'My Profile',
        request()->routeIs('users.*') => 'Users',
        request()->routeIs('business-settings.*') => 'Business Settings',
        request()->routeIs('error-logs.*') => 'Error Log',
        default => str(request()->segment(1) ?? 'Dashboard')->replace('-', ' ')->title(),
    };
@endphp

<header class="site-header">
    <div class="header-left">
        <button id="sidebarToggle" type="button" class="hamburg header-menu-button" aria-label="Open sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="header-context-icon">
            <i class="fa-solid fa-layer-group"></i>
        </div>

        <div class="header-context-copy">
            <h1 class="header-title">{{ $headerPageTitle }}</h1>
        </div>
    </div>

    <div class="header-profile-wrap">
        <button id="profileTrigger" type="button" class="header-profile-trigger" aria-expanded="false"
            aria-controls="profileCard">
            <span class="header-avatar-wrap">
                @if($headerUser->image)
                    <img src="{{ $headerUser->image }}" alt="{{ $headerUser->name }}" class="header-avatar"
                        data-header-image>
                    <span class="header-avatar-placeholder d-none" data-header-placeholder>
                        <i class="fa-solid fa-user"></i>
                    </span>
                @else
                    <span class="header-avatar-placeholder"><i class="fa-solid fa-user"></i></span>
                @endif
                <span
                    class="header-online-dot {{ $headerUser->status === 'active' ? '' : 'is-inactive' }}"></span>
            </span>
            <span class="header-user-copy">
                <span class="header-user-name">{{ $headerUser->name }}</span>
                <span class="header-user-role">{{ $headerRole }}</span>
            </span>
            <i class="fa-solid fa-chevron-down header-profile-chevron"></i>
        </button>

        <div id="profileCard" class="header-profile-card hidden">
            <div class="header-profile-summary">
                @if($headerUser->image)
                    <img src="{{ $headerUser->image }}" alt="{{ $headerUser->name }}" class="header-card-avatar"
                        data-header-image>
                    <span class="header-card-avatar-placeholder d-none" data-header-placeholder>
                        <i class="fa-solid fa-user"></i>
                    </span>
                @else
                    <span class="header-card-avatar-placeholder"><i class="fa-solid fa-user"></i></span>
                @endif
                <div class="min-w-0">
                    <h2 class="header-card-name">{{ $headerUser->name }}</h2>
                    <p class="header-card-role">{{ $headerRole }}</p>
                    <span class="header-card-email">{{ $headerUser->email }}</span>
                </div>
            </div>

            <div class="header-profile-actions">
                <a href="{{ route('profile.show') }}" class="header-profile-action">
                    <span class="header-profile-action-icon"><i class="fa-regular fa-user"></i></span>
                    <span>My Profile</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="header-profile-action is-logout">
                        <span class="header-profile-action-icon">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        </span>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const trigger = document.getElementById('profileTrigger');
        const card = document.getElementById('profileCard');

        if (!trigger || !card) return;

        document.querySelectorAll('[data-header-image]').forEach(function(image) {
            const showFallback = function() {
                image.classList.add('d-none');
                image.nextElementSibling?.classList.remove('d-none');
            };

            image.addEventListener('error', showFallback);

            if (image.complete && image.naturalWidth === 0) {
                showFallback();
            }
        });

        function setProfileMenu(open) {
            card.classList.toggle('hidden', !open);
            trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        trigger.addEventListener('click', function(event) {
            event.stopPropagation();
            setProfileMenu(trigger.getAttribute('aria-expanded') !== 'true');
        });

        card.addEventListener('click', function(event) {
            event.stopPropagation();
        });

        document.addEventListener('click', function() {
            setProfileMenu(false);
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                setProfileMenu(false);
                trigger.focus();
            }
        });
    });
</script>
