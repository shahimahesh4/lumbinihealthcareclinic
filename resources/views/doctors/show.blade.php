@extends('layouts.app')

@section('title', $doctor->seo_title)
@section('meta_description', $doctor->seo_description)
@section('meta_keywords', $doctor->meta_keywords ?: "{$doctor->name}, {$doctor->specialty}, doctor in bhairahawa, lumbini health care, appointment doctor bhairahawa")
@section('canonical_url', $doctor->canonical_url ?: route('doctors.show', $doctor->slug))
@section('og_type', 'profile')
@section('og_title', $doctor->seo_title)
@section('og_description', $doctor->seo_description)
@section('og_image', $doctor->og_image_url)

@section('schema_json')
<script type="application/ld+json">
{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection

@section('content')
<!-- ============================================================ -->
<!-- 1. DOCTOR PROFILE LAYOUT                                     -->
<!-- ============================================================ -->
<section x-data="{ bookingModalOpen: false }" @keydown.escape.window="bookingModalOpen = false" class="pt-6 pb-12 sm:pt-8 sm:pb-16 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8">
        <nav class="mb-6 flex items-center gap-2 overflow-x-auto whitespace-nowrap text-xs font-semibold text-[#527163] sm:mb-8" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 hover:text-[#0A6438] transition">
                <i class="fa-solid fa-house text-[10px]"></i>
                <span>Home</span>
            </a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
            <a href="{{ route('doctors.index') }}" class="hover:text-[#0A6438] transition">Specialist Doctors</a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
            <span class="truncate text-[#013220]">{{ $doctor->name }}</span>
        </nav>
        <div class="grid grid-cols-1 items-start gap-7 lg:grid-cols-12 lg:gap-10">
            
            <!-- Full-width doctor profile summary -->
            <div class="lg:col-span-12">
                
                <!-- 1. DOCTOR MASTER PROFILE CARD (Modern Clean Card) -->
                <div class="relative overflow-hidden rounded-[1.5rem] border border-slate-200/90 bg-gradient-to-br from-white via-white to-emerald-50/40 p-2 shadow-xl shadow-slate-200/50 sm:rounded-[2rem] sm:p-8 lg:p-10">
                    <div class="pointer-events-none absolute right-0 top-0 h-44 w-44 rounded-bl-[7rem] bg-[#0A6438]/[0.045]"></div>
                    <div class="pointer-events-none absolute bottom-0 left-0 h-28 w-28 rounded-tr-[5rem] bg-[#C9A227]/[0.05]"></div>
                    <div class="relative flex flex-col items-center gap-7 sm:flex-row sm:items-stretch sm:gap-10">
                        
                        <!-- Portrait Image Column -->
                        <div class="flex w-full shrink-0 flex-col items-center sm:w-[400px] lg:w-[430px]">
                            <div class="group relative aspect-[4/5] w-full max-w-[430px] overflow-hidden rounded-3xl border border-slate-200 bg-slate-100 shadow-lg shadow-slate-300/30">
                                <img src="{{ $doctor->profile_image_url }}" 
                                     alt="{{ $doctor->name }}" 
                                     class="h-full w-full object-cover object-top transition duration-700 group-hover:scale-105">
                                <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#013220]/45 to-transparent"></div>
                                @if ($doctor->nmc_number)
                                    <span class="absolute bottom-4 left-4 inline-flex items-center gap-2 rounded-full bg-white/95 px-3 py-2 text-xs font-bold text-[#013220] shadow-sm backdrop-blur">
                                        <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                                        NMC No.: {{ $doctor->nmc_number }}
                                    </span>
                                @endif
                            </div>

                            <!-- Social / Contact Media Icons -->
                            <div class="flex items-center justify-center gap-2 pt-4 sm:mt-auto" aria-label="Doctor social links">
                                @if ($doctor->facebook_url)
                                    <a href="{{ $doctor->facebook_url }}" target="_blank" rel="noopener noreferrer" 
                                       title="Facebook" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-[#013220] hover:text-white transition text-slate-600 flex items-center justify-center text-xs">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                @endif
                                @if ($doctor->linkedin_url)
                                    <a href="{{ $doctor->linkedin_url }}" target="_blank" rel="noopener noreferrer" 
                                       title="LinkedIn" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-[#013220] hover:text-white transition text-slate-600 flex items-center justify-center text-xs">
                                        <i class="fa-brands fa-linkedin-in"></i>
                                    </a>
                                @endif
                                @if ($doctor->twitter_url)
                                    <a href="{{ $doctor->twitter_url }}" target="_blank" rel="noopener noreferrer" 
                                       title="Twitter / X" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-[#013220] hover:text-white transition text-slate-600 flex items-center justify-center text-xs">
                                        <i class="fa-brands fa-twitter"></i>
                                    </a>
                                @endif
                                @if ($doctor->instagram_url)
                                    <a href="{{ $doctor->instagram_url }}" target="_blank" rel="noopener noreferrer" 
                                       title="Instagram" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-[#013220] hover:text-white transition text-slate-600 flex items-center justify-center text-xs">
                                        <i class="fa-brands fa-instagram"></i>
                                    </a>
                                @endif
                                @if ($doctor->email)
                                    <a href="mailto:{{ $doctor->email }}" title="Email Doctor" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-[#013220] hover:text-white transition text-slate-600 flex items-center justify-center text-xs">
                                        <i class="fa-solid fa-envelope"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Doctor Info Column -->
                        <div class="flex-1 space-y-2 text-center sm:text-left">
                            <div class="space-y-2.5">
                                <p class="inline-flex items-center gap-2 rounded-full bg-[#0A6438]/[0.08] px-3 py-1.5 text-[11px] font-bold uppercase tracking-[0.18em] text-[#0A6438]">
                                    <i class="fa-solid fa-user-doctor text-[10px]"></i>
                                    Specialist profile
                                </p>
                                <h1 class="font-['Prata',serif] text-3xl font-bold leading-[1.15] text-[#013220] sm:text-4xl lg:text-5xl">
                                    {{ $doctor->card_name }}
                                </h1>
                                <p class="text-base font-bold text-[#C9A227] sm:text-lg">
                                    {{ $doctor->specialty }}
                                </p>
                            </div>

                            <!-- Credentials & Council Registration -->
                            <div class="flex flex-wrap items-center justify-center gap-2.5 text-sm sm:justify-start">
                                @if ($doctor->qualification)
                                    <span class="inline-flex items-center gap-2 text-slate-700 font-semibold">
                                        <i class="fa-solid fa-graduation-cap text-[#C9A227]"></i>
                                        <span>{{ $doctor->qualification }}</span>
                                    </span>
                                @endif

                            </div>

                            <p class="mt-4 max-w-4xl text-base leading-[26px] text-[#527163] sm:text-lg">
                                {{ $doctor->bio }}
                            </p>

                            <!-- At-a-glance professional information -->
                            <div class="mt-4 grid grid-cols-1 gap-3 text-left text-sm sm:grid-cols-2">
                                <div class="rounded-2xl border border-emerald-100 bg-[#f4f8f6] p-4 space-y-1.5">
                                    <span class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wide text-slate-500">
                                        <i class="fa-solid fa-award text-amber-500"></i> Experience
                                    </span>
                                    <strong class="block text-lg text-[#013220]">{{ $doctor->experience_years ?? '10+ Years' }}</strong>
                                </div>
                                <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 space-y-1.5">
                                    <span class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wide text-slate-500">
                                        <i class="fa-regular fa-clock text-[#C9A227]"></i> Doctor Available Time
                                    </span>
                                    <strong class="block whitespace-pre-line text-sm leading-6 text-[#013220]">{{ $doctor->opd_schedule ?: 'Please contact reception for availability.' }}</strong>
                                </div>
                            </div>

                            <!-- Master Card Action Buttons -->
                            <div class="flex flex-wrap items-center justify-center gap-3 rounded-2xl border border-[#0A6438]/10 bg-[#0A6438]/[0.035] p-4 sm:justify-start">
                                <a href="{{ route('appointments.create') }}" @click.prevent="bookingModalOpen = true" :aria-expanded="bookingModalOpen.toString()" aria-controls="doctor-appointment-modal" class="flex items-center gap-2 rounded-full bg-[#0A6438] px-6 py-3.5 text-xs font-bold uppercase tracking-wider text-white shadow-md shadow-[#0A6438]/20 transition hover:bg-[#013220] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C9A227] focus-visible:ring-offset-2">
                                    <i class="fa-regular fa-calendar-check"></i>
                                    <span>Book an Appointment</span>
                                </a>

                                @if ($doctor->phone)
                                    <a href="tel:{{ $doctor->phone }}" class="flex items-center gap-2 rounded-full border border-slate-300 bg-white px-5 py-3.5 text-xs font-bold uppercase tracking-wider text-[#013220] transition hover:border-[#0A6438] hover:text-[#0A6438]">
                                        <i class="fa-solid fa-phone text-xs text-[#C9A227]"></i>
                                        <span>Call: {{ $doctor->phone }}</span>
                                    </a>
                                @endif
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <!-- LEFT COLUMN: Doctor details (8 Cols) -->
            <div class="lg:col-span-8 space-y-8">
                <!-- 2. IN-DEPTH BIOGRAPHY & CLINICAL APPROACH -->
                <div class="bg-white rounded-3xl p-6 sm:p-9 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow space-y-4">
                    <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                        <div>
                            <span class="text-[#C9A227] text-xs font-bold uppercase tracking-widest block mb-0.5">
                                - ABOUT THE DOCTOR -
                            </span>
                            <h2 class="text-xl sm:text-2xl font-['Prata',serif] text-[#013220]">
                                Professional Background & Clinical Excellence
                            </h2>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-[#C9A227] flex items-center justify-center text-base shrink-0">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                    </div>

                    <div class="text-base sm:text-[17px] text-[#4b5563] leading-relaxed space-y-4 pt-1">
                        @if ($doctor->biography)
                            @foreach (explode("\n", $doctor->biography) as $paragraph)
                                @if (trim($paragraph))
                                    <p>{{ trim($paragraph) }}</p>
                                @endif
                            @endforeach
                        @else
                            <p>{{ $doctor->bio }}</p>
                        @endif
                    </div>
                </div>

                <!-- 3. AREAS OF CLINICAL EXPERTISE & KEY PROCEDURES -->
                @if (!empty($doctor->expertise_areas) && is_array($doctor->expertise_areas))
                <div class="bg-white rounded-3xl p-6 sm:p-9 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow space-y-5">
                        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                            <div>
                                <span class="text-[#C9A227] text-xs font-bold uppercase tracking-widest block mb-0.5">
                                    - MEDICAL SCOPE -
                                </span>
                                <h2 class="text-xl sm:text-2xl font-['Prata',serif] text-[#013220]">
                                    Areas of Clinical Expertise & Procedures
                                </h2>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-rose-50 text-[#C9A227] flex items-center justify-center text-base shrink-0">
                                <i class="fa-solid fa-stethoscope"></i>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-1">
                            @foreach ($doctor->expertise_areas as $expertise)
                                <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-rose-200 hover:bg-emerald-50/30 transition">
                                    <div class="w-6 h-6 rounded-full bg-rose-50 text-[#C9A227] flex items-center justify-center text-xs shrink-0 mt-0.5 shadow-2xs">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <span class="text-sm sm:text-[15px] font-semibold text-[#013220]">
                                        {{ $expertise }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- 4. ACADEMIC QUALIFICATIONS & MEDICAL TRAINING -->
                @if (!empty($doctor->education_training) && is_array($doctor->education_training))
                    <div class="bg-white rounded-3xl p-6 sm:p-9 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow space-y-5">
                        <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                            <div>
                                <span class="text-[#C9A227] text-xs font-bold uppercase tracking-widest block mb-0.5">
                                    - CREDENTIALS -
                                </span>
                                <h2 class="text-xl sm:text-2xl font-['Prata',serif] text-[#013220]">
                                    Academic Qualifications & Medical Training
                                </h2>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-rose-50 text-[#C9A227] flex items-center justify-center text-base shrink-0">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                        </div>

                        <div class="space-y-3.5 pt-1">
                            @foreach ($doctor->education_training as $edu)
                                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/80 border border-slate-100 hover:border-slate-200 hover:bg-white transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <i class="fa-solid fa-certificate text-[#C9A227] text-xs"></i>
                                            <h3 class="font-bold text-sm sm:text-base text-[#013220]">{{ $edu['degree'] ?? '' }}</h3>
                                        </div>
                                        <p class="text-xs sm:text-sm text-slate-600 pl-5 font-medium">{{ $edu['institution'] ?? '' }}</p>
                                        @if (!empty($edu['notes']))
                                            <p class="pl-5 text-sm italic text-slate-500 sm:text-[15px]">{{ $edu['notes'] }}</p>
                                        @endif
                                    </div>
                                    @if (!empty($edu['year']))
                                        <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-xs font-bold text-slate-700 shrink-0 self-start sm:self-center shadow-2xs">
                                            {{ $edu['year'] }}
                                        </span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- WEEKLY OPD VISITING SCHEDULE TABLE -->
                <div class="bg-white rounded-3xl p-6 sm:p-9 border border-slate-200/80 shadow-sm hover:shadow-md transition-shadow space-y-4">
                    <div class="border-b border-slate-100 pb-3 flex items-center justify-between">
                        <div>
                            <span class="text-[#C9A227] text-xs font-bold uppercase tracking-widest block mb-0.5">
                                - CONSULTATION TIMINGS -
                            </span>
                            <h2 class="text-xl sm:text-2xl font-['Prata',serif] text-[#013220]">
                                OPD Schedule & Availability
                            </h2>
                        </div>
                        <div class="w-10 h-10 rounded-xl bg-rose-50 text-[#C9A227] flex items-center justify-center text-base shrink-0">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                    </div>

                    <div class="p-5 rounded-2xl bg-slate-50 border border-slate-100 space-y-3">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-calendar-days text-[#C9A227] text-base mt-0.5"></i>
                            <div class="space-y-1">
                                <h3 class="font-bold text-sm sm:text-base text-[#013220]">Clinic Visiting Hours</h3>
                                <div class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line font-medium">
                                    {{ $doctor->opd_schedule ?? "Monday - Saturday: 8:00 AM - 5:00 PM\nSunday: Special OPD" }}
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN: Emergency & Specialists Sidebar (4 Cols) -->
            <aside class="lg:col-span-4 space-y-6 sticky top-28">
                <!-- 1. Direct Emergency Hotline Card -->
                <div class="rounded-3xl p-6 bg-gradient-to-br from-[#0A6438] to-[#013220] text-white shadow-md space-y-3 relative overflow-hidden">
                    <div class="absolute -right-6 -bottom-6 text-white/10 text-8xl pointer-events-none">
                        <i class="fa-solid fa-phone-volume"></i>
                    </div>

                    <div class="relative z-10 space-y-1.5">
                        <h4 class="font-['Prata',serif] text-xl font-bold">Urgent Medical Inquiry?</h4>
                        <p class="text-xs text-rose-100 leading-relaxed">
                            Need immediate emergency consultation in Bhairahawa?
                        </p>
                    </div>

                    <div class="relative z-10 pt-2 space-y-1.5">
                        <a href="tel:{{ $doctor->emergency_contact ?: '+977071591486' }}" class="w-full py-3 px-4 rounded-2xl bg-white text-[#C9A227] hover:bg-slate-100 transition font-bold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-xs">
                            <i class="fa-solid fa-phone text-xs"></i>
                            <span>{{ $doctor->emergency_contact ?: '+977-071-591486' }}</span>
                        </a>
                    </div>
                </div>

                <!-- 2. Other Specialist Doctors Widget -->
                @if ($relatedDoctors->isNotEmpty())
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm space-y-4">
                        <h3 class="font-['Prata',serif] font-bold text-lg text-[#013220] pb-3 border-b border-slate-100 flex items-center justify-between">
                            <span>Other Specialists</span>
                            <i class="fa-solid fa-user-doctor text-xs text-[#C9A227]"></i>
                        </h3>

                        <div class="space-y-3">
                            @foreach ($relatedDoctors as $otherDoctor)
                                <a href="{{ route('doctors.show', $otherDoctor->slug) }}" class="flex items-center gap-3 p-3 rounded-2xl bg-slate-50 hover:bg-emerald-50/50 border border-slate-100 hover:border-rose-200 transition group">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden shrink-0 border border-slate-200 bg-white">
                                        <img src="{{ $otherDoctor->profile_image_url }}" alt="{{ $otherDoctor->name }}" class="w-full h-full object-cover object-top">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h4 class="font-bold text-xs sm:text-sm text-[#013220] group-hover:text-[#0A6438] transition truncate">
                                            {{ $otherDoctor->name }}
                                        </h4>
                                        <p class="text-xs text-[#C9A227] truncate font-medium">{{ $otherDoctor->specialty }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ $otherDoctor->qualification }}</p>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-xs text-slate-400 group-hover:text-[#0A6438] transition"></i>
                                </a>
                            @endforeach
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('doctors.index') }}" class="w-full py-2.5 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#013220] text-xs font-bold uppercase tracking-wider text-center block transition">
                                View All Doctors Directory &rarr;
                            </a>
                        </div>
                    </div>
                @endif

            </aside>

        </div>
    </div>

    <!-- Doctor-specific appointment modal -->
    <div
        id="doctor-appointment-modal"
        x-cloak
        x-show="bookingModalOpen"
        x-transition.opacity
        class="fixed inset-0 z-[100] flex items-start justify-center overflow-y-auto bg-slate-950/60 px-4 py-6 sm:items-center sm:py-10"
        role="dialog"
        aria-modal="true"
        aria-labelledby="doctor-appointment-modal-title"
        @click.self="bookingModalOpen = false"
    >
        <div x-show="bookingModalOpen" x-transition.scale.origin.center class="relative w-full max-w-4xl rounded-3xl bg-white p-5 shadow-2xl sm:p-8">
            <div class="mb-6 flex items-start justify-between gap-4 border-b border-slate-100 pb-5">
                <div>
                    <span class="block text-[11px] font-bold uppercase tracking-[0.2em] text-[#C9A227]">Appointment request</span>
                    <h2 id="doctor-appointment-modal-title" class="mt-1 font-['Prata',serif] text-2xl text-[#013220] sm:text-3xl">Book with {{ $doctor->name }}</h2>
                    <p class="mt-2 text-base leading-7 text-[#527163]">Choose your preferred date and time. Our reception team will confirm your appointment by phone.</p>
                </div>
                <button type="button" @click="bookingModalOpen = false" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-[#013220] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A6438]" aria-label="Close appointment form">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <livewire:appointment-booking :doctor-id="$doctor->id" :service-id="$doctor->service_id" :lock-doctor="true" :lock-service="true" />
        </div>
    </div>
</section>
@endsection
