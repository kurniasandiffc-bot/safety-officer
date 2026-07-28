<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

class SafetyChart extends ChartWidget
{
    protected ?string $heading = 'Safety Chart';

    protected function getData(): array
    {
        return [
            //
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
