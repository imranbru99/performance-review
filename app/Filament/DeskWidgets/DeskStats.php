<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReviewNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Reviews', (string) ReviewNote::query()->count())
                ->description('Reviewnote records')
                ->color('primary'),
        ];
    }
}
