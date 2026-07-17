@extends('affiliate::layouts.app')

@section('title', 'Order Management')

@section('content')
    @php
        $currency = strtoupper((string) config('affiliate.currency', 'USD'));
        $statusColumn = $columns['status'];
        $codeColumn = $columns['code'];
        $emailColumn = $columns['email'];
        $amountColumn = $columns['amount'];
        $dateColumn = $columns['created_at'];
        $commissionRate = rtrim(rtrim(number_format((float) $affiliate->commission_rate, 2), '0'), '.');
        $perPage = (int) ($filters['per_page'] ?? config('affiliate.orders_per_page', 10));
        $firstPageLink = max(1, $orders->currentPage() - 2);
        $lastPageLink = min($orders->lastPage(), $orders->currentPage() + 2);
    @endphp

    <div class="af-page-heading">
        <h1>Order Management</h1>
    </div>

    <section class="af-card af-orders-card">
        <div class="af-orders-toolbar">
            <h2>Order List</h2>

            <form id="affiliate-order-filter" method="GET"
                action="{{ route(config('affiliate.route_name_prefix', 'affiliate-management.') . 'orders.index') }}"
                class="af-order-filter" data-order-filter>
                <label class="af-search-input">
                    <span class="af-sr-only">Search orders</span>
                    <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                        placeholder="Search by ID, Email" autocomplete="off" data-order-search>
                    <x-lucide-search aria-hidden="true" />
                </label>

                <label>
                    <span class="af-sr-only">Filter by status</span>
                    <select name="status" data-auto-submit>
                        <option value="">Filter by..</option>
                        @foreach ($statuses as $value => $label)
                            <option value="{{ $value }}" @selected((string) ($filters['status'] ?? '') === (string) $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </form>
        </div>

        <div class="af-table-wrap">
            <table class="af-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Order Code</th>
                        <th>Order Date</th>
                        <th>Amount</th>
                        <th>
                            <span class="af-column-help">
                                Commission Rate
                                <span class="af-tooltip">
                                    <x-lucide-info aria-hidden="true" />
                                    <span>Commission percentage applied to this affiliate.</span>
                                </span>
                            </span>
                        </th>
                        <th>Customer</th>
                        <th>Order Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $index => $order)
                        @php
                            $status = $order->getAttribute($statusColumn);
                            $statusLabel = (string) ($statuses[$status] ?? $status ?: 'N/A');
                            $statusKey = strtolower($statusLabel);
                            $statusTone = match (true) {
                                str_contains($statusKey, 'complete'), str_contains($statusKey, 'paid') => 'is-success',
                                str_contains($statusKey, 'progress') => 'is-progress',
                                str_contains($statusKey, 'pending') => 'is-warning',
                                str_contains($statusKey, 'cancel'), str_contains($statusKey, 'refund') => 'is-danger',
                                default => 'is-neutral',
                            };
                            $date = $order->getAttribute($dateColumn);
                            $dateLabel = $date ? \Illuminate\Support\Carbon::parse($date)->format('d/m/Y H:i') : 'N/A';
                            $amount = number_format((float) $order->getAttribute($amountColumn), 2);
                            $amountLabel = $currency === 'USD' ? '$' . $amount : $currency . ' ' . $amount;
                        @endphp
                        <tr>
                            <td>{{ ($orders->firstItem() ?? 1) + $index }}</td>
                            <td>{{ $order->getAttribute($codeColumn) ?: '#' . $order->getKey() }}</td>
                            <td>{{ $dateLabel }}</td>
                            <td>{{ $amountLabel }}</td>
                            <td>{{ $commissionRate }}%</td>
                            <td>{{ $order->getAttribute($emailColumn) ?: 'N/A' }}</td>
                            <td><span class="af-order-status {{ $statusTone }}">{{ $statusLabel }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="af-empty">No attributed orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="af-table-footer">
            <label class="af-page-size">
                <select name="per_page" form="affiliate-order-filter" data-auto-submit>
                    @foreach ([10, 25, 50, 100] as $size)
                        <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }}</option>
                    @endforeach
                </select>
                <span>entries per page</span>
            </label>

            <span class="af-table-info">
                Showing {{ number_format($orders->firstItem() ?? 0) }} to {{ number_format($orders->lastItem() ?? 0) }}
                of {{ number_format($orders->total()) }} entries
            </span>

            <nav class="af-pagination" aria-label="Order pagination">
                @if ($orders->onFirstPage())
                    <span class="af-page-arrow is-disabled" aria-hidden="true">
                        <x-lucide-chevron-left />
                    </span>
                @else
                    <a class="af-page-arrow" href="{{ $orders->previousPageUrl() }}" aria-label="Previous page">
                        <x-lucide-chevron-left />
                    </a>
                @endif

                @foreach ($orders->getUrlRange($firstPageLink, $lastPageLink) as $page => $url)
                    <a href="{{ $url }}" class="af-page-number {{ $page === $orders->currentPage() ? 'is-active' : '' }}"
                        @if ($page === $orders->currentPage()) aria-current="page" @endif>{{ $page }}</a>
                @endforeach

                @if ($orders->hasMorePages())
                    <a class="af-page-arrow" href="{{ $orders->nextPageUrl() }}" aria-label="Next page">
                        <x-lucide-chevron-right />
                    </a>
                @else
                    <span class="af-page-arrow is-disabled" aria-hidden="true">
                        <x-lucide-chevron-right />
                    </span>
                @endif
            </nav>
        </div>
    </section>
@endsection
