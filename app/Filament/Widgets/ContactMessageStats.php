<?php

namespace App\Filament\Widgets;

use App\Models\ContactMessage;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContactMessageStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Messages', ContactMessage::count())
                ->description('All customer inquiries')
                ->icon('heroicon-o-envelope'),

            Stat::make('Unread Messages', ContactMessage::where('is_read', false)->count())
                ->description('Messages requiring attention')
                ->icon('heroicon-o-envelope-open')
                ->color('warning'),

            Stat::make('Read Messages', ContactMessage::where('is_read', true)->count())
                ->description('Already reviewed')
                ->icon('heroicon-o-check-circle')
                ->color('success'),
        ];
    }
}
