<?php

namespace App\Filament\Widgets;

use App\Models\Observation;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentObservations extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('👀 Recent Observation')

            ->query(
                Observation::query()
                    ->latest('tanggal')
                    ->limit(5)
            )

            ->columns([

                Tables\Columns\TextColumn::make('nomor')
                    ->label('Nomor')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('observer')
                    ->searchable(),

                Tables\Columns\TextColumn::make('departemen')
                    ->searchable(),

                Tables\Columns\TextColumn::make('kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Safe Act' => 'success',
                        'Unsafe Act' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('status')
                    ->badge(),

            ])

            ->paginated(false);
    }
}