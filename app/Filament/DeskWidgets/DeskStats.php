<?php

namespace App\Filament\DeskWidgets;

use App\Models\SubBill;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Subscriptions', (string) SubBill::query()->count())
                ->description('Subbill records')
                ->color('primary'),
        ];
    }
}
