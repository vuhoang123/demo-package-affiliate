<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $affiliatesTable = config('affiliate.tables.affiliates', 'affiliates');

        Schema::create(config('affiliate.tables.affiliate_order_links', 'affiliate_order_links'), function (Blueprint $table) use ($affiliatesTable): void {
            $table->id();
            $table->foreignId('affiliate_id')->constrained($affiliatesTable)->cascadeOnDelete();
            $table->unsignedBigInteger('order_id')->unique();
            $table->timestamps();

            $table->index(['affiliate_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('affiliate.tables.affiliate_order_links', 'affiliate_order_links'));
    }
};
