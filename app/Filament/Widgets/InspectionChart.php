<?php

namespace App\Filament\Widgets;

use App\Models\Inspection;
use Filament\Widgets\ChartWidget;

class InspectionChart extends ChartWidget
{
    protected ?string $heading = 'Inspection Trend';

    protected ?string $description = 'Monthly Inspection Statistics';

    protected ?string $maxHeight = '320px';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $year = now()->year;

        $inspectionData = [];

        foreach (range(1, 12) as $month) {

            $inspectionData[] = Inspection::query()
                ->whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->count();

        }

        return [

            'datasets' => [

                [
                    'label' => "Inspection {$year}",
                    'data' => $inspectionData,
                    'borderWidth' => 3,
                    'fill' => true,
                    'tension' => 0.35,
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
                'Agu',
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