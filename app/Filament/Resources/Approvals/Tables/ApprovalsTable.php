<?php

namespace App\Filament\Resources\Approvals\Tables;

use App\Models\Approval;
use App\Services\ApprovalService;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;

class ApprovalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')

            ->columns([

                TextColumn::make('approvable.nomor')
                    ->label('Nomor')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('approvable_type')
                    ->label('Jenis')
                    ->formatStateUsing(fn ($state) => class_basename($state))
                    ->badge(),

                TextColumn::make('level')
                    ->badge(),

                TextColumn::make('role')
                    ->label('Role Approval')
                    ->badge(),

                TextColumn::make('approver.name')
                    ->label('Approver')
                    ->searchable(),

                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'Pending',
                        'success' => 'Approved',
                        'danger'  => 'Rejected',
                    ]),

                TextColumn::make('approved_at')
                    ->label('Approved At')
                    ->dateTime(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->since(),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'Pending'  => 'Pending',
                        'Approved' => 'Approved',
                        'Rejected' => 'Rejected',
                    ]),

            ])

            ->recordActions([

                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(function (Approval $record) {

                        return $record->status === 'Pending'
                            && (
                                Filament::auth()->user()->role === 'Admin'
                                || $record->approver_id === Filament::auth()->id()
                            );

                    })
                    ->requiresConfirmation()
                    ->action(fn (Approval $record) => ApprovalService::approve($record)),

                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(function (Approval $record) {

                        return $record->status === 'Pending'
                            && (
                                Filament::auth()->user()->role === 'Admin'
                                || $record->approver_id === Filament::auth()->id()
                            );

                    })
                    ->requiresConfirmation()
                    ->action(fn (Approval $record) => ApprovalService::reject($record)),

            ])

            ->toolbarActions([]);
    }
}