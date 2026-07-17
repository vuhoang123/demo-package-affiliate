<?php

namespace OneDigi\Affiliate\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AffiliateOrderLink extends Model
{
    protected $fillable = ['affiliate_id', 'order_id'];

    public function getTable(): string
    {
        return config('affiliate.tables.affiliate_order_links', 'affiliate_order_links');
    }

    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class, 'affiliate_id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(config('affiliate.models.order'), 'order_id');
    }
}
