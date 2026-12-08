<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Member questions to Saïda and Cyrille live in `appointments`. The page
 * expected an answer column that never existed, so every message stayed
 * "waiting" forever and admins had nowhere to reply. Additive, plus the
 * question column widened from 255 characters to text (no data lost).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->text('question')->nullable()->change();

            if (! Schema::hasColumn('appointments', 'answer')) {
                $table->text('answer')->nullable();
            }
            if (! Schema::hasColumn('appointments', 'answered_at')) {
                $table->timestamp('answered_at')->nullable();
            }
            if (! Schema::hasColumn('appointments', 'answered_by')) {
                $table->unsignedBigInteger('answered_by')->nullable();
            }
            if (! Schema::hasColumn('appointments', 'source')) {
                $table->string('source', 20)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['answer', 'answered_at', 'answered_by', 'source']);
        });
    }
};
