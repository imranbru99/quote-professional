<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuoteProfessionalRecord;
use App\Models\QuoteProfessionalParty;
use App\Models\QuoteProfessionalCash;
use App\Models\QuoteProfessionalCrew;
use App\Models\QuoteProfessionalSupply;
use App\Models\QuoteProfessionalDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Quote Professional', (string) QuoteProfessionalRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Quote Professional', (string) QuoteProfessionalParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Fablegate', (string) QuoteProfessionalCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) QuoteProfessionalCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Quote Professional', (string) QuoteProfessionalSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fablegate', (string) QuoteProfessionalDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
