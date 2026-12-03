<?php

namespace App\Filament\DeskWidgets;

use App\Models\MovingCompanyOpsRecord;
use App\Models\MovingCompanyOpsParty;
use App\Models\MovingCompanyOpsCash;
use App\Models\MovingCompanyOpsCrew;
use App\Models\MovingCompanyOpsSupply;
use App\Models\MovingCompanyOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Moving Company', (string) MovingCompanyOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Moving Company', (string) MovingCompanyOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Clearhall', (string) MovingCompanyOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) MovingCompanyOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Moving Company', (string) MovingCompanyOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Clearhall', (string) MovingCompanyOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
