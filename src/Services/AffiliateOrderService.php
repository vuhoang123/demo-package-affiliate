<?php

namespace OneDigi\Affiliate\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use InvalidArgumentException;
use OneDigi\Affiliate\Models\Affiliate;
use OneDigi\Affiliate\Models\AffiliateOrderLink;

class AffiliateOrderService
{
    public function paginate(Affiliate $affiliate, array $filters = []): LengthAwarePaginator
    {
        $orderClass = config('affiliate.models.order');
        $order = new $orderClass();

        if (!$order instanceof Model) {
            throw new InvalidArgumentException('affiliate.models.order must extend Eloquent Model.');
        }

        $columns = config('affiliate.order_columns', []);
        $query = $orderClass::query()->whereIn(
            $order->getQualifiedKeyName(),
            AffiliateOrderLink::query()
                ->select('order_id')
                ->where('affiliate_id', $affiliate->getKey())
        );

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function ($subQuery) use ($order, $columns, $search): void {
                if (ctype_digit($search)) {
                    $subQuery->where($order->getQualifiedKeyName(), (int) $search);
                }

                foreach (array_filter([$columns['code'] ?? null, $columns['email'] ?? null]) as $column) {
                    $subQuery->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        $status = $filters['status'] ?? null;
        $statuses = config('affiliate.order_statuses', []);
        if ($status !== null && $status !== '' && array_key_exists($status, $statuses)) {
            $query->where($columns['status'], $status);
        }

        $perPage = max(5, min(100, (int) ($filters['per_page'] ?? config('affiliate.orders_per_page', 10))));

        return $query
            ->orderByDesc($columns['created_at'] ?? $order->getCreatedAtColumn())
            ->paginate($perPage)
            ->withQueryString();
    }
}
