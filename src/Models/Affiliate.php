<?php

namespace OneDigi\Affiliate\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Affiliate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'rank_id',
        'ref_code',
        'company_name',
        'company_website',
        'bonus_rate',
        'is_active',
        'balance',
        'total_earned',
        'total_paid',
        'payment_method',
        'payment_details',
    ];

    protected $casts = [
        'bonus_rate' => 'float',
        'is_active' => 'boolean',
        'balance' => 'float',
        'total_earned' => 'float',
        'total_paid' => 'float',
        'payment_details' => 'array',
    ];

    public function getTable(): string
    {
        return config('affiliate.tables.affiliates', 'affiliates');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('affiliate.models.user'), 'user_id');
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(AffiliateRank::class, 'rank_id');
    }

    public function orderLinks(): HasMany
    {
        return $this->hasMany(AffiliateOrderLink::class, 'affiliate_id');
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(
            config('affiliate.models.order'),
            config('affiliate.tables.affiliate_order_links', 'affiliate_order_links'),
            'affiliate_id',
            'order_id'
        )->withTimestamps();
    }

    public function getCommissionRateAttribute(): float
    {
        return (float) ($this->rank?->commission_rate ?? 0) + (float) $this->bonus_rate;
    }
}
