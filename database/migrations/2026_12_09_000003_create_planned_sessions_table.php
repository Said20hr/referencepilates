<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sessions a member plans in "Mon programme", with their email reminders.
 * Old plans lived in user_video (seen = 0 rows created by the calendar); they
 * are copied here. The user_video rows themselves are left untouched.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planned_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('video_id');
            $table->date('scheduled_on');
            $table->time('scheduled_at')->nullable();
            $table->unsignedSmallInteger('reminder_minutes')->nullable();
            $table->timestamp('morning_sent_at')->nullable();
            $table->timestamp('reminder_sent_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['scheduled_on', 'completed_at']);
            $table->index(['user_id', 'scheduled_on']);
        });

        $legacy = DB::table('user_video')
            ->where('seen', 0)
            ->where('completed', 0)
            ->whereNotNull('date')
            ->where(fn ($q) => Schema::hasColumn('user_video', 'progress') ? $q->where('progress', 0) : $q)
            ->where('created_at', '<', '2026-12-07 00:00:00')
            ->get(['user_id', 'video_id', 'date', 'created_at']);

        foreach ($legacy as $row) {
            $exists = DB::table('users')->where('id', $row->user_id)->exists();
            if ($exists) {
                DB::table('planned_sessions')->insert([
                    'user_id'         => $row->user_id,
                    'video_id'        => $row->video_id,
                    'scheduled_on'    => $row->date,
                    // Past plans never trigger emails.
                    'morning_sent_at' => $row->created_at,
                    'reminder_sent_at' => $row->created_at,
                    'created_at'      => $row->created_at,
                    'updated_at'      => $row->created_at,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('planned_sessions');
    }
};
