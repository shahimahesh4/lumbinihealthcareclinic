<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use App\Models\ContactMessage;
use App\Models\Doctor;
use Filament\Widgets\Widget;

class ClinicDashboardOverview extends Widget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.clinic-dashboard-overview';

    protected function getViewData(): array
    {
        $now = now();

        return [
            'adminName' => filament()->getUserName(filament()->auth()->user()),
            'greeting' => match (true) {
                $now->hour < 12 => 'Good morning',
                $now->hour < 17 => 'Good afternoon',
                default => 'Good evening',
            },
            'today' => $now->format('l, F j, Y'),
            'upcomingAppointments' => Appointment::query()
                ->with(['doctor:id,name', 'service:id,title'])
                ->whereDate('appointment_date', '>=', today())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('appointment_date')
                ->orderBy('appointment_time')
                ->take(4)
                ->get(),
            'newMessageCount' => ContactMessage::query()->where('status', 'new')->count(),
            'todayAppointmentCount' => Appointment::query()->whereDate('appointment_date', today())->count(),
            'pendingAppointmentCount' => Appointment::query()->where('status', 'pending')->count(),
            'activeDoctorCount' => Doctor::query()->where('is_active', true)->count(),
        ];
    }
}
