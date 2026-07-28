<?php

namespace App\Filament\Resources\Approvals\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Schemas\Schema;

class ApprovalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Placeholder::make('approvable_type')
                    ->label('Document')
                    ->content(fn ($record) => class_basename($record->approvable_type)),

                Placeholder::make('approvable_id')
                    ->label('Document ID')
                    ->content(fn ($record) => $record->approvable_id),

                Placeholder::make('level')
                    ->content(fn ($record) => $record->level),

                Placeholder::make('approver')
                    ->label('Approver')
                    ->content(fn ($record) => $record->approver?->name),

                Placeholder::make('status')
                    ->content(fn ($record) => $record->status),

                Placeholder::make('remarks')
                    ->content(fn ($record) => $record->remarks ?? '-'),

                Placeholder::make('approved_at')
                    ->label('Approved At')
                    ->content(fn ($record) => $record->approved_at ?? '-'),

            ]);
    }
}