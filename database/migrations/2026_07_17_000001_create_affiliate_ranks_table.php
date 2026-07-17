<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('affiliate.tables.affiliate_ranks', 'affiliate_ranks'), function (Blueprint $table): void {
            $table->id();
            $table->string('name', 50);
            $table->decimal('commission_rate', 5, 2)->comment('Percentage value, for example 5 means 5%');
            $table->decimal('min_earned', 12, 2)->default(0);
            $table->string('color', 7)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('affiliate.tables.affiliate_ranks', 'affiliate_ranks'));
    }
};
