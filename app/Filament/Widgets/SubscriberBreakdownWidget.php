<?php

namespace App\Filament\Widgets;

use App\Models\AccessGrant;
use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Laravel\Cashier\Subscription;

/** Where the members stand today. */
class SubscriberBreakdownWidget extends ChartWidget
{
    protected ?string $heading = 'Les membres aujourd’hui';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $now = Carbon::now();
        $current = Subscription::where('stripe_status', '!=', 'manual')
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', $now));

        $trialing = (clone $current)->where('trial_ends_at', '>', $now)->distinct('user_id')->count('user_id');
        $paying = (clone $current)->whereIn('stripe_status', ['active', 'past_due'])
            ->where(fn ($q) => $q->whereNull('trial_ends_at')->orWhere('trial_ends_at', '<=', $now))
            ->distinct('user_id')->count('user_id');
        $offered = AccessGrant::active()->distinct('user_id')->count('user_id');
        $members = User::where('role_id', 2)->count();
        $without = max(0, $members - $paying - $trialing - $offered);

        return [
            'datasets' => [[
                'data' => [$paying, $trialing, $offered, $without],
                'backgroundColor' => ['#3f7d74', '#c8a96a', '#7fb8d8', '#b4b2a9'],
                'borderWidth' => 0,
            ]],
            'labels' => ['Abonnés payants', 'Essai gratuit', 'Accès offert', 'Inscrits sans abonnement'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
