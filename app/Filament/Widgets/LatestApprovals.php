<?php

namespace App\Filament\Widgets;

use App\Models\Approval;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;

class LatestApprovals extends TableWidget
{
    protected static ?string $heading = 'Approval Terbaru';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Approval::query()->latest()
            )

            ->columns([

                TextColumn::make('approvable.nomor')
                    ->label('Nomor'),

                TextColumn::make('approvable_type')
                    ->label('Jenis')
                    ->formatStateUsing(fn ($state) => class_basename($state)),

                TextColumn::make('approver.name')
                    ->label('Approver'),

                TextColumn::make('role')
                    ->badge(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'Pending' => 'warning',
                        'Approved' => 'success',
                        'Rejected' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime(),

            ])

            ->paginated([5]);
    }
}