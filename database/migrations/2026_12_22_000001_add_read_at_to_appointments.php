<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Lets admins see which member messages they have opened. Additive only. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('appointments', 'read_at')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->timestamp('read_at')->nullable();
            });
        }

        // Messages already answered were obviously read.
        DB::table('appointments')->whereNotNull('answer')->whereNull('read_at')
            ->update(['read_at' => DB::raw('COALESCE(answered_at, updated_at)')]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('appointments', 'read_at')) {
            Schema::table('appointments', fn (Blueprint $table) => $table->dropColumn('read_at'));
        }
    }
};
