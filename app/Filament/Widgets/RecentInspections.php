<?php

namespace App\Filament\Widgets;

use App\Models\Inspection;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentInspections extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('📋 Recent Inspection')
            ->query(
                Inspection::query()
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

                Tables\Columns\TextColumn::make('lokasi')
                    ->searchable(),

                Tables\Columns\TextColumn::make('kategori'),

                Tables\Columns\TextColumn::make('status')
                    ->badge(),

            ])

            ->paginated(false);
    }
}