<?php

namespace App\Filament\DeskWidgets;

use App\Models\BusinessInventoryRecord;
use App\Models\BusinessInventoryParty;
use App\Models\BusinessInventoryCash;
use App\Models\BusinessInventoryCrew;
use App\Models\BusinessInventorySupply;
use App\Models\BusinessInventoryDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Business Inventory', (string) BusinessInventoryRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Business Inventory', (string) BusinessInventoryParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live party rows')->color('primary'),            Stat::make('Money · Kindredpoint', (string) BusinessInventoryCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Austin', (string) BusinessInventoryCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Business Inventory', (string) BusinessInventorySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Kindredpoint', (string) BusinessInventoryDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live diary rows')->color('primary'),
        ];
    }
}
