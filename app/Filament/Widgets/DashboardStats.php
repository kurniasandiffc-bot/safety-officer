<?php

namespace App\Filament\Widgets;

use App\Models\Inspection;
use App\Models\Observation;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $today = now()->toDateString();

        $inspectionToday = Inspection::whereDate('tanggal', $today)->count();

        $observationToday = Observation::whereDate('tanggal', $today)->count();

        $openInspection = Inspection::where('status', '!=', 'Closed')->count();

        $openObservation = Observation::where('status', '!=', 'Closed')->count();

        $closedInspection = Inspection::where('status', 'Closed')->count();

        $closedObservation = Observation::where('status', 'Closed')->count();

        $overdueInspection = Inspection::where('status', '!=', 'Closed')
            ->whereDate('due_date', '<', now())
            ->count();

        $overdueObservation = Observation::where('status', '!=', 'Closed')
            ->whereDate('due_date', '<', now())
            ->count();

        return [

            Stat::make(
                'Inspection Today',
                $inspectionToday
            )
                ->description('Inspection hari ini')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('primary'),

            Stat::make(
                'Observation Today',
                $observationToday
            )
                ->description('Observation hari ini')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success'),

            Stat::make(
                'Open Action',
                $openInspection + $openObservation
            )
                ->description(
                    "Inspection : {$openInspection} | Observation : {$openObservation}"
                )
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make(
                'Overdue Action',
                $overdueInspection + $overdueObservation
            )
                ->description(
                    "Inspection : {$overdueInspection} | Observation : {$overdueObservation}"
                )
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

            Stat::make(
                'Closed Action',
                $closedInspection + $closedObservation
            )
                ->description(
                    "Inspection : {$closedInspection} | Observation : {$closedObservation}"
                )
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),

            Stat::make(
                'Safe Behavior',
                Observation::where('kategori', 'Safe Act')->count()
            )
                ->description('Total Safe Act')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('success'),

            Stat::make(
                'Unsafe Behavior',
                Observation::where('kategori', 'Unsafe Act')->count()
            )
                ->description('Total Unsafe Act')
                ->descriptionIcon('heroicon-m-shield-exclamation')
                ->color('danger'),

        ];
    }
}