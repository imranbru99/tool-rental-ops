<?php

namespace App\Filament\DeskWidgets;

use App\Models\ToolRentalOpsRecord;
use App\Models\ToolRentalOpsParty;
use App\Models\ToolRentalOpsCash;
use App\Models\ToolRentalOpsCrew;
use App\Models\ToolRentalOpsSupply;
use App\Models\ToolRentalOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Tool Rental', (string) ToolRentalOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Tool Rental', (string) ToolRentalOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live party rows')->color('primary'),            Stat::make('Money · Elmhall', (string) ToolRentalOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Toronto', (string) ToolRentalOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Tool Rental', (string) ToolRentalOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Elmhall', (string) ToolRentalOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'CAD') . ' · live diary rows')->color('primary'),
        ];
    }
}
