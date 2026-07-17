@extends('affiliate::layouts.app')

@section('title', 'My Profile')

@section('content')
    @php
        $userColumns = config('affiliate.user_columns', []);
        $name = $user->getAttribute($userColumns['name'] ?? 'name') ?: 'Affiliate';
        $email = $user->getAttribute($userColumns['email'] ?? 'email') ?: 'N/A';
        $phone = trim((string) $user->getAttribute($userColumns['phone'] ?? 'phone')) ?: 'N/A';
        $initials = collect(explode(' ', trim((string) $name)))
            ->filter()
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('') ?: 'AF';
        $rankName = $affiliate->rank?->name ?: 'N/A';
        $bonusRate = (float) ($affiliate->bonus_rate ?? 0);
        $rankRate = (float) $affiliate->commission_rate;
        $rankMeta = \OneDigi\Affiliate\Models\AffiliateRank::buildDerivedPalette(
            $rankName,
            $affiliate->rank?->color,
        );
        $refCode = $affiliate->ref_code ?: 'PENDING';
        $currency = strtoupper((string) config('affiliate.currency', 'USD'));
        $balance = number_format((float) $affiliate->balance, 2);
        $balanceLabel = $currency === 'USD' ? '$' . $balance : $currency . ' ' . $balance;
        $qrSvg = \Illuminate\Support\Facades\Cache::remember(
            'affiliate:qr_svg:' . sha1($referralUrl),
            now()->addDay(),
            fn() => \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                ->size(220)
                ->margin(1)
                ->generate($referralUrl),
        );
    @endphp

    <div class="af-page-heading">
        <h1>My Profile</h1>
        <button type="button" class="af-button" data-modal-open="affiliate-password-modal">
            <x-lucide-lock aria-hidden="true" />
            <span>Change Password</span>
        </button>
    </div>

    @if (session('status'))
        <div class="af-alert is-success" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="af-alert is-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="af-profile-grid">
        <div class="af-profile-column">
            <section class="af-card af-identity-card">
                <div class="af-profile-avatar" aria-hidden="true">{{ $initials }}</div>
                <div>
                    <h2>{{ $name }}</h2>
                    <div class="af-contact-list">
                        <span>
                            <x-lucide-mail aria-hidden="true" />
                            {{ $email }}
                        </span>
                        <span>
                            <x-lucide-phone aria-hidden="true" />
                            {{ $phone }}
                        </span>
                    </div>
                </div>
            </section>

            <section class="af-rank-card"
                style="--af-rank-border: {{ $rankMeta['border'] }}; --af-rank-text: {{ $rankMeta['text'] }}; --af-rank-badge: {{ $rankMeta['badge'] }}; --af-rank-background: {{ $rankMeta['bg'] }};">
                <h3>Level</h3>
                <div class="af-rank-line">
                    <strong>{{ $rankName }}</strong>
                    @if ($bonusRate > 0)
                        <span>Bonus: {{ rtrim(rtrim(number_format($bonusRate, 2), '0'), '.') }}%</span>
                    @endif
                </div>
                <p>Earn up to {{ rtrim(rtrim(number_format($rankRate, 2), '0'), '.') }}% commission on each booking</p>
            </section>

            <section class="af-card af-balance-card">
                <h3>Available Balance</h3>
                <div>
                    <strong>{{ $balanceLabel }}</strong>
                    <span>0% last month</span>
                </div>
            </section>
        </div>

        <section class="af-card af-link-card">
            <h3>Your Affiliate Link</h3>
            <div class="af-referral-link">
                <x-lucide-link aria-hidden="true" />
                <span id="affiliate-ref-link">{{ $referralUrl }}</span>
            </div>
            <button type="button" class="af-button is-outline" data-copy-target="affiliate-ref-link">
                Copy Link
            </button>

            <div class="af-divider"><span>Or</span></div>

            <div id="affiliate-qr-code" class="af-qr-code"
                data-file-name="affiliate-{{ $refCode }}-qr.svg">
                {!! $qrSvg !!}
            </div>
            <button type="button" class="af-download-button" data-download-qr="affiliate-qr-code">
                <x-lucide-download aria-hidden="true" />
                <span>Download QR Code</span>
            </button>
        </section>
    </div>

    <div id="affiliate-password-modal" class="af-modal" data-modal
        data-open-on-error="{{ $errors->any() ? 'true' : 'false' }}" hidden>
        <button type="button" class="af-modal-backdrop" data-modal-close aria-label="Close dialog"></button>
        <div class="af-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="affiliate-password-title">
            <button type="button" class="af-modal-close" data-modal-close aria-label="Close dialog">
                <x-lucide-circle-x aria-hidden="true" />
            </button>
            <h2 id="affiliate-password-title">Change Password</h2>

            <form method="POST"
                action="{{ route(config('affiliate.route_name_prefix', 'affiliate-management.') . 'profile.password') }}"
                class="af-password-form" data-password-form>
                @csrf
                @method('PUT')

                <label>
                    <span>Current Password <b>*</b></span>
                    <span class="af-password-input">
                        <input type="password" name="current_password" autocomplete="current-password" required>
                        <button type="button" data-password-toggle aria-label="Show password">
                            <x-lucide-eye class="af-eye-open" aria-hidden="true" />
                            <x-lucide-eye-off class="af-eye-closed" aria-hidden="true" />
                        </button>
                    </span>
                </label>
                <label>
                    <span>New Password <b>*</b></span>
                    <span class="af-password-input">
                        <input type="password" name="password" minlength="6" autocomplete="new-password" required>
                        <button type="button" data-password-toggle aria-label="Show password">
                            <x-lucide-eye class="af-eye-open" aria-hidden="true" />
                            <x-lucide-eye-off class="af-eye-closed" aria-hidden="true" />
                        </button>
                    </span>
                </label>
                <label>
                    <span>Confirm New Password <b>*</b></span>
                    <span class="af-password-input">
                        <input type="password" name="password_confirmation" minlength="6" autocomplete="new-password"
                            required>
                        <button type="button" data-password-toggle aria-label="Show password">
                            <x-lucide-eye class="af-eye-open" aria-hidden="true" />
                            <x-lucide-eye-off class="af-eye-closed" aria-hidden="true" />
                        </button>
                    </span>
                </label>

                <p class="af-form-error" data-form-error hidden></p>

                <div class="af-modal-actions">
                    <button type="button" class="af-button is-muted" data-modal-close>Cancel</button>
                    <button type="submit" class="af-button">Submit</button>
                </div>
            </form>
        </div>
    </div>
@endsection
