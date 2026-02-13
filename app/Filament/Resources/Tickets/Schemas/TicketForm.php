<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->disabled()
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->disabled()
                    ->required(),
                Textarea::make('message')
                    ->disabled()
                    ->required()
                    ->columnSpanFull(),
                Textarea::make('ai_summary')
                    ->default(null)
                    ->disabled()
                    ->columnSpanFull(),
                TextInput::make('ai_category')
                    ->disabled()
                    ->default(null),
                Select::make('status')
                    ->options(['open' => 'Open', 'closed' => 'Closed'])
                    ->default('open')
                    ->required()
                    ->disabled(fn () => ! auth()->user()?->hasPermissionTo('close tickets')),
            ]);
    }
}
