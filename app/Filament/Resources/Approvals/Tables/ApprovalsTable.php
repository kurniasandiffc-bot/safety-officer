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
                    ->searchable(),

                TextColumn::make('approvable_type')
                    ->label('Jenis')
                    ->formatStateUsing(
                        fn ($state) => class_basename($state)
                    )
                    ->badge(),

                TextColumn::make('level')
                    ->label('Level')
                    ->badge(),

                TextColumn::make('role')
                    ->label('Approver Role')
                    ->badge(),

                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'Pending',
                        'success' => 'Approved',
                        'danger' => 'Rejected',
                    ]),

                TextColumn::make('approved_at')
                    ->label('Approved at')
                    ->dateTime(),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Approved' => 'Approved',
                        'Rejected' => 'Rejected',
                    ]),

                SelectFilter::make('role')
                    ->label('Approver Role')
                    ->options([
                        'PJO' => 'PJO',
                        'Supervisor' => 'Supervisor',
                        'Safety Officer' => 'Safety Officer',
                        'Administrator' => 'Administrator',
                    ]),

            ])

            ->recordActions([

                /*
                |--------------------------------------------------------------------------
                | APPROVE
                |--------------------------------------------------------------------------
                */

                Action::make('approve')
                    ->label('Approve')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Approve Approval')
                    ->modalDescription(
                        'Apakah Anda yakin ingin menyetujui approval ini?'
                    )

                    ->visible(function (Approval $record): bool {

                        $user = Filament::auth()->user();

                        if (!$user) {
                            return false;
                        }

                        // Harus Pending
                        if ($record->status !== 'Pending') {
                            return false;
                        }

                        // User harus mempunyai role yang sama
                        // dengan role approver pada approval
                        return $user->hasRole($record->role);
                    })

                    ->action(function (Approval $record): void {

                        ApprovalService::approve($record);
                    }),

                /*
                |--------------------------------------------------------------------------
                | REJECT
                |--------------------------------------------------------------------------
                */

                Action::make('reject')
                    ->label('Reject')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Reject Approval')
                    ->modalDescription(
                        'Apakah Anda yakin ingin menolak approval ini?'
                    )

                    ->visible(function (Approval $record): bool {

                        $user = Filament::auth()->user();

                        if (!$user) {
                            return false;
                        }

                        // Harus Pending
                        if ($record->status !== 'Pending') {
                            return false;
                        }

                        // User harus mempunyai role yang sama
                        // dengan role approver pada approval
                        return $user->hasRole($record->role);
                    })

                    ->action(function (Approval $record): void {

                        ApprovalService::reject($record);
                    }),

            ]);
    }
}