<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Removes tables that no code uses any more:
 * leftovers from the old Voyager admin panel, the old Braintree payment
 * table (payments run on Stripe), and the unused coaches and sliders tables.
 *
 * The `settings` table dropped here is the old Voyager one; site settings
 * edited in the admin live in `site_settings`.
 */
return new class extends Migration
{
    private array $tables = [
        // Voyager admin leftovers
        'permission_role',
        'user_roles',
        'permissions',
        'menu_items',
        'menus',
        'data_rows',
        'data_types',
        'translations',
        'pages',
        // Inactive features
        'braintree_subscriptions',
        'coaches',
        'sliders',
    ];

    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach ($this->tables as $table) {
            Schema::dropIfExists($table);
        }

        // Only drop `settings` if it is the old Voyager table (it has a `key` column).
        if (Schema::hasTable('settings') && Schema::hasColumn('settings', 'key')) {
            Schema::drop('settings');
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Not reversible: restore from a backup if these tables are ever needed again.
    }
};
