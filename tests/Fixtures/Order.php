<?php

namespace OneDigi\Affiliate\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use OneDigi\Affiliate\Concerns\HasAffiliateAttribution;

class Order extends Model
{
    use HasAffiliateAttribution;

    protected $guarded = [];
}
