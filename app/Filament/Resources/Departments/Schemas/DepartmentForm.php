<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Department Information')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                TextInput::make('code')
                                    ->label('Department Code')
                                    ->required()
                                    ->maxLength(10)
                                    ->unique(ignoreRecord: true),

                                TextInput::make('name')
                                    ->label('Department Name')
                                    ->required()
                                    ->maxLength(100),

                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),

                            ]),

                        Textarea::make('description')
                            ->label('Description')
                            ->rows(4),

                    ])

            ]);
    }
}