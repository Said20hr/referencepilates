<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class SubscriberBreakdownWidget extends ChartWidget
{
    protected ?string $heading = 'Répartition abonnés';
    protected static ?int    $sort    = 3;
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $total      = User::count();
        $vip        = User::where('vip', true)->count();
        $nonVip     = $total - $vip;
        $verified   = User::whereNotNull('email_verified_at')->count();
        $unverified = $total - $verified;

        return [
            'datasets' => [
                [
                    'data'            => [$vip, $nonVip, $unverified],
                    'backgroundColor' => ['#0F6E56', '#5DCAA5', '#B4B2A9'],
                    'borderWidth'     => 0,
                ],
            ],
            'labels' => ['VIP', 'Standard', 'Non vérifiés'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
