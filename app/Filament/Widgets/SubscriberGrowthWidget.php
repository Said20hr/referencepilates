<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SubscriberGrowthWidget extends ChartWidget
{
    protected ?string $heading = 'Croissance des abonnés';
    protected static ?int    $sort    = 2;
    protected int | string | array $columnSpan = 2;

    protected function getData(): array
    {
        $labels = [];
        $data   = [];

        for ($i = 11; $i >= 0; $i--) {
            $month    = Carbon::now()->subMonths($i);
            $labels[] = $month->translatedFormat('M Y');
            $data[]   = User::where('created_at', '<=', $month->endOfMonth())->count();
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Abonnés',
                    'data'            => $data,
                    'borderColor'     => '#0F6E56',
                    'backgroundColor' => '#E1F5EE',
                    'fill'            => true,
                    'tension'         => 0.4,
                    'pointRadius'     => 3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
