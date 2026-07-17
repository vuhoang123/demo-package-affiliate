<?php

namespace OneDigi\Affiliate\Database\Seeders;

use Illuminate\Database\Seeder;
use OneDigi\Affiliate\Models\AffiliateRank;

class AffiliateRankSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('affiliate.default_ranks', []) as $rank) {
            AffiliateRank::query()->updateOrCreate(
                ['name' => $rank['name']],
                $rank
            );
        }
    }
}
