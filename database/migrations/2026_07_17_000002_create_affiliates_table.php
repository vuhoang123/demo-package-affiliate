<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $usersTable = config('affiliate.tables.users', 'users');
        $ranksTable = config('affiliate.tables.affiliate_ranks', 'affiliate_ranks');

        Schema::create(config('affiliate.tables.affiliates', 'affiliates'), function (Blueprint $table) use ($usersTable, $ranksTable): void {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->foreignId('rank_id')->nullable()->constrained($ranksTable)->nullOnDelete();
            $table->string('ref_code', 32)->unique();
            $table->string('company_name')->nullable();
            $table->string('company_website')->nullable();
            $table->decimal('bonus_rate', 5, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->decimal('balance', 14, 2)->default(0);
            $table->decimal('total_earned', 14, 2)->default(0);
            $table->decimal('total_paid', 14, 2)->default(0);
            $table->string('payment_method')->nullable();
            $table->json('payment_details')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on($usersTable)->cascadeOnDelete();
            $table->index(['is_active', 'rank_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('affiliate.tables.affiliates', 'affiliates'));
    }
};
