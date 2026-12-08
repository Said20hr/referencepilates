<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * "VIP days" and "Accès offert" did the same thing. Members whose VIP days are still running
 * get the same free access as an access grant, and their VIP days are set to 0 (the original
 * number is kept in the grant's reason). Expired VIP days are left as they are.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = Carbon::now();

        DB::table('users')->where('vip', '>', 0)->orderBy('id')->get(['id', 'vip', 'created_at'])
            ->each(function ($user) use ($now) {
                $start = Carbon::parse($user->created_at);
                $end = $start->copy()->addDays((int) $user->vip);
                if ($end->lte($now)) {
                    return;
                }

                DB::table('access_grants')->insert([
                    'user_id' => $user->id,
                    'starts_at' => $start,
                    'ends_at' => $end,
                    'reason' => 'Ancien accès VIP ('.(int) $user->vip.' jours)',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                DB::table('users')->where('id', $user->id)->update(['vip' => 0]);
            });
    }

    public function down(): void
    {
        // Nothing to undo automatically: the grants show the original VIP days in their reason.
    }
};
