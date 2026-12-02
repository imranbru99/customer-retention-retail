<?php

namespace App\Filament\DeskWidgets;

use App\Models\CustomerRetentionRetailRecord;
use App\Models\CustomerRetentionRetailParty;
use App\Models\CustomerRetentionRetailCash;
use App\Models\CustomerRetentionRetailCrew;
use App\Models\CustomerRetentionRetailSupply;
use App\Models\CustomerRetentionRetailDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Customer Retention Retail', (string) CustomerRetentionRetailRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Customer Retention Retail', (string) CustomerRetentionRetailParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live party rows')->color('primary'),            Stat::make('Money · Pioneerworks', (string) CustomerRetentionRetailCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Istanbul', (string) CustomerRetentionRetailCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Customer Retention Retail', (string) CustomerRetentionRetailSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Pioneerworks', (string) CustomerRetentionRetailDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'TRY') . ' · live diary rows')->color('primary'),
        ];
    }
}
