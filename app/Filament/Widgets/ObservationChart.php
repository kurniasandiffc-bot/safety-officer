<?php

namespace App\Filament\Widgets;

use App\Models\Observation;
use Filament\Widgets\ChartWidget;

class ObservationChart extends ChartWidget
{
    protected ?string $heading = 'Behavior Based Safety Trend';

    protected ?string $description = 'Monthly Safe Act vs Unsafe Act';

   protected ?string $maxHeight = '320px';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $year = now()->year;

        $safeData = [];
        $unsafeData = [];

        foreach (range(1, 12) as $month) {

            $safeData[] = Observation::query()
                ->whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->where('kategori', 'Safe Act')
                ->count();

            $unsafeData[] = Observation::query()
                ->whereYear('tanggal', $year)
                ->whereMonth('tanggal', $month)
                ->where('kategori', 'Unsafe Act')
                ->count();
        }

        return [

            'datasets' => [

                [
                    'label' => 'Safe Act',
                    'data' => $safeData,
                    'borderWidth' => 2,
                ],

                [
                    'label' => 'Unsafe Act',
                    'data' => $unsafeData,
                    'borderWidth' => 2,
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
        return 'bar';
    }
}