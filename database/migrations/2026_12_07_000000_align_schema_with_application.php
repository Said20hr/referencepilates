<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Brings older databases in line with what the code expects.
 *
 * Every step checks first, so it is safe on databases where some of these
 * changes were already made by hand.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Cashier 15 renamed subscriptions.name to subscriptions.type.
        if (Schema::hasColumn('subscriptions', 'name') && ! Schema::hasColumn('subscriptions', 'type')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->renameColumn('name', 'type');
            });
        } elseif (! Schema::hasColumn('subscriptions', 'type')) {
            Schema::table('subscriptions', function (Blueprint $table) {
                $table->string('type')->default('default')->after('user_id');
            });
        }

        // Legacy payment columns are no longer filled in; they must not block
        // the webhook from recording Stripe payments.
        foreach (['type', 'method', 'days', 'date'] as $legacy) {
            if (Schema::hasColumn('payments', $legacy)) {
                Schema::table('payments', function (Blueprint $table) use ($legacy) {
                    $table->string($legacy)->nullable()->change();
                });
            }
        }

        // Admin replies to member messages.
        if (Schema::hasTable('contacts') && ! Schema::hasColumn('contacts', 'answer')) {
            Schema::table('contacts', function (Blueprint $table) {
                $table->text('answer')->nullable()->after('question');
            });
        }

        // Site settings (footer, home page, about page) edited in the admin.
        if (! Schema::hasTable('site_settings')) {
            Schema::create('site_settings', function (Blueprint $table) {
                $table->id();
                $table->string('group');
                $table->string('name');
                $table->boolean('locked')->default(false);
                $table->json('payload');
                $table->timestamps();
                $table->unique(['group', 'name']);
            });
        }
    }

    public function down(): void
    {
        // Intentionally left empty: these changes fix the schema and must not be undone.
    }
};
