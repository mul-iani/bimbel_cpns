<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Paket;
use App\Models\Soal;
use App\Models\HasilTryout;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [

            Stat::make(
                'Total Peserta',
                User::where('role', 'peserta')->count()
            ),

            Stat::make(
                'Total Paket',
                Paket::count()
            ),

            Stat::make(
                'Total Soal',
                Soal::count()
            ),

            Stat::make(
                'Total Tryout',
                HasilTryout::count()
            ),

        ];
    }
}