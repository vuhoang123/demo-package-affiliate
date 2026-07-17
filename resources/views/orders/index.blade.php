@extends('affiliate::layouts.app')

@section('title', 'Order List')

@section('content')
    @php
        $currency = config('affiliate.currency', 'USD');
        $statusColumn = $columns['status'];
        $codeColumn = $columns['code'];
        $emailColumn = $columns['email'];
        $amountColumn = $columns['amount'];
        $dateColumn = $columns['created_at'];
    @endphp

    <div class="af-page-heading">
        <div>
            <p class="af-eyebrow">Attributed sales</p>
            <h1>Order List</h1>
        </div>
        <span class="af-count">{{ number_format($orders->total()) }} orders</span>
    </div>

    <section class="af-panel">
        <form method="GET" action="{{ route(config('affiliate.route_name_prefix', 'affiliate-management.') . 'orders.index') }}"
            class="af-filter-bar">
            <label class="af-search-field">
                <span class="af-sr-only">Search orders</span>
                <input type="search" name="search" value="{{ $filters['search'] ?? '' }}"
                    placeholder="Search by ID, code or email">
            </label>

            <label>
                <span class="af-sr-only">Order status</span>
                <select name="status">
                    <option value="">All statuses</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected((string) ($filters['status'] ?? '') === (string) $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </label>

            <button type="submit" class="af-button">Apply</button>
            @if (!empty($filters['search']) || ($filters['status'] ?? '') !== '')
                <a href="{{ route(config('affiliate.route_name_prefix', 'affiliate-management.') . 'orders.index') }}"
                    class="af-button is-secondary">Reset</a>
            @endif
        </form>

        <div class="af-table-wrap">
            <table class="af-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th class="is-number">Amount</th>
                        <th>Commission</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        @php
                            $status = $order->getAttribute($statusColumn);
                            $statusClass = preg_replace('/[^a-zA-Z0-9_-]/', '-', (string) $status);
                            $date = $order->getAttribute($dateColumn);
                            $dateLabel = $date ? \Illuminate\Support\Carbon::parse($date)->format('M d, Y H:i') : 'N/A';
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $order->getAttribute($codeColumn) ?: '#' . $order->getKey() }}</strong>
                                <small>#{{ $order->getKey() }}</small>
                            </td>
                            <td>{{ $order->getAttribute($emailColumn) ?: 'N/A' }}</td>
                            <td>{{ $dateLabel }}</td>
                            <td class="is-number">{{ $currency }} {{ number_format((float) $order->getAttribute($amountColumn), 2) }}</td>
                            <td>{{ rtrim(rtrim(number_format($affiliate->commission_rate, 2), '0'), '.') }}%</td>
                            <td><span class="af-order-status status-{{ $statusClass }}">{{ $statuses[$status] ?? $status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="af-empty">No attributed orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($orders->hasPages())
            <nav class="af-pagination" aria-label="Order pagination">
                @if ($orders->onFirstPage())
                    <span class="is-disabled">Previous</span>
                @else
                    <a href="{{ $orders->previousPageUrl() }}">Previous</a>
                @endif

                <span>Page {{ $orders->currentPage() }} of {{ $orders->lastPage() }}</span>

                @if ($orders->hasMorePages())
                    <a href="{{ $orders->nextPageUrl() }}">Next</a>
                @else
                    <span class="is-disabled">Next</span>
                @endif
            </nav>
        @endif
    </section>
@endsection
