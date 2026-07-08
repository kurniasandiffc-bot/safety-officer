<?php

namespace App\Filament\Resources\Observations\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class ObservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->defaultSort('tanggal', 'desc')

            ->columns([

                Tables\Columns\TextColumn::make('nomor')
                    ->label('No. Observation')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('observer.name')
                    ->label('Observer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Department')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_pekerja')
                    ->label('Pekerja')
                    ->searchable(),

                Tables\Columns\TextColumn::make('lokasi')
                    ->searchable(),

                Tables\Columns\TextColumn::make('kategori')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Safe Act' => 'success',
                        'Unsafe Act' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Open' => 'danger',
                        'In Progress' => 'warning',
                        'Waiting Verification' => 'info',
                        'Closed' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('picEmployee.name')
                    ->label('PIC')
                    ->searchable(),

                Tables\Columns\TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\ImageColumn::make('foto_before')
                    ->label('Before')
                    ->square(),

                Tables\Columns\ImageColumn::make('foto_after')
                    ->label('After')
                    ->square(),

            ])

            ->filters([

                Tables\Filters\SelectFilter::make('department_id')
                    ->relationship('department', 'name')
                    ->label('Department'),

                Tables\Filters\SelectFilter::make('observer_id')
                    ->relationship('observer', 'name')
                    ->label('Observer'),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Open' => 'Open',
                        'In Progress' => 'In Progress',
                        'Waiting Verification' => 'Waiting Verification',
                        'Closed' => 'Closed',
                    ]),

                Tables\Filters\SelectFilter::make('kategori')
                    ->options([
                        'Safe Act' => 'Safe Act',
                        'Unsafe Act' => 'Unsafe Act',
                    ]),

            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}