<?php

namespace App\Filament\Widgets;

use App\Models\Inspection;
use App\Models\Observation;
use App\Models\Approval;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make(
                'Total Inspection',
                Inspection::count()
            )
                ->description('Semua data inspection')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('primary'),

            Stat::make(
                'Total Observation',
                Observation::count()
            )
                ->description('Semua data observation')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make(
                'Pending Approval',
                Approval::where('status', 'Pending')->count()
            )
                ->description('Menunggu approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make(
                'Closed',
                Observation::where('status', 'Closed')->count()
            )
                ->description('Observation selesai')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

        ];
    }
}