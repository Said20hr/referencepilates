<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Video;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ActivityFeedWidget extends Widget
{
    protected static ?string $heading = 'Activité récente';
    protected static ?int    $sort    = 5;
    protected string  $view    = 'filament.widgets.activity-feed';
    protected int | string | array $columnSpan = 1;

    public function getViewData(): array
    {
        // Latest signups
        $recentSignups = User::latest()
            ->take(5)
            ->get()
            ->map(fn ($u) => [
                'type' => 'signup',
                'text' => 'Nouvelle inscription — ' . ($u->firstName ?? $u->name),
                'time' => Carbon::parse($u->created_at)->diffForHumans(),
                'ts'   => $u->created_at,
            ]);

        // Latest video views from the pivot table directly
        $recentViews = DB::table('user_video')
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(function ($row) {
                $user  = User::find($row->user_id);
                $video = Video::find($row->video_id);

                return [
                    'type' => 'view',
                    'text' => ($user?->firstName ?? $user?->name ?? 'Anonyme')
                        . ' a regardé '
                        . ($video?->title ?? '—'),
                    'time' => Carbon::parse($row->created_at)->diffForHumans(),
                    'ts'   => $row->created_at,
                ];
            });

        $feed = $recentSignups
            ->concat($recentViews)
            ->sortByDesc('ts')
            ->take(8)
            ->values();

        return ['feed' => $feed];
    }
}
