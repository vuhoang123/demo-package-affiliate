<?php

namespace OneDigi\Affiliate\Concerns;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use OneDigi\Affiliate\Models\Affiliate;
use OneDigi\Affiliate\Models\AffiliateOrderLink;

trait HasAffiliateAttribution
{
    public function affiliateLink(): HasOne
    {
        return $this->hasOne(AffiliateOrderLink::class, 'order_id');
    }

    public function affiliate(): HasOneThrough
    {
        return $this->hasOneThrough(
            Affiliate::class,
            AffiliateOrderLink::class,
            'order_id',
            'id',
            $this->getKeyName(),
            'affiliate_id'
        );
    }
}
