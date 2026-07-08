<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class EmployeeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextEntry::make('nik'),

                TextEntry::make('name'),

                TextEntry::make('department.name')
                    ->label('Department'),

                TextEntry::make('position'),

                TextEntry::make('phone'),

                TextEntry::make('email'),

                IconEntry::make('is_active')
                    ->boolean(),

                TextEntry::make('created_at')
                    ->dateTime(),

                TextEntry::make('updated_at')
                    ->dateTime(),

            ]);
    }
}