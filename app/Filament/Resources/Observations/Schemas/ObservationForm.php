<?php

namespace App\Filament\Resources\Observations\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ObservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Observation Information')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                TextInput::make('nomor')
                                    ->label('Observation Number')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->placeholder('Automatic'),

                                DatePicker::make('tanggal')
                                    ->label('Observation Date')
                                    ->default(now())
                                    ->required(),

                                Select::make('observer_id')
                                    ->label('Observer')
                                    ->relationship('observer', 'name')
                                    ->default(fn () => Filament::auth()->user()?->employee?->id)
                                    ->disabled()
                                    ->dehydrated()
                                    ->required(),

                                Select::make('department_id')
                                    ->label('Department')
                                    ->relationship('department', 'name')
                                    ->default(fn () => Filament::auth()->user()?->employee?->department_id)
                                    ->disabled()
                                    ->dehydrated()
                                    ->required(),

                                TextInput::make('nama_pekerja')
                                    ->label('Observed Employee')
                                    ->required(),

                                TextInput::make('lokasi')
                                    ->label('Location')
                                    ->required(),

                            ]),

                    ]),

                Section::make('Behavior Based Safety')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                Select::make('kategori')
                                    ->label('Category')
                                    ->options([
                                        'Safe Act' => 'Safe Act',
                                        'Unsafe Act' => 'Unsafe Act',
                                    ])
                                    ->required(),

                                Select::make('klasifikasi')
                                    ->label('Classification')
                                    ->options([
                                        'PPE' => 'PPE',
                                        'Housekeeping' => 'Housekeeping',
                                        'Electrical' => 'Electrical',
                                        'Working at Height' => 'Working at Height',
                                        'Lifting' => 'Lifting',
                                        'Equipment' => 'Equipment',
                                        'Environment' => 'Environment',
                                        'Fire Protection' => 'Fire Protection',
                                        'Others' => 'Others',
                                    ])
                                    ->searchable()
                                    ->required(),

                            ]),

                        Textarea::make('deskripsi')
                            ->label('Observation Description')
                            ->rows(5)
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('tindakan')
                            ->label('Corrective Action')
                            ->rows(4)
                            ->columnSpanFull(),

                    ]),

                Section::make('Action Tracking')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                Select::make('pic_id')
                                    ->label('PIC')
                                    ->relationship('picEmployee', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                DatePicker::make('due_date')
                                    ->label('Due Date'),

                                Select::make('status')
                                    ->options([
                                        'Open' => 'Open',
                                        'In Progress' => 'In Progress',
                                        'Waiting Verification' => 'Waiting Verification',
                                        'Closed' => 'Closed',
                                    ])
                                    ->default('Open')
                                    ->required(),

                                DatePicker::make('closed_date')
                                    ->label('Closed Date'),

                            ]),

                    ]),

                Section::make('Documentation')
                    ->schema([

                        FileUpload::make('foto_before')
                            ->label('Before Photo')
                            ->image()
                            ->directory('observations')
                            ->imageEditor()
                            ->downloadable()
                            ->openable(),

                        FileUpload::make('foto_after')
                            ->label('After Photo')
                            ->image()
                            ->directory('observations')
                            ->imageEditor()
                            ->downloadable()
                            ->openable(),

                    ]),

            ]);
    }
}