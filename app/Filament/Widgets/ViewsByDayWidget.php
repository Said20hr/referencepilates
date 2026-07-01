<?php

namespace App\Filament\Widgets;

use App\Models\UserVideo as VideoView;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ViewsByDayWidget extends ChartWidget
{
    protected ?string $heading = 'Vues par jour de la semaine';
    protected static ?int    $sort    = 6;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $days = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];

        $results = VideoView::select(
            DB::raw('DAYOFWEEK(created_at) as day'),
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('day')
            ->orderBy('day')
            ->pluck('total', 'day')
            ->toArray();

        // MySQL: 1=Sun, 2=Mon ... 7=Sat — remap to Mon–Sun
        $data = [];
        foreach ([2, 3, 4, 5, 6, 7, 1] as $mysqlDay) {
            $data[] = $results[$mysqlDay] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label'           => 'Vues',
                    'data'            => $data,
                    'backgroundColor' => '#1D9E75',
                    'borderRadius'    => 5,
                ],
            ],
            'labels' => $days,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
