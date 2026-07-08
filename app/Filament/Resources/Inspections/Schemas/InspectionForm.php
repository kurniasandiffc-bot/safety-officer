<?php

namespace App\Filament\Resources\Inspections\Schemas;

use App\Models\Employee;
use Filament\Facades\Filament;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class InspectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Inspection Information')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                TextInput::make('nomor')
                                    ->label('Inspection Number')
                                    ->disabled()
                                    ->dehydrated(false)
                                    ->placeholder('Automatic'),

                                DatePicker::make('tanggal')
                                    ->label('Inspection Date')
                                    ->default(now())
                                    ->required(),

                                Select::make('inspector_id')
                                    ->label('Inspector')
                                    ->relationship('inspector', 'name')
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

                                Select::make('pic_id')
                                    ->label('PIC')
                                    ->relationship('picEmployee', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

                                TextInput::make('lokasi')
                                    ->label('Location')
                                    ->required(),

                                Select::make('kategori')
                                    ->label('Category')
                                    ->options([
                                        'Housekeeping' => 'Housekeeping',
                                        'PPE' => 'PPE',
                                        'Electrical' => 'Electrical',
                                        'Working at Height' => 'Working at Height',
                                        'Lifting' => 'Lifting',
                                        'Equipment' => 'Equipment',
                                        'Fire Protection' => 'Fire Protection',
                                        'Environment' => 'Environment',
                                        'Others' => 'Others',
                                    ])
                                    ->searchable()
                                    ->required(),

                            ]),

                    ]),

                Section::make('Inspection Finding')
                    ->schema([

                        Textarea::make('temuan')
                            ->label('Finding')
                            ->rows(5)
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('corrective_action')
                            ->label('Corrective Action')
                            ->rows(4)
                            ->columnSpanFull(),

                    ]),

                Section::make('Action Tracking')
                    ->schema([

                        Grid::make(2)
                            ->schema([

                                Select::make('status')
                                    ->options([
                                        'Open' => 'Open',
                                        'In Progress' => 'In Progress',
                                        'Waiting Verification' => 'Waiting Verification',
                                        'Closed' => 'Closed',
                                    ])
                                    ->default('Open')
                                    ->required(),

                                DatePicker::make('due_date')
                                    ->label('Due Date'),

                                DatePicker::make('closed_date')
                                    ->label('Closed Date'),

                            ]),

                    ]),

                Section::make('Documentation')
                    ->schema([

                        FileUpload::make('foto')
                            ->label('Finding Photo')
                            ->image()
                            ->directory('inspection')
                            ->imageEditor()
                            ->downloadable()
                            ->openable(),

                        FileUpload::make('closeout_photo')
                            ->label('Close Out Photo')
                            ->image()
                            ->directory('inspection/closeout')
                            ->imageEditor()
                            ->downloadable()
                            ->openable(),

                    ]),

            ]);
    }
}