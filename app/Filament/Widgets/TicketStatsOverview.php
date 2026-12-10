<?php

namespace App\Filament\Widgets;

use App\Models\Ticket;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TicketStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Tiket Menunggu (Open)', Ticket::where('status', 'open')->count())
                ->description('Belum ditangani teknisi')
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color('info'),
            Stat::make('Sedang Dikerjakan', Ticket::where('status', 'in_progress')->count())
                ->description('Dalam proses penanganan')
                ->descriptionIcon('heroicon-m-wrench-screwdriver')
                ->color('warning'),
            Stat::make('Tiket Selesai (Resolved)', Ticket::where('status', 'resolved')->count())
                ->description('Kendala berhasil diatasi')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
