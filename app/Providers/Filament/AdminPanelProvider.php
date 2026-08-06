<?php

namespace App\Providers\Filament;

use App\Filament\Resources\Approvals\ApprovalResource;
use App\Filament\Resources\Departments\DepartmentResource;
use App\Filament\Resources\Employees\EmployeeResource;
use App\Filament\Resources\Inspections\InspectionResource;
use App\Filament\Resources\Observations\ObservationResource;
use App\Filament\Resources\Permissions\PermissionResource;
use App\Filament\Resources\Roles\RoleResource;
use App\Filament\Resources\Users\UserResource;

use App\Filament\Widgets\DashboardStats;
use App\Filament\Widgets\InspectionChart;
use App\Filament\Widgets\ObservationChart;
use App\Filament\Widgets\LatestApprovals;
use App\Filament\Widgets\OverdueActions;
use App\Filament\Widgets\RecentInspections;
use App\Filament\Widgets\SafetyChart;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;

use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            /*
            |--------------------------------------------------------------------------
            | THEME
            |--------------------------------------------------------------------------
            */

            ->colors([
                'primary' => Color::Amber,
            ])

            /*
            |--------------------------------------------------------------------------
            | RESOURCES
            |--------------------------------------------------------------------------
            */

            ->resources([
                ApprovalResource::class,
                DepartmentResource::class,
                EmployeeResource::class,
                InspectionResource::class,
                ObservationResource::class,
                PermissionResource::class,
                RoleResource::class,
                UserResource::class,
            ])

            /*
            |--------------------------------------------------------------------------
            | PAGES
            |--------------------------------------------------------------------------
            */

            ->pages([
                Dashboard::class,
            ])

            /*
            |--------------------------------------------------------------------------
            | DASHBOARD WIDGETS
            |--------------------------------------------------------------------------
            */

            ->widgets([
                DashboardStats::class,
                InspectionChart::class,
                ObservationChart::class,
                LatestApprovals::class,
                OverdueActions::class,
                RecentInspections::class,
                SafetyChart::class,
            ])

            /*
            |--------------------------------------------------------------------------
            | MIDDLEWARE
            |--------------------------------------------------------------------------
            */

            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])

            /*
            |--------------------------------------------------------------------------
            | AUTHENTICATION
            |--------------------------------------------------------------------------
            */

            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}