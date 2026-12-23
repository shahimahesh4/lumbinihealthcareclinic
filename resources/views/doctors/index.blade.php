@extends('layouts.app')

@section('title', 'Specialist Doctors & Medical Consultants | Lumbini Health Care Center, Bhairahawa')
@section('meta_description', 'Meet senior gynecologists, pediatricians, consultant physicians, orthopedic surgeons, and radiologists at Lumbini Health Care Center, Bhairahawa. Book appointment online.')
@section('meta_keywords', 'doctors in bhairahawa, specialist doctor butwal, gynecologist rupandehi, pediatrician nepal, orthopedic doctor bhairahawa, physician appointment')
@section('canonical_url', route('doctors.index'))
@section('og_title', 'Specialist Doctors & Medical Consultants | Lumbini Health Care Center')
@section('og_description', 'Certified senior doctors & clinicians in Bhairahawa. Compassionate outpatient consultations with 24/7 emergency support.')
@section('og_image', asset('images/logo.jpg'))

@section('schema_json')
<script type="application/ld+json">
{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) !!}
</script>
@endsection

@section('content')
<!-- ============================================================ -->
<!-- 1. HERO BANNER SECTION (Brivona Dark Navy Charcoal Theme)     -->
<!-- ============================================================ -->
<section class="relative bg-gradient-to-r from-[#013220] via-[#013220] to-[#013220] py-16 sm:py-24 text-white overflow-hidden">
    <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center">
    <div class="absolute inset-0 bg-[#013220]/80"></div>
    <div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#0A6438_1px,transparent_1px)] [background-size:16px_16px]"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Breadcrumb Nav -->
        <nav class="flex items-center gap-2 text-xs font-medium text-slate-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-white transition flex items-center gap-1.5">
                <i class="fa-solid fa-house text-[10px]"></i>
                <span>Home</span>
            </a>
            <i class="fa-solid fa-chevron-right text-[9px] text-slate-600"></i>
            <span class="text-[#C9A227]">Specialist Doctors</span>
        </nav>

        <div class="max-w-3xl">
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-['Prata',serif] text-white leading-tight">
                Our Specialist Doctors & Medical Consultants
            </h1>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- 3. DOCTORS DIRECTORY GRID                                    -->
<!-- ============================================================ -->
<section class="py-16 sm:py-20 bg-slate-50/70" x-data="{ bookingModal: null }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if ($doctors->isEmpty())
            <div class="text-center py-16 bg-white rounded-3xl border border-slate-200 p-8 max-w-xl mx-auto space-y-4 shadow-sm">
                <div class="w-16 h-16 rounded-full bg-rose-50 text-[#C9A227] flex items-center justify-center text-2xl mx-auto">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <h3 class="font-['Prata',serif] text-2xl font-bold text-[#013220]">No Doctors Found</h3>
                <p class="text-slate-500 text-sm">We couldn't find any doctors matching your selected criteria. Please try resetting your search or filter.</p>
                <a href="{{ route('doctors.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#0A6438] text-white text-xs font-bold uppercase tracking-wider hover:bg-[#013220] transition shadow-sm">
                    View All Doctors
                </a>
            </div>
        @else
            @php
                $doctorGridClass = match ($doctors->count()) {
                    1 => 'max-w-md grid-cols-1',
                    2 => 'max-w-6xl grid-cols-1 md:grid-cols-2',
                    default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
                };
            @endphp
            <div class="grid {{ $doctorGridClass }} mx-auto gap-8">
                @foreach ($doctors as $doctor)
                    <div class="bg-white rounded-3xl overflow-hidden border border-slate-200/90 hover:border-[#0A6438]/40 hover:shadow-xl transition-all duration-300 flex flex-col group">
                        
                        <!-- Top Image Banner -->
                        <div class="relative h-80 sm:h-96 overflow-hidden bg-slate-100">
                            <img src="{{ $doctor->profile_image_url }}" 
                                 alt="{{ $doctor->name }}" 
                                 class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
                            
                            <!-- NMC Registration Number Badge -->
                            @if ($doctor->nmc_number)
                                <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-md px-2.5 py-1 rounded-lg text-[11px] font-semibold text-slate-700 shadow-sm border border-slate-200">
                                    <i class="fa-solid fa-shield-halved text-[#C9A227] mr-1"></i> NMC No: {{ $doctor->nmc_number }}
                                </div>
                            @endif
                        </div>

                        <!-- Card Body Content -->
                        <div class="flex flex-1 flex-col p-5 sm:p-6">
                            <div class="space-y-1.5 text-center">
                                <h2 class="font-['Prata',serif] text-2xl font-bold leading-snug text-[#013220] transition group-hover:text-[#0A6438] sm:text-3xl">
                                    <a href="{{ route('doctors.show', $doctor->slug) }}">
                                        {{ $doctor->card_name }}
                                    </a>
                                </h2>

                                <p class="text-sm font-bold text-[#C9A227] sm:text-[15px]">
                                    {{ $doctor->specialty }}
                                </p>

                            </div>

                            <!-- OPD Schedule Info -->
                            <div class="mt-3 text-sm text-slate-600">
                                @if ($doctor->opd_schedule)
                                    <div class="flex items-start justify-center gap-2 text-center">
                                        <i class="fa-regular fa-clock mt-0.5 shrink-0 text-[#C9A227]"></i>
                                        <div class="min-w-0 text-center">
                                            <span class="block truncate font-medium text-[#527163]">{{ explode("\n", $doctor->opd_schedule)[0] }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2 text-xs text-slate-500">
                                        <i class="fa-regular fa-clock text-[#C9A227]"></i>
                                        <span>Contact reception for availability.</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Action Buttons -->
                            <div class="mt-3 grid grid-cols-2 gap-3">
                                <a href="{{ route('doctors.show', $doctor->slug) }}" 
                                   class="flex items-center justify-center gap-1.5 rounded-xl bg-slate-100 px-3 py-3 text-center text-xs font-bold uppercase tracking-wider text-[#013220] transition hover:bg-slate-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A6438] focus-visible:ring-offset-2">
                                    <span>Profile</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>

                                <button type="button" @click="bookingModal = {{ $doctor->id }}"
                                   class="flex items-center justify-center gap-1.5 rounded-xl bg-[#0A6438] px-3 py-3 text-center text-xs font-bold uppercase tracking-wider text-white shadow-xs transition hover:bg-[#013220] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C9A227] focus-visible:ring-offset-2">
                                    <i class="fa-regular fa-calendar-check text-[11px]"></i>
                                    <span>Book an Appointment</span>
                                </button>
                            </div>

                        </div>

                    </div>
                @endforeach
            </div>

            @foreach ($doctors as $doctor)
                <div x-cloak x-show="bookingModal === {{ $doctor->id }}" x-transition.opacity
                    @keydown.escape.window="bookingModal = null"
                    class="fixed inset-0 z-[100] flex items-start justify-center overflow-y-auto bg-slate-950/60 p-4 py-8 sm:items-center sm:p-6"
                    role="dialog" aria-modal="true" aria-labelledby="doctor-appointment-title-{{ $doctor->id }}">
                    <div @click.outside="bookingModal = null" class="w-full max-w-4xl overflow-hidden rounded-3xl bg-white shadow-2xl">
                        <div class="flex items-start justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-8">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#C9A227]">Appointment request</p>
                                <h2 id="doctor-appointment-title-{{ $doctor->id }}" class="mt-1 font-['Prata',serif] text-2xl text-[#013220] sm:text-3xl">Book with {{ $doctor->name }}</h2>
                            </div>
                            <button type="button" @click="bookingModal = null" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition hover:bg-slate-200 hover:text-[#013220] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#0A6438]" aria-label="Close appointment form">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <div class="px-5 py-6 sm:px-8 sm:py-8">
                            <livewire:appointment-booking :doctor-id="$doctor->id" :service-id="$doctor->service_id" :lock-doctor="true" :lock-service="true" :key="'directory-booking-'.$doctor->id" />
                        </div>
                    </div>
                </div>
            @endforeach
        @endif

    </div>
</section>

<!-- ============================================================ -->
<!-- 4. WHY CONSULT OUR SPECIALISTS                               -->
<!-- ============================================================ -->
<section class="py-16 bg-white border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
            <span class="text-xs sm:text-sm font-bold uppercase tracking-widest text-[#C9A227] block">
                - CLINICAL QUALITY -
            </span>
            <h2 class="text-3xl sm:text-4xl font-['Prata',serif] text-[#013220]">
                Why Patients Trust Our Medical Team
            </h2>
            <p class="text-base sm:text-lg text-[#527163]">
                High standards of clinical ethics, verified NMC medical credentials, and integrated diagnostic backing.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-rose-200 transition space-y-3">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-[#C9A227] flex items-center justify-center text-xl">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <h3 class="font-['Prata',serif] font-bold text-lg text-[#013220]">Senior Consultants</h3>
                <p class="text-xs sm:text-sm text-[#527163] leading-relaxed">
                    All physicians hold recognized MD/MS post-graduate degrees with verified registration in Nepal Medical Council.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-rose-200 transition space-y-3">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-[#C9A227] flex items-center justify-center text-xl">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h3 class="font-['Prata',serif] font-bold text-lg text-[#013220]">Minimal Waiting Time</h3>
                <p class="text-xs sm:text-sm text-[#527163] leading-relaxed">
                    Our digital appointment system reserves your doctor consultation slot in advance to avoid long OPD queues.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-rose-200 transition space-y-3">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-[#C9A227] flex items-center justify-center text-xl">
                    <i class="fa-solid fa-microscope"></i>
                </div>
                <h3 class="font-['Prata',serif] font-bold text-lg text-[#013220]">Integrated Diagnostic Wing</h3>
                <p class="text-xs sm:text-sm text-[#527163] leading-relaxed">
                    Ultrasound (USG), automated pathology testing, and digital ECG available under the same roof for instant reporting.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-100 hover:border-rose-200 transition space-y-3">
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-[#C9A227] flex items-center justify-center text-xl">
                    <i class="fa-solid fa-truck-medical"></i>
                </div>
                <h3 class="font-['Prata',serif] font-bold text-lg text-[#013220]">24/7 Emergency Support</h3>
                <p class="text-xs sm:text-sm text-[#527163] leading-relaxed">
                    Our emergency triage desk and in-house round-the-clock pharmacy are ready 365 days a year for sudden medical needs.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- 5. URGENT CONSULTATION CALLOUT BANNER                        -->
<!-- ============================================================ -->
<section class="py-14 bg-gradient-to-r from-[#013220] to-[#013220] text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="space-y-2 text-center md:text-left">
                <span class="text-[#C9A227] text-xs font-bold uppercase tracking-widest">Immediate Assistance</span>
                <h2 class="text-2xl sm:text-3xl font-['Prata',serif]">Need Urgent Medical Advice or Bed Admission?</h2>
                <p class="text-slate-300 text-sm sm:text-base">Our helpline connects you directly to our clinical triage station in Bhairahawa.</p>
            </div>
            <div class="flex items-center gap-4 shrink-0">
                <a href="tel:+977071591486" class="px-6 py-3.5 rounded-full bg-[#0A6438] hover:bg-[#013220] text-white text-xs sm:text-sm font-bold uppercase tracking-wider transition shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-phone text-xs"></i>
                    <span>+977-071-591486</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
