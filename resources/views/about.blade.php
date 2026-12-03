@extends('layouts.app')

@section('title', 'About Us | Lumbini Health Care Center, Bhairahawa')
@section('meta_description', 'Learn about Lumbini Health Care Center, our clinical mission, experienced specialists, and patient-first care in Bhairahawa.')
@section('canonical_url', route('about'))

@section('content')
@php
    $heroImage = asset('images/page-header.png');
    $aboutImage = $homepageHero?->about_image_url ?? $featuredDoctor?->profile_image_url ?? 'https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=900&q=85';
    $aboutImageAlt = $homepageHero?->about_image_alt ?? $featuredDoctor?->name ?? 'Lumbini Health Care Center doctor';
    $aboutTitle = $homepageHero?->about_title ?? 'Care You Can Trust, Close to Home';
    $aboutDescription = $homepageHero?->about_description ?? 'Lumbini Health Care Center brings together experienced specialists, modern diagnostics, and thoughtful support so every patient receives clear, compassionate care.';
    $aboutAccordionItems = [
        ['title' => 'Our Mission', 'content' => 'To provide accessible, reliable and compassionate healthcare through skilled clinicians, clear communication, and patient-focused service.'],
        ['title' => 'Our Vision', 'content' => 'To be Bhairahawa’s trusted care center for families seeking modern diagnostics, specialist consultation and responsive medical support.'],
        ['title' => 'Our Values', 'content' => 'Clinical integrity, respect, safety, teamwork and continuous improvement guide every patient interaction.'],
    ];
@endphp

<section class="relative isolate overflow-hidden bg-[#223645] h-[355px] sm:h-[420px] flex items-center" aria-labelledby="about-page-title">
    <img src="{{ $heroImage }}" alt="Lumbini Health Care Center" class="absolute inset-0 h-full w-full object-cover object-top" fetchpriority="high">
    <div class="absolute inset-0 bg-[#223645]/70"></div>
    <div class="relative z-10 max-w-7xl mx-auto w-full px-5 sm:px-6 lg:px-8 py-12 flex flex-col gap-8 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 id="about-page-title" class="font-['Prata',serif] text-5xl sm:text-6xl text-white leading-tight">About Us</h1>
        </div>
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 self-start sm:self-auto bg-white/10 px-4 py-3 text-sm text-white/90 backdrop-blur-sm">
            <a href="{{ route('home') }}" class="hover:text-[#f2225b] transition"><i class="fa-solid fa-house text-xs mr-1.5"></i>Home</a>
            <span class="text-white/40">|</span>
            <span class="text-[#f2225b]">About Us</span>
        </nav>
    </div>
</section>

<section class="relative isolate overflow-hidden bg-white py-20 sm:py-28 lg:py-32">
    <div class="absolute inset-y-0 left-0 w-full lg:w-[27%] bg-[#edf4f8]"></div>
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-[.72fr_1.28fr] gap-12 lg:gap-20 items-center">
        <div class="relative mx-auto w-full max-w-md">
            <div class="absolute -left-2 -top-2 h-full w-full bg-white ring-1 ring-slate-200 shadow-lg"></div>
            <img src="{{ $aboutImage }}" alt="{{ $aboutImageAlt }}" class="relative w-full aspect-[.73/1] object-cover shadow-xl" loading="lazy" decoding="async">
        </div>
        <div class="max-w-2xl" x-data="{ open: null }">
            <p class="text-[#b10303] font-bold tracking-[0.16em] text-xs uppercase mb-4">// What we do</p>
            <h2 class="font-['Prata',serif] text-3xl sm:text-4xl lg:text-[52px] text-[#223645] leading-tight">{{ $aboutTitle }}</h2>
            <p class="mt-6 text-[#647589] leading-8 text-base sm:text-lg">{{ $aboutDescription }}</p>

            <div class="mt-9 divide-y divide-slate-200 border-y border-slate-200">
                @foreach ($aboutAccordionItems as $index => $item)
                    <div class="py-5">
                        <button type="button" class="w-full flex items-center justify-between gap-6 text-left font-['Prata',serif] text-xl text-[#223645]" @click="open === {{ $index }} ? open = null : open = {{ $index }}" :aria-expanded="open === {{ $index }}">
                            <span>{{ $item['title'] }}</span>
                            <span class="h-7 w-7 shrink-0 rounded-full border border-[#223645] flex items-center justify-center text-sm" x-text="open === {{ $index }} ? '−' : '+'"></span>
                        </button>
                        <p x-cloak x-show="open === {{ $index }}" x-transition class="pt-4 pr-10 text-[#647589] leading-7">{{ $item['content'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="bg-[#b10303] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-2 lg:grid-cols-4 divide-x divide-white/25">
        @foreach ([['fa-regular fa-user','3215','Clients'], ['fa-solid fa-door-open','152','Hospital Rooms'], ['fa-regular fa-heart','30','Years of Experience'], ['fa-regular fa-thumbs-up','130','Qualified Staffs']] as [$icon, $value, $label])
            <div class="px-5 py-14 sm:py-16 text-center">
                <i class="{{ $icon }} text-3xl text-white/90"></i>
                <p class="font-['Prata',serif] text-4xl sm:text-6xl mt-4">{{ $value }}</p>
                <p class="text-sm sm:text-base mt-2 text-white/85">{{ $label }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="py-20 sm:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-12">
            <div class="max-w-2xl">
                <p class="text-[#b10303] font-bold tracking-[0.16em] text-xs uppercase mb-4">// Meet our experienced team</p>
                <h2 class="font-['Prata',serif] text-3xl sm:text-4xl lg:text-5xl text-[#223645] leading-tight">Our Dedicated Doctors Team</h2>
                <p class="mt-5 text-[#647589] leading-7">Our clinicians combine specialist knowledge with warm, respectful care for every patient and family.</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-[#223645] text-[#223645] hover:bg-[#223645] hover:text-white transition font-bold text-sm whitespace-nowrap">View all doctors <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse ($doctors as $doctor)
                <article class="group relative bg-white">
                    <a href="{{ $doctor->slug ? route('doctors.show', $doctor->slug) : route('doctors.index') }}" class="block overflow-hidden aspect-[1.1/1] bg-slate-100">
                        <img src="{{ $doctor->profile_image_url }}" alt="{{ $doctor->name }}" loading="lazy" decoding="async" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
                    </a>
                    <a href="{{ $doctor->slug ? route('doctors.show', $doctor->slug) : route('doctors.index') }}" aria-label="View {{ $doctor->name }}" class="absolute right-5 top-[calc(100%-106px)] h-12 w-12 bg-[#b10303] text-white flex items-center justify-center text-xl hover:bg-[#223645] transition">+</a>
                    <div class="relative mx-7 -mt-14 bg-white p-6 text-center shadow-xl shadow-slate-900/10">
                        <p class="text-sm text-[#647589]">{{ $doctor->specialty }}</p>
                        <h3 class="font-['Prata',serif] mt-2 text-xl text-[#223645]">{{ $doctor->name }}</h3>
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-xl bg-slate-50 p-8 text-center text-[#647589]">Our doctor profiles will be available shortly.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="bg-white pt-8 sm:pt-14 text-white overflow-hidden">
    <div class="grid lg:grid-cols-[.42fr_.58fr] max-w-[1440px] mx-auto">
        <div class="bg-[#b10303] px-7 sm:px-14 py-14 sm:py-20">
            <p class="font-bold tracking-[0.16em] text-xs uppercase text-white/80">Patients</p>
            <h2 class="font-['Prata',serif] text-4xl sm:text-5xl leading-tight mt-4">Happy with<br>our care</h2>
            <p class="mt-6 leading-7 text-white/85 max-w-sm">Every consultation matters. We listen closely and help patients make informed decisions about their health.</p>
            <a href="{{ route('home') }}#testimonials" class="mt-8 inline-flex items-center gap-2 font-bold hover:gap-3 transition-all">More patient stories <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="bg-[#223645] px-7 sm:px-14 py-14 sm:py-20 flex items-center">
            <div class="max-w-3xl w-full">
                <div class="flex items-center gap-4 mb-7">
                    @if ($testimonial?->avatar_url)<img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->patient_name }}" class="w-14 h-14 rounded-full object-cover">@endif
                    <div><p class="font-['Prata',serif] text-xl">{{ $testimonial?->patient_name ?? 'Our valued patients' }}</p><p class="text-white/60 text-sm">{{ $testimonial?->patient_role ?? 'Patient' }}</p></div>
                </div>
                <blockquote class="border-l-4 border-[#b10303] pl-6 text-xl sm:text-2xl leading-9 text-white/90 italic">“{{ $testimonial?->review ?? 'The doctors and staff made us feel heard, informed, and cared for throughout our visit.' }}”</blockquote>
                <div class="mt-6 text-amber-300 tracking-widest"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            </div>
        </div>
    </div>
</section>

@endsection
