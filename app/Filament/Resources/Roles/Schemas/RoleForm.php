<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->label('Role Name')
                    ->required()
                    ->maxLength(255),

                Select::make('guard_name')
                    ->label('Guard')
                    ->options([
                        'web' => 'web',
                    ])
                    ->default('web')
                    ->required(),

            ]);
    }
}
