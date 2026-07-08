<?php

namespace App\Filament\Widgets;

use App\Models\Inspection;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class OverdueActions extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('⚠ Overdue Action')
            ->query(
                Inspection::query()
                    ->where('status', '!=', 'Closed')
                    ->whereNotNull('due_date')
                    ->whereDate('due_date', '<', now())
                    ->orderBy('due_date')
            )
            ->columns([
                Tables\Columns\TextColumn::make('nomor')
                    ->label('Nomor'),

                Tables\Columns\TextColumn::make('lokasi'),

                Tables\Columns\TextColumn::make('pic')
                    ->label('PIC'),

                Tables\Columns\TextColumn::make('due_date')
                    ->date(),

                Tables\Columns\TextColumn::make('status')
                    ->badge(),
            ])
            ->paginated(false);
    }
}