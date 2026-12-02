<?php

namespace App\Filament\DeskWidgets;

use App\Models\EveningNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Evening', (string) EveningNote::query()->count())
                ->description('Dusknote records')
                ->color('primary'),
        ];
    }
}
