<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');                         // shown to the member at checkout
            $table->string('type', 20);                     // fixed_price | percent
            $table->decimal('value', 8, 2);                 // € per month for fixed_price, % for percent
            $table->decimal('regular_price', 8, 2);         // plan price when the code was made
            $table->string('duration', 20);                 // repeating | forever
            $table->unsignedSmallInteger('duration_months')->nullable();
            $table->unsignedInteger('max_redemptions')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('active')->default(true);
            $table->unsignedInteger('times_redeemed')->default(0);
            $table->string('stripe_coupon_id')->nullable();
            $table->string('stripe_promotion_code_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
    }
};
