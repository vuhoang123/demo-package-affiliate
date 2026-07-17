@extends('affiliate::layouts.app')

@section('title', 'My Profile')

@section('content')
    @php
        $userColumns = config('affiliate.user_columns', []);
        $name = $user->getAttribute($userColumns['name'] ?? 'name') ?: 'Affiliate';
        $email = $user->getAttribute($userColumns['email'] ?? 'email') ?: 'N/A';
        $phone = $user->getAttribute($userColumns['phone'] ?? 'phone') ?: 'N/A';
        $rankName = $affiliate->rank?->name ?: 'Unranked';
        $rankColor = (string) ($affiliate->rank?->color ?: '#64748b');
        $rankColor = preg_match('/^#[0-9a-fA-F]{6}$/', $rankColor) ? $rankColor : '#64748b';
        $commissionRate = rtrim(rtrim(number_format($affiliate->commission_rate, 2), '0'), '.');
        $currency = config('affiliate.currency', 'USD');
    @endphp

    <div class="af-page-heading">
        <div>
            <p class="af-eyebrow">Affiliate account</p>
            <h1>My Profile</h1>
        </div>
        <span class="af-status {{ $affiliate->is_active ? 'is-active' : 'is-inactive' }}">
            {{ $affiliate->is_active ? 'Active' : 'Inactive' }}
        </span>
    </div>

    @if (session('status'))
        <div class="af-alert is-success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="af-alert is-error" role="alert">
            <strong>Please check the form.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="af-profile-grid">
        <section class="af-panel af-identity-panel">
            <div class="af-avatar" aria-hidden="true">{{ strtoupper(substr((string) $name, 0, 1)) }}</div>
            <div>
                <h2>{{ $name }}</h2>
                <p>{{ $email }}</p>
                <p>{{ $phone }}</p>
            </div>
        </section>

        <section class="af-panel">
            <div class="af-panel-heading">
                <h2>Affiliate level</h2>
                <span class="af-rank" style="--af-rank-color: {{ $rankColor }}">{{ $rankName }}</span>
            </div>
            <dl class="af-metrics">
                <div>
                    <dt>Commission rate</dt>
                    <dd>{{ $commissionRate }}%</dd>
                </div>
                <div>
                    <dt>Available balance</dt>
                    <dd>{{ $currency }} {{ number_format((float) $affiliate->balance, 2) }}</dd>
                </div>
                <div>
                    <dt>Total earned</dt>
                    <dd>{{ $currency }} {{ number_format((float) $affiliate->total_earned, 2) }}</dd>
                </div>
            </dl>
        </section>

        <section class="af-panel">
            <div class="af-panel-heading">
                <h2>Your affiliate link</h2>
                <span class="af-code">{{ $affiliate->ref_code }}</span>
            </div>
            <p class="af-muted">Share this link to attribute new orders to your account.</p>
            <div class="af-copy-field">
                <input id="affiliate-referral-url" type="text" value="{{ $referralUrl }}" readonly>
                <button type="button" class="af-button is-secondary" data-copy-target="affiliate-referral-url">Copy</button>
            </div>
        </section>

        <section class="af-panel">
            <div class="af-panel-heading">
                <h2>Change password</h2>
            </div>
            <form method="POST" action="{{ route(config('affiliate.route_name_prefix', 'affiliate-management.') . 'profile.password') }}"
                class="af-form">
                @csrf
                @method('PUT')

                <label>
                    <span>Current password</span>
                    <input type="password" name="current_password" autocomplete="current-password" required>
                </label>
                <label>
                    <span>New password</span>
                    <input type="password" name="password" minlength="8" autocomplete="new-password" required>
                </label>
                <label>
                    <span>Confirm new password</span>
                    <input type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required>
                </label>

                <div class="af-form-actions">
                    <button type="submit" class="af-button">Update password</button>
                </div>
            </form>
        </section>
    </div>
@endsection
