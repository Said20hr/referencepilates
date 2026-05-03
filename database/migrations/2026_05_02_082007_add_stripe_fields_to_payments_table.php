<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('transaction_id')->nullable()->unique()->after('plan_id');
            $table->string('url_stripe')->nullable()->after('transaction_id');
            $table->string('brand')->default('—')->after('url_stripe');
            $table->integer('last4')->default(0)->after('brand');
            $table->integer('exp_month')->default(0)->after('last4');
            $table->integer('exp_year')->default(0)->after('exp_month');
            $table->decimal('amount', 10, 2)->default(0)->after('exp_year');
            $table->boolean('status')->default(false)->after('amount');
            $table->string('payment_method')->nullable()->after('status');
            $table->string('type')->default('subscription')->change();
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'url_stripe',
                'brand',
                'last4',
                'exp_month',
                'exp_year',
                'amount',
                'status',
                'payment_method',
                'transaction_id',
                'type',
            ]);
        });
    }
};
