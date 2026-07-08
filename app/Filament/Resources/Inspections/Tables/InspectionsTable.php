<?php

namespace App\Filament\Resources\Inspections\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables;
use Filament\Tables\Table;

class InspectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->defaultSort('tanggal', 'desc')

            ->columns([

                Tables\Columns\TextColumn::make('nomor')
                    ->label('Inspection No.')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Department')
                    ->badge()
                    ->color('primary')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('lokasi')
                    ->label('Location')
                    ->searchable(),

                Tables\Columns\TextColumn::make('kategori')
                    ->label('Category')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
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

                Tables\Columns\ImageColumn::make('foto')
                    ->label('Finding')
                    ->square(),

                Tables\Columns\ImageColumn::make('closeout_photo')
                    ->label('Close Out')
                    ->square(),

            ])

            ->filters([

                Tables\Filters\SelectFilter::make('department_id')
                    ->relationship('department', 'name')
                    ->label('Department'),

                Tables\Filters\SelectFilter::make('pic_id')
                    ->relationship('picEmployee', 'name')
                    ->label('PIC'),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Open' => 'Open',
                        'In Progress' => 'In Progress',
                        'Waiting Verification' => 'Waiting Verification',
                        'Closed' => 'Closed',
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