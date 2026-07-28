<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('name')
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->required(),

                DateTimePicker::make('email_verified_at'),

                TextInput::make('password')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $operation) => $operation === 'create'),

                Select::make('roles')
                    ->label('Role')
                    ->multiple()
                    ->options(
                        Role::pluck('name', 'name')
                    )
                    ->afterStateHydrated(function (Select $component, $record) {
                        if ($record) {
                            $component->state(
                                $record->roles->pluck('name')->toArray()
                            );
                        }
                    })
                    ->saveRelationshipsUsing(function ($record, $state) {
                        $record->syncRoles($state);
                    })
                    ->preload()
                    ->searchable(),

            ]);
    }
}