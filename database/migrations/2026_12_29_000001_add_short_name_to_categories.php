<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Optional short name for menus. The full name, slug and id of a category never change. */
return new class extends Migration
{
    private const LABELS = [
        'Pilates Tapis (sans matériel)' => 'Pilates au sol',
        'Cours Pilates Reformer ; Cadillac; Spine correctors (barrels) , Stability Chair' => 'Pilates sur machines',
        'Pilates avec petit matériel' => 'Petit matériel',
    ];

    public function up(): void
    {
        if (! Schema::hasColumn('categories', 'short_name')) {
            Schema::table('categories', fn (Blueprint $table) => $table->string('short_name', 40)->nullable());
        }

        foreach (self::LABELS as $name => $label) {
            DB::table('categories')->where('name', $name)->whereNull('short_name')->update(['short_name' => $label]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', fn (Blueprint $table) => $table->dropColumn('short_name'));
    }
};
