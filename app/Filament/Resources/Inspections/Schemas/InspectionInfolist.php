<?php

namespace App\Filament\Resources\Inspections\Schemas;

use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;

class InspectionInfolist
{
    public static function configure(Infolist $infolist): Infolist
    {
        return $infolist

            ->schema([

                Section::make('Inspection Information')

                    ->columns(2)

                    ->schema([

                        TextEntry::make('nomor')
                            ->label('Inspection No.'),

                        TextEntry::make('tanggal')
                            ->date('d M Y'),

                        TextEntry::make('department.name')
                            ->label('Department'),

                        TextEntry::make('inspector.name')
                            ->label('Inspector'),

                        TextEntry::make('picEmployee.name')
                            ->label('PIC'),

                        TextEntry::make('lokasi')
                            ->label('Location'),

                        TextEntry::make('kategori')
                            ->badge(),

                        TextEntry::make('status')
                            ->badge(),

                    ]),

                Section::make('Finding')

                    ->schema([

                        TextEntry::make('temuan')
                            ->columnSpanFull(),

                        ImageEntry::make('foto')
                            ->label('Finding Photo')

                    ]),

                Section::make('Corrective Action')

                    ->columns(2)

                    ->schema([

                        TextEntry::make('corrective_action')
                            ->columnSpanFull(),

                        ImageEntry::make('closeout_photo')
                            ->label('Close Out Photo'),

                        TextEntry::make('due_date')
                            ->date(),

                        TextEntry::make('closed_date')
                            ->date(),

                    ]),

            ]);
    }
}