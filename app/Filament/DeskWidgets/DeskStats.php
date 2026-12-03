<?php

namespace App\Filament\DeskWidgets;

use App\Models\ConstructionAccountingRecord;
use App\Models\ConstructionAccountingParty;
use App\Models\ConstructionAccountingCash;
use App\Models\ConstructionAccountingCrew;
use App\Models\ConstructionAccountingSupply;
use App\Models\ConstructionAccountingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Construction Accounting', (string) ConstructionAccountingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Construction Accounting', (string) ConstructionAccountingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live party rows')->color('primary'),            Stat::make('Money · Elmforge', (string) ConstructionAccountingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dhaka', (string) ConstructionAccountingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Construction Accounting', (string) ConstructionAccountingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Elmforge', (string) ConstructionAccountingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'BDT') . ' · live diary rows')->color('primary'),
        ];
    }
}
