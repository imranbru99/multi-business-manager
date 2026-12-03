<?php

namespace App\Filament\DeskWidgets;

use App\Models\MultiBusinessManagerRecord;
use App\Models\MultiBusinessManagerParty;
use App\Models\MultiBusinessManagerCash;
use App\Models\MultiBusinessManagerCrew;
use App\Models\MultiBusinessManagerSupply;
use App\Models\MultiBusinessManagerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Multi Business Manager', (string) MultiBusinessManagerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Multi Business Manager', (string) MultiBusinessManagerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerpoint', (string) MultiBusinessManagerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Auckland', (string) MultiBusinessManagerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Multi Business Manager', (string) MultiBusinessManagerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerpoint', (string) MultiBusinessManagerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NZD') . ' · live diary rows')->color('primary'),
        ];
    }
}
