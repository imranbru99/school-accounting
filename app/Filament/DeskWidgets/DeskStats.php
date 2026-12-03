<?php

namespace App\Filament\DeskWidgets;

use App\Models\SchoolAccountingRecord;
use App\Models\SchoolAccountingParty;
use App\Models\SchoolAccountingCash;
use App\Models\SchoolAccountingCrew;
use App\Models\SchoolAccountingSupply;
use App\Models\SchoolAccountingDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('School Accounting', (string) SchoolAccountingRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · School Accounting', (string) SchoolAccountingParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Northroom', (string) SchoolAccountingCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Casablanca', (string) SchoolAccountingCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · School Accounting', (string) SchoolAccountingSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Northroom', (string) SchoolAccountingDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
