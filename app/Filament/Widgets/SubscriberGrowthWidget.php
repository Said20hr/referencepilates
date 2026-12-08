<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Laravel\Cashier\Subscription;

/** Sign-ups per month (bars) and members with a running subscription at the end of each month (line). */
class SubscriberGrowthWidget extends ChartWidget
{
    protected ?string $heading = 'Inscriptions et abonnés, sur 12 mois';

    protected ?string $description = 'Barres : nouvelles inscriptions du mois · Ligne : abonnements en cours (payants et essais) en fin de mois';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 2;

    protected function getData(): array
    {
        $labels = $signups = $subscribers = [];

        for ($i = 11; $i >= 0; $i--) {
            $start = Carbon::now()->subMonthsNoOverflow($i)->startOfMonth();
            $end = $start->copy()->endOfMonth()->min(Carbon::now());
            $labels[] = ucfirst($start->translatedFormat('M Y'));
            $signups[] = User::where('role_id', 2)->whereBetween('created_at', [$start, $end])->count();
            $subscribers[] = Subscription::where('stripe_status', '!=', 'manual')
                ->whereNotIn('stripe_status', ['incomplete', 'incomplete_expired'])
                ->where('created_at', '<=', $end)
                ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>', $end))
                ->count();
        }

        return [
            'datasets' => [
                [
                    'type' => 'line',
                    'label' => 'Abonnements en cours',
                    'data' => $subscribers,
                    'borderColor' => '#c8a96a',
                    'backgroundColor' => 'rgba(200,169,106,.15)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => 3,
                    'yAxisID' => 'y1',
                ],
                [
                    'type' => 'bar',
                    'label' => 'Inscriptions',
                    'data' => $signups,
                    'backgroundColor' => '#3f7d74',
                    'borderRadius' => 6,
                    'yAxisID' => 'y',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => ['position' => 'left', 'beginAtZero' => true, 'title' => ['display' => true, 'text' => 'Inscriptions']],
                'y1' => ['position' => 'right', 'beginAtZero' => true, 'grid' => ['drawOnChartArea' => false], 'title' => ['display' => true, 'text' => 'Abonnements']],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
