<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Ticket;

class CategoryDistributionWidget extends ChartWidget
{
    protected ?string $heading = 'Tickets by Category';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'Tickets',
                    'data' => [
                        Ticket::where('ai_category', 'Technical')->count(),
                        Ticket::where('ai_category', 'Billing')->count(),
                        Ticket::where('ai_category', 'General')->count(),
                    ],
                    'backgroundColor' => [
                        '#EF4444', 
                        '#F59E0B', 
                        '#3B82F6', 
                    ],
                ],
            ],
            'labels' => ['Technical', 'Billing', 'General'],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

