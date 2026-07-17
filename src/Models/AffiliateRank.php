<?php

namespace OneDigi\Affiliate\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AffiliateRank extends Model
{
    protected $fillable = [
        'name',
        'commission_rate',
        'min_earned',
        'color',
        'is_active',
    ];

    protected $casts = [
        'commission_rate' => 'float',
        'min_earned' => 'float',
        'is_active' => 'boolean',
    ];

    public function getTable(): string
    {
        return config('affiliate.tables.affiliate_ranks', 'affiliate_ranks');
    }

    public function affiliates(): HasMany
    {
        return $this->hasMany(Affiliate::class, 'rank_id');
    }
}
