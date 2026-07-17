<?php

namespace OneDigi\Affiliate\Concerns;

use Illuminate\Database\Eloquent\Relations\HasOne;
use OneDigi\Affiliate\Models\Affiliate;

trait HasAffiliate
{
    public function affiliate(): HasOne
    {
        return $this->hasOne(Affiliate::class, 'user_id');
    }
}
