<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProjectPlan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Plans', (string) ProjectPlan::query()->count())
                ->description('Planroom records')
                ->color('primary'),
        ];
    }
}
