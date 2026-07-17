<?php

namespace OneDigi\Affiliate\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use OneDigi\Affiliate\Models\Affiliate;
use OneDigi\Affiliate\Models\AffiliateOrderLink;
use OneDigi\Affiliate\Models\AffiliateRank;

class AffiliateManager
{
    private const MUTABLE_ATTRIBUTES = [
        'rank_id',
        'company_name',
        'company_website',
        'bonus_rate',
        'is_active',
        'payment_method',
        'payment_details',
    ];

    public function createForUser(Model $user, array $attributes = []): Affiliate
    {
        if (!$user->exists) {
            throw new InvalidArgumentException('The user must be persisted before creating an affiliate.');
        }

        return DB::transaction(function () use ($user, $attributes): Affiliate {
            $affiliate = Affiliate::query()->where('user_id', $user->getKey())->lockForUpdate()->first();

            if ($affiliate) {
                $affiliate->fill(Arr::only($attributes, self::MUTABLE_ATTRIBUTES));
                $affiliate->save();

                return $affiliate->load('rank');
            }

            $rankId = $attributes['rank_id'] ?? AffiliateRank::query()
                ->where('is_active', true)
                ->orderBy('min_earned')
                ->value('id');

            $affiliate = Affiliate::query()->create(array_merge(
                [
                    'user_id' => $user->getKey(),
                    'rank_id' => $rankId,
                    'ref_code' => $this->generateRefCode(),
                    'is_active' => true,
                ],
                Arr::only($attributes, self::MUTABLE_ATTRIBUTES)
            ));

            return $affiliate->load('rank');
        });
    }

    public function forUser(Model $user): ?Affiliate
    {
        return Affiliate::query()
            ->with('rank')
            ->where('user_id', $user->getKey())
            ->first();
    }

    public function findActiveByRefCode(string $refCode): ?Affiliate
    {
        return Affiliate::query()
            ->with('rank')
            ->where('ref_code', strtoupper(trim($refCode)))
            ->where('is_active', true)
            ->first();
    }

    public function linkOrder(Affiliate $affiliate, Model $order): AffiliateOrderLink
    {
        $orderClass = config('affiliate.models.order');
        if (!$order->exists || !$order instanceof $orderClass) {
            throw new InvalidArgumentException("Order must be a persisted instance of {$orderClass}.");
        }

        return AffiliateOrderLink::query()->updateOrCreate(
            ['order_id' => $order->getKey()],
            ['affiliate_id' => $affiliate->getKey()]
        );
    }

    public function unlinkOrder(Model $order): void
    {
        AffiliateOrderLink::query()->where('order_id', $order->getKey())->delete();
    }

    public function referralUrl(Affiliate $affiliate): string
    {
        $path = str_replace('{code}', $affiliate->ref_code, config('affiliate.referral_path', '/ref/{code}'));

        return rtrim((string) config('affiliate.client_url'), '/') . '/' . ltrim($path, '/');
    }

    private function generateRefCode(): string
    {
        $length = max(6, min(24, (int) config('affiliate.ref_code_length', 10)));

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $code = Str::upper(Str::random($length));
            if (!Affiliate::query()->where('ref_code', $code)->exists()) {
                return $code;
            }
        }

        throw new RuntimeException('Could not generate a unique affiliate reference code.');
    }
}
