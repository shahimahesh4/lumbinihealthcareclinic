<x-filament-widgets::widget>
    <section class="overflow-hidden rounded-3xl border border-[#0A6438]/15 bg-white shadow-lg shadow-[#013220]/10">
        <div class="bg-gradient-to-br from-[#013220] via-[#075C35] to-[#0A6438] px-6 py-8 text-white sm:px-9 sm:py-10">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div
                    x-data="{
                        greeting: '{{ $greeting }}',
                        updateGreeting() {
                            const hour = new Date().getHours()
                            this.greeting = hour < 12 ? 'Good morning' : (hour < 17 ? 'Good afternoon' : 'Good evening')
                        },
                    }"
                    x-init="updateGreeting(); setInterval(() => updateGreeting(), 60000)"
                >
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#F0C857]">Clinic operations</p>
                    <h1 class="mt-3 font-['Prata',serif] text-3xl leading-tight sm:text-4xl"><span x-text="greeting">{{ $greeting }}</span>, {{ $adminName }}.</h1>
                    <p class="mt-3 text-base text-white/85 sm:text-lg">{{ $today }}</p>
                </div>
                <div class="flex items-center gap-4 rounded-2xl border border-white/20 bg-white/15 px-5 py-4 shadow-lg shadow-[#013220]/20 backdrop-blur-sm">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#C9A227] text-[#013220] shadow-sm"><x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="h-6 w-6" /></span>
                    <div>
                        <p class="text-sm font-medium text-white/70">Reception inbox</p>
                        <p class="text-lg font-bold">{{ $newMessageCount }} {{ \Illuminate\Support\Str::plural('new enquiry', $newMessageCount) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid gap-4 border-b border-slate-100 bg-[#F4F9F6] p-5 sm:grid-cols-2 sm:p-7 lg:grid-cols-4">
            <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3"><p class="text-base font-bold text-[#34584a]">Today’s appointments</p><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8F3ED] text-[#0A6438]"><x-filament::icon icon="heroicon-o-calendar-days" class="h-6 w-6" /></span></div>
                <p class="mt-5 text-4xl font-bold text-[#013220]">{{ $todayAppointmentCount }}</p>
                <p class="mt-2 text-sm font-semibold text-[#0A6438]">Bookings scheduled today</p>
            </div>
            <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3"><p class="text-base font-bold text-[#34584a]">Pending appointments</p><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FFF7DF] text-[#A17608]"><x-filament::icon icon="heroicon-o-clock" class="h-6 w-6" /></span></div>
                <p class="mt-5 text-4xl font-bold text-[#013220]">{{ $pendingAppointmentCount }}</p>
                <p class="mt-2 text-sm font-semibold text-[#A17608]">Requires staff confirmation</p>
            </div>
            <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3"><p class="text-base font-bold text-[#34584a]">Active doctors</p><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8F3ED] text-[#0A6438]"><x-filament::icon icon="heroicon-o-user-group" class="h-6 w-6" /></span></div>
                <p class="mt-5 text-4xl font-bold text-[#013220]">{{ $activeDoctorCount }}</p>
                <p class="mt-2 text-sm font-semibold text-[#0A6438]">Specialist consultants</p>
            </div>
            <div class="rounded-2xl border border-sky-100 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3"><p class="text-base font-bold text-[#34584a]">New enquiries</p><span class="flex h-12 w-12 items-center justify-center rounded-xl bg-sky-50 text-sky-700"><x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="h-6 w-6" /></span></div>
                <p class="mt-5 text-4xl font-bold text-[#013220]">{{ $newMessageCount }}</p>
                <p class="mt-2 text-sm font-semibold text-sky-700">{{ $newMessageCount ? 'Messages waiting for a reply' : 'All messages are up to date' }}</p>
            </div>
        </div>

        <div class="grid gap-7 p-6 sm:p-8 lg:grid-cols-[minmax(0,1.35fr)_minmax(300px,0.65fr)]">
            <section>
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.16em] text-[#C9A227]">Today & next</p>
                        <h2 class="mt-1 text-2xl font-bold text-[#013220]">Upcoming appointments</h2>
                    </div>
                    <a href="{{ \App\Filament\Resources\Appointments\AppointmentResource::getUrl() }}" class="rounded-lg bg-[#E8F3ED] px-3 py-2 text-sm font-bold text-[#0A6438] transition hover:bg-[#0A6438] hover:text-white">View all <span aria-hidden="true">→</span></a>
                </div>

                <div class="mt-5 divide-y divide-slate-100 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @forelse ($upcomingAppointments as $appointment)
                        <a href="{{ \App\Filament\Resources\Appointments\AppointmentResource::getUrl() }}" class="flex items-center gap-4 p-5 transition hover:bg-[#F4F9F6]">
                            <div class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl bg-[#E8F3ED] text-center text-[#0A6438]">
                                <span class="text-[10px] font-bold uppercase">{{ $appointment->appointment_date->format('M') }}</span>
                                <span class="text-lg font-bold leading-none">{{ $appointment->appointment_date->format('d') }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-lg font-bold text-[#013220]">{{ $appointment->patient_name }}</p>
                                <p class="mt-1 truncate text-base text-slate-600">{{ $appointment->doctor?->name ?: ($appointment->service?->title ?: 'General consultation') }}</p>
                            </div>
                            <span class="rounded-full px-3 py-1.5 text-sm font-bold {{ $appointment->status === 'confirmed' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ ucfirst($appointment->status) }}</span>
                        </a>
                    @empty
                        <div class="p-10 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#E8F3ED] text-[#0A6438]"><x-filament::icon icon="heroicon-o-calendar-days" class="h-7 w-7" /></div>
                            <p class="mt-4 text-lg font-bold text-[#013220]">No upcoming appointments</p>
                            <p class="mt-2 text-base text-slate-600">New bookings will appear here as they arrive.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="rounded-2xl border border-slate-100 bg-[#F4F9F6] p-6 shadow-sm">
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-[#C9A227]">Quick actions</p>
                <h2 class="mt-1 text-2xl font-bold text-[#013220]">Manage the clinic</h2>
                <div class="mt-5 grid gap-3">
                    <a href="{{ \App\Filament\Resources\Appointments\AppointmentResource::getUrl() }}" class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-[#0A6438] hover:shadow-md">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8F3ED] text-[#0A6438]"><x-filament::icon icon="heroicon-o-calendar-days" class="h-6 w-6" /></span><span class="text-base font-bold text-[#013220]">Appointments</span><span class="ml-auto text-lg text-[#0A6438]">→</span>
                    </a>
                    <a href="{{ \App\Filament\Resources\ContactMessages\ContactMessageResource::getUrl() }}" class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-[#0A6438] hover:shadow-md">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#FFF7DF] text-[#A17608]"><x-filament::icon icon="heroicon-o-chat-bubble-left-right" class="h-6 w-6" /></span><span class="text-base font-bold text-[#013220]">Contact messages</span><span class="ml-auto text-lg text-[#0A6438]">→</span>
                    </a>
                    <a href="{{ \App\Filament\Resources\Doctors\DoctorResource::getUrl() }}" class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-[#0A6438] hover:shadow-md">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8F3ED] text-[#0A6438]"><x-filament::icon icon="heroicon-o-user-group" class="h-6 w-6" /></span><span class="text-base font-bold text-[#013220]">Doctors</span><span class="ml-auto text-lg text-[#0A6438]">→</span>
                    </a>
                    <a href="{{ \App\Filament\Resources\Services\ServiceResource::getUrl() }}" class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 transition hover:border-[#0A6438] hover:shadow-md">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8F3ED] text-[#0A6438]"><x-filament::icon icon="heroicon-o-heart" class="h-6 w-6" /></span><span class="text-base font-bold text-[#013220]">Clinical services</span><span class="ml-auto text-lg text-[#0A6438]">→</span>
                    </a>
                </div>
            </section>
        </div>
    </section>
</x-filament-widgets::widget>
