<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\UserVideo;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ProgressController extends Controller
{
    public function index()
    {
        $user   = Auth::user();
        $userId = $user->id;

        // ── Core stats ────────────────────────────────────────────
        $totalSeen      = UserVideo::where('user_id', $userId)->where('seen', true)->count();
        $totalCompleted = UserVideo::where('user_id', $userId)->where('completed', true)->count();

        // ── Member since ──────────────────────────────────────────
        $memberSince = Carbon::parse($user->created_at);
        $memberDays  = (int) $memberSince->diffInDays(now());
        $memberWeeks = max(1, (int) $memberSince->diffInWeeks(now()));

        // ── Avg videos per week ───────────────────────────────────
        $avgPerWeek = round($totalSeen / $memberWeeks, 1);

        // ── Current streak (consecutive days with activity) ───────
        $streak        = 0;
        $check         = Carbon::today();
        $activityDates = UserVideo::where('user_id', $userId)
            ->where('seen', true)
            ->whereNotNull('date')
            ->selectRaw('DATE(date) as day')
            ->distinct()
            ->orderByDesc('day')
            ->pluck('day')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        // A streak is still alive if the member practised yesterday but not yet today.
        if (! in_array($check->toDateString(), $activityDates)) {
            $check->subDay();
        }
        while (in_array($check->toDateString(), $activityDates)) {
            $streak++;
            $check->subDay();
        }

        // ── Longest streak ────────────────────────────────────────
        $longestStreak = count($activityDates) ? 1 : 0;
        $current       = 0;
        $sortedDates   = collect($activityDates)->sort()->values();
        for ($i = 0; $i < $sortedDates->count(); $i++) {
            if ($i === 0) { $current = 1; continue; }
            $prev = Carbon::parse($sortedDates[$i - 1]);
            $curr = Carbon::parse($sortedDates[$i]);
            $current = (int) round(abs($prev->diffInDays($curr))) === 1 ? $current + 1 : 1;
            $longestStreak = max($longestStreak, $current);
        }
        $longestStreak = max($longestStreak, $streak);

        // ── Last 12 weeks activity (for chart) ────────────────────
        $weeklyActivity = collect(range(11, 0))->map(function ($weeksAgo) use ($userId) {
            $start = Carbon::now()->startOfWeek()->subWeeks($weeksAgo);
            $end   = $start->copy()->endOfWeek();
            return [
                'label' => $start->format('d/m'),
                'count' => UserVideo::where('user_id', $userId)
                    ->where('seen', true)
                    ->whereBetween('date', [$start, $end])
                    ->count(),
            ];
        });

        // ── Last 7 days heatmap ───────────────────────────────────
        $days   = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
        $last7Days = collect(range(6, 0))->map(function ($daysAgo) use ($userId, $activityDates, $days) {
            $date = Carbon::today()->subDays($daysAgo)->toDateString();
            return [
                'date'   => $days[Carbon::today()->subDays($daysAgo)->dayOfWeek],
                'active' => in_array($date, $activityDates),
            ];
        });

        // ── Recent videos (last 5) ────────────────────────────────
        $recentVideos = UserVideo::where('user_id', $userId)
            ->where('seen', true)
            ->orderByDesc('date')
            ->take(5)
            ->get();

        // ── This week vs last week ────────────────────────────────
        $thisWeek = UserVideo::where('user_id', $userId)
            ->where('seen', true)
            ->whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->count();
        $lastWeek = UserVideo::where('user_id', $userId)
            ->where('seen', true)
            ->whereBetween('date', [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()])
            ->count();

        // ── Milestones ────────────────────────────────────────────
        $milestones = [
            ['label' => '1er cours',       'target' => 1,   'icon' => 'play-circle-outline'],
            ['label' => '5 cours',         'target' => 5,   'icon' => 'flame-outline'],
            ['label' => '10 cours',        'target' => 10,  'icon' => 'star-outline'],
            ['label' => '25 cours',        'target' => 25,  'icon' => 'trophy-outline'],
            ['label' => '50 cours',        'target' => 50,  'icon' => 'medal-outline'],
            ['label' => '100 cours',       'target' => 100, 'icon' => 'diamond-outline'],
        ];

        return view('client.progress', compact(
            'user', 'totalSeen', 'totalCompleted', 'memberDays',
            'avgPerWeek', 'streak', 'longestStreak', 'weeklyActivity',
            'last7Days', 'recentVideos', 'thisWeek', 'lastWeek', 'milestones'
        ));
    }
}
