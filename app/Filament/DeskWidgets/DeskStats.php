<?php

namespace App\Filament\DeskWidgets;

use App\Models\OnboardStep;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Onboarding', (string) OnboardStep::query()->count())
                ->description('Onboard records')
                ->color('primary'),
        ];
    }
}
