<?php

namespace OneDigi\Affiliate\Tests\Fixtures;

use Illuminate\Foundation\Auth\User as Authenticatable;
use OneDigi\Affiliate\Concerns\HasAffiliate;

class User extends Authenticatable
{
    use HasAffiliate;

    protected $guarded = [];
}
