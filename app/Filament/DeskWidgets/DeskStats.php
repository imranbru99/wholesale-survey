<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleSurveyRecord;
use App\Models\WholesaleSurveyParty;
use App\Models\WholesaleSurveyCash;
use App\Models\WholesaleSurveyCrew;
use App\Models\WholesaleSurveySupply;
use App\Models\WholesaleSurveyDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale Survey', (string) WholesaleSurveyRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale Survey', (string) WholesaleSurveyParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live party rows')->color('primary'),            Stat::make('Money · Copperdock', (string) WholesaleSurveyCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dubai', (string) WholesaleSurveyCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale Survey', (string) WholesaleSurveySupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Copperdock', (string) WholesaleSurveyDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'AED') . ' · live diary rows')->color('primary'),
        ];
    }
}
