<?php

namespace App\Filament\Widgets;

use App\Models\Observation;
use Filament\Widgets\ChartWidget;

class ObservationChart extends ChartWidget
{
    protected ?string $heading = 'Observation per Bulan';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $observation = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $observation[] = Observation::whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', $bulan)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Observation',
                    'data' => $observation,
                    'borderColor' => '#10B981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
            ],

            'labels' => [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'Mei',
                'Jun',
                'Jul',
                'Ags',
                'Sep',
                'Okt',
                'Nov',
                'Des',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}