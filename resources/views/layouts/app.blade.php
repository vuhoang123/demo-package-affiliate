<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Affiliate Management')</title>
    <link rel="stylesheet" href="{{ asset('vendor/affiliate/affiliate.css') }}">
</head>

@php
    $routeNamePrefix = config('affiliate.route_name_prefix', 'affiliate-management.');
    $primaryColor = (string) config('affiliate.ui.primary_color', '#e73121');
    $primaryColor = preg_match('/^#[0-9a-fA-F]{6}$/', $primaryColor) ? $primaryColor : '#e73121';
    $userColumns = config('affiliate.user_columns', []);
    $currentUser = request()->user(config('affiliate.auth_guard'));
@endphp

<body class="af-body" style="--af-primary: {{ $primaryColor }};">
    <header class="af-header">
        <div class="af-header-inner">
            <a class="af-brand" href="{{ route($routeNamePrefix . 'profile.show') }}">
                @if (config('affiliate.ui.logo_url'))
                    <img src="{{ config('affiliate.ui.logo_url') }}" alt="" class="af-logo">
                @else
                    <span class="af-brand-mark" aria-hidden="true">A</span>
                @endif
                <span>{{ config('affiliate.ui.brand', 'Affiliate Management') }}</span>
            </a>

            <nav class="af-nav" aria-label="Affiliate navigation">
                <a href="{{ route($routeNamePrefix . 'profile.show') }}"
                    class="af-nav-link {{ request()->routeIs($routeNamePrefix . 'profile.*') || request()->routeIs($routeNamePrefix . 'index') ? 'is-active' : '' }}">
                    My Profile
                </a>
                <a href="{{ route($routeNamePrefix . 'orders.index') }}"
                    class="af-nav-link {{ request()->routeIs($routeNamePrefix . 'orders.*') ? 'is-active' : '' }}">
                    Orders
                </a>
            </nav>

            <div class="af-user">
                {{ $currentUser?->getAttribute($userColumns['name'] ?? 'name') ?? 'Affiliate' }}
            </div>
        </div>
    </header>

    <main class="af-main">
        @yield('content')
    </main>

    <script src="{{ asset('vendor/affiliate/affiliate.js') }}" defer></script>
</body>

</html>
