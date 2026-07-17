<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('affiliate.ui.brand', 'Affiliate Management'))</title>
    <link rel="stylesheet" href="{{ asset('vendor/affiliate/affiliate.css') }}">
</head>

@php
    $routeNamePrefix = config('affiliate.route_name_prefix', 'affiliate-management.');
    $primaryColor = (string) config('affiliate.ui.primary_color', '#e73121');
    $primaryColor = preg_match('/^#[0-9a-fA-F]{6}$/', $primaryColor) ? $primaryColor : '#e73121';
    $userColumns = config('affiliate.user_columns', []);
    $currentUser = request()->user(config('affiliate.auth_guard'));
    $affiliateName = $currentUser?->getAttribute($userColumns['name'] ?? 'name') ?: 'Affiliate';
    $affiliateEmail = $currentUser?->getAttribute($userColumns['email'] ?? 'email') ?: 'N/A';
    $affiliateInitials = collect(explode(' ', trim((string) $affiliateName)))
        ->filter()
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->implode('') ?: 'AF';
    $avatar = $currentUser?->getAttribute($userColumns['avatar'] ?? 'avatar');
    $avatarUrl = $avatar
        ? (str_starts_with((string) $avatar, 'http') || str_starts_with((string) $avatar, '/')
            ? $avatar
            : \Illuminate\Support\Facades\Storage::url($avatar))
        : null;
    $brand = config('affiliate.ui.brand', 'Affiliate Management');
    $logoUrl = config('affiliate.ui.logo_url');
    $profileRoute = route($routeNamePrefix . 'profile.show');
    $ordersRoute = route($routeNamePrefix . 'orders.index');
@endphp

<body class="af-body" style="--af-primary: {{ $primaryColor }};">
    <div class="af-shell">
        <button type="button" class="af-sidebar-overlay" data-sidebar-overlay aria-label="Close navigation"></button>

        <aside class="af-sidebar" data-sidebar>
            <button type="button" class="af-sidebar-close" data-sidebar-close aria-label="Close navigation">
                <x-lucide-x aria-hidden="true" />
            </button>

            <a href="{{ $profileRoute }}" class="af-sidebar-logo" aria-label="{{ $brand }}">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $brand }}">
                @else
                    <span class="af-brand-mark" aria-hidden="true">A</span>
                    <span>{{ $brand }}</span>
                @endif
            </a>

            <section class="af-sidebar-user">
                <div class="af-sidebar-initials" aria-hidden="true">{{ $affiliateInitials }}</div>
                <div>
                    <strong>{{ $affiliateName }}</strong>
                    <span>{{ $affiliateEmail }}</span>
                </div>
            </section>

            <nav class="af-sidebar-nav" aria-label="Affiliate navigation">
                <a href="{{ $profileRoute }}"
                    class="af-sidebar-link {{ request()->routeIs($routeNamePrefix . 'profile.*') || request()->routeIs($routeNamePrefix . 'index') ? 'is-active' : '' }}">
                    <x-lucide-shield-user aria-hidden="true" />
                    <span>My Profile</span>
                </a>
                <a href="{{ $ordersRoute }}"
                    class="af-sidebar-link {{ request()->routeIs($routeNamePrefix . 'orders.*') ? 'is-active' : '' }}">
                    <x-lucide-file-text aria-hidden="true" />
                    <span>Order Management</span>
                </a>
            </nav>

            @if (Route::has('logout'))
                <form method="POST" action="{{ route('logout') }}" class="af-sidebar-logout">
                    @csrf
                    <button type="submit">
                        <x-lucide-log-out aria-hidden="true" />
                        <span>Log Out</span>
                    </button>
                </form>
            @endif
        </aside>

        <div class="af-page-shell">
            <header class="af-header">
                <button type="button" class="af-icon-button af-menu-button" data-sidebar-toggle
                    aria-label="Toggle navigation" aria-expanded="false">
                    <x-lucide-menu aria-hidden="true" />
                </button>

                <div class="af-header-actions">
                    <div class="af-dropdown" data-dropdown>
                        <button type="button" class="af-icon-button af-notification-button" data-dropdown-trigger
                            aria-label="Notifications" aria-expanded="false">
                            <span>0</span>
                            <x-lucide-bell aria-hidden="true" />
                        </button>
                        <div class="af-dropdown-panel af-notification-panel" data-dropdown-panel hidden>
                            <div class="af-dropdown-heading">Notifications</div>
                            <p>No new notifications.</p>
                        </div>
                    </div>

                    <div class="af-dropdown" data-dropdown>
                        <button type="button" class="af-header-user" data-dropdown-trigger aria-expanded="false">
                            <span class="af-header-avatar">
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="">
                                @else
                                    <x-lucide-user aria-hidden="true" />
                                @endif
                            </span>
                            <span class="af-header-user-copy">
                                <strong>{{ $affiliateName }}</strong>
                                <span>Affiliate</span>
                            </span>
                            <x-lucide-chevron-down class="af-header-chevron" aria-hidden="true" />
                        </button>
                        <div class="af-dropdown-panel af-user-menu" data-dropdown-panel hidden>
                            <a href="{{ $profileRoute }}">Profile</a>
                            @if (Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit">Log Out</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </header>

            <main class="af-main">
                <div class="af-content">
                    @yield('content')
                </div>
                <footer class="af-footer">
                    Copyright &copy; {{ date('Y') }} | The One Digi Corp.
                </footer>
            </main>
        </div>
    </div>

    <div class="af-toast" data-toast role="status" aria-live="polite" hidden></div>
    <script src="{{ asset('vendor/affiliate/affiliate.js') }}" defer></script>
</body>

</html>
