<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TicketStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
         return [
            Stat::make('Total Tickets', Ticket::count())
                ->description('All tickets')
                ->icon('heroicon-o-ticket')
                ->color('primary'),

            Stat::make('Open Tickets', Ticket::where('status', 'open')->count())
                ->description('Awaiting resolution')
                ->icon('heroicon-o-clock')
                ->color('success'),

            Stat::make('Closed Tickets', Ticket::where('status', 'closed')->count())
                ->description('Resolved tickets')
                ->icon('heroicon-o-check-circle')
                ->color('danger'),
        ];
    }
}

