<?php

namespace App\Filament\Resources\Tickets\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ai_category')
                    ->searchable()
                    ->sortable()
                    ->badge()
                     ->color(fn (string $state): string => match ($state) {
                        'Technical' => 'danger',
                        'Billing' => 'warning',
                        'General' => 'info',
                    }),
                TextColumn::make('status')
                ->searchable()
                ->sortable()
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'open' => 'success',
                    'closed' => 'danger',
                }),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'open'   => 'Open',
                        'closed' => 'Closed',
                    ]),

                SelectFilter::make('ai_category')
                    ->options([
                        'Technical' => 'Technical',
                        'Billing'   => 'Billing',
                        'General'   => 'General',
                    ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ViewAction::make(),
                EditAction::make()
                       ->visible(fn () => auth()->user()?->hasPermissionTo('close tickets')),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
