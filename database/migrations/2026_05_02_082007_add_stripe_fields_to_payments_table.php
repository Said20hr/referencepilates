<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Older databases created `payments` with type/method/days/date only;
     * fresh installs already get these columns from the create migration.
     */
    public function up(): void
    {
        $columns = [
            'transaction_id' => fn (Blueprint $t) => $t->string('transaction_id')->nullable()->unique(),
            'url_stripe'     => fn (Blueprint $t) => $t->string('url_stripe')->nullable(),
            'brand'          => fn (Blueprint $t) => $t->string('brand')->default('—'),
            'last4'          => fn (Blueprint $t) => $t->integer('last4')->default(0),
            'exp_month'      => fn (Blueprint $t) => $t->integer('exp_month')->default(0),
            'exp_year'       => fn (Blueprint $t) => $t->integer('exp_year')->default(0),
            'amount'         => fn (Blueprint $t) => $t->decimal('amount', 10, 2)->default(0),
            'status'         => fn (Blueprint $t) => $t->boolean('status')->default(false),
            'payment_method' => fn (Blueprint $t) => $t->string('payment_method')->nullable(),
        ];

        foreach ($columns as $name => $define) {
            if (! Schema::hasColumn('payments', $name)) {
                Schema::table('payments', fn (Blueprint $table) => $define($table));
            }
        }
    }

    public function down(): void
    {
        //
    }
};
