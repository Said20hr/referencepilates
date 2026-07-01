<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Video;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $thisMonth    = Carbon::now()->startOfMonth();
        $lastMonth    = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // ── Users ────────────────────────────────────────────────
        $totalUsers   = User::count();
        $vipUsers     = User::where('vip', true)->count();
        $newThisMonth = User::where('created_at', '>=', $thisMonth)->count();
        $newLastMonth = User::whereBetween('created_at', [$lastMonth, $lastMonthEnd])->count();
        $signupDelta  = $newThisMonth - $newLastMonth;

        // ── Videos ───────────────────────────────────────────────
        $totalVideos = Video::count();

        // ── Views via user_video pivot ────────────────────────────
        $totalViews      = DB::table('user_video')->count();
        $viewsThisMonth  = DB::table('user_video')
            ->where('created_at', '>=', $thisMonth)
            ->count();
        $viewsLastMonth  = DB::table('user_video')
            ->whereBetween('created_at', [$lastMonth, $lastMonthEnd])
            ->count();
        $viewsDelta      = $viewsLastMonth > 0
            ? round((($viewsThisMonth - $viewsLastMonth) / $viewsLastMonth) * 100)
            : 0;

        // ── Verified users (proxy for active/engaged) ────────────
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();

        return [
            Stat::make('Total membres', number_format($totalUsers))
                ->description('+' . $newThisMonth . ' ce mois')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('Membres vérifiés', number_format($verifiedUsers))
                ->description(round(($verifiedUsers / max($totalUsers, 1)) * 100) . '% du total')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make('Nouvelles inscriptions', $newThisMonth)
                ->description(($signupDelta >= 0 ? '+' : '') . $signupDelta . ' vs mois dernier')
                ->descriptionIcon($signupDelta >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($signupDelta >= 0 ? 'success' : 'danger'),

            Stat::make('Vidéos publiées', $totalVideos)
                ->description('Dans la bibliothèque')
                ->descriptionIcon('heroicon-m-video-camera')
                ->color('primary'),

            Stat::make('Séances regardées', number_format($totalViews))
                ->description(($viewsDelta >= 0 ? '+' : '') . $viewsDelta . '% vs mois dernier')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('primary'),

            Stat::make('Membres VIP', number_format($vipUsers))
                ->description(round(($vipUsers / max($totalUsers, 1)) * 100) . '% des membres')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),
        ];
    }
}
