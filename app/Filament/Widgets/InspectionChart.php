<?php

namespace App\Filament\Widgets;

use App\Models\Inspection;
use Filament\Widgets\ChartWidget;

class InspectionChart extends ChartWidget
{
    protected ?string $heading = 'Inspection per Bulan';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $inspection = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $inspection[] = Inspection::whereYear('tanggal', now()->year)
                ->whereMonth('tanggal', $bulan)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Inspection',
                    'data' => $inspection,
                    'borderColor' => '#3B82F6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.15)',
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
