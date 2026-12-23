<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use App\Models\ContactMessage;
use App\Models\Doctor;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class HospitalStatsOverview extends StatsOverviewWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $todayAppointments = Appointment::whereDate('appointment_date', today())->count();
        $pendingAppointments = Appointment::where('status', 'pending')->count();
        $totalDoctors = Doctor::where('is_active', true)->count();
        $newMessages = ContactMessage::where('status', 'new')->count();

        return [
            Stat::make("Today's Appointments", $todayAppointments)
                ->description($todayAppointments === 1 ? 'One booking scheduled today' : 'Bookings scheduled today')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),

            Stat::make('Pending Appointments', $pendingAppointments)
                ->description('Requires staff confirmation')
                ->descriptionIcon('heroicon-m-clock')
                ->color($pendingAppointments > 0 ? 'warning' : 'success'),

            Stat::make('Active Doctors', $totalDoctors)
                ->description('Specialist consultants')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('New Enquiries', $newMessages)
                ->description($newMessages > 0 ? 'Messages waiting for a response' : 'All messages are up to date')
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color($newMessages > 0 ? 'warning' : 'success'),
        ];
    }
}
