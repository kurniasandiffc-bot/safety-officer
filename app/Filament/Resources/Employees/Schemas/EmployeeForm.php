<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Employee Information')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                Select::make('user_id')
                                    ->label('User Login')
                                    ->relationship('user', 'name')
                                    ->searchable()
                                    ->preload(),

                                TextInput::make('nik')
                                    ->label('NIK')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                TextInput::make('name')
                                    ->label('Employee Name')
                                    ->required(),

                                Select::make('department_id')
                                    ->relationship('department', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                TextInput::make('position')
                                    ->required(),

                                TextInput::make('phone'),

                                TextInput::make('email')
                                    ->email(),

                                Toggle::make('is_active')
                                    ->default(true),

                            ]),

                    ]),

            ]);
    }
}