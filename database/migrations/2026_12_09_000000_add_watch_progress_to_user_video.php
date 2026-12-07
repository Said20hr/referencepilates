<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Additive only: lets the member area show where each member stopped in a
 * video. Existing rows keep their values (seen = 1 stays "Vu").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_video', function (Blueprint $table) {
            if (! Schema::hasColumn('user_video', 'progress')) {
                $table->unsignedTinyInteger('progress')->default(0)->after('completed');
            }
            if (! Schema::hasColumn('user_video', 'position')) {
                $table->unsignedInteger('position')->default(0)->after('progress');
            }
            if (! Schema::hasColumn('user_video', 'last_watched_at')) {
                $table->timestamp('last_watched_at')->nullable()->after('position');
            }
        });

        Schema::table('user_video', function (Blueprint $table) {
            $table->index(['user_id', 'video_id'], 'user_video_user_video_idx');
        });
    }

    public function down(): void
    {
        Schema::table('user_video', function (Blueprint $table) {
            $table->dropIndex('user_video_user_video_idx');
            $table->dropColumn(['progress', 'position', 'last_watched_at']);
        });
    }
};
