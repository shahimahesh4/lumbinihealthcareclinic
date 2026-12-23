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
    $aboutParagraphs = array_filter(preg_split('/\r?\n\s*\r?\n/', trim($aboutDescription)));
    $aboutAccordionItems = [
        ['title' => 'Our Mission', 'content' => 'To provide accessible, reliable and compassionate healthcare through skilled clinicians, clear communication, and patient-focused service.'],
        ['title' => 'Our Vision', 'content' => 'To be Bhairahawa’s trusted care center for families seeking modern diagnostics, specialist consultation and responsive medical support.'],
        ['title' => 'Our Values', 'content' => 'Clinical integrity, respect, safety, teamwork and continuous improvement guide every patient interaction.'],
    ];
@endphp

<section class="relative isolate overflow-hidden bg-[#013220] h-[355px] sm:h-[420px] flex items-center" aria-labelledby="about-page-title">
    <img src="{{ $heroImage }}" alt="Lumbini Health Care Center" class="absolute inset-0 h-full w-full object-cover object-top" fetchpriority="high">
    <div class="absolute inset-0 bg-[#013220]/70"></div>
    <div class="relative z-10 max-w-7xl mx-auto w-full px-5 sm:px-6 lg:px-8 py-12 flex flex-col gap-8 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 id="about-page-title" class="font-['Prata',serif] text-5xl sm:text-6xl text-white leading-tight">About Us</h1>
        </div>
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 self-start sm:self-auto bg-white/10 px-4 py-3 text-sm text-white/90 backdrop-blur-sm">
            <a href="{{ route('home') }}" class="hover:text-[#0A6438] transition"><i class="fa-solid fa-house text-xs mr-1.5"></i>Home</a>
            <span class="text-white/40">|</span>
            <span class="text-[#C9A227]">About Us</span>
        </nav>
    </div>
</section>

<section class="bg-white py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-6">
                <p class="text-xs font-bold uppercase tracking-widest text-[#C9A227]">- About us -</p>
                <h2 class="font-['Prata',serif] text-3xl leading-snug text-[#013220] sm:text-4xl lg:text-[42px]">{{ $aboutTitle }}</h2>
                <div class="space-y-4 text-base leading-relaxed text-[#527163] sm:text-lg">
                    @foreach ($aboutParagraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-2xl border-4 border-white bg-slate-100 shadow-2xl">
                    <img src="{{ $aboutImage }}" alt="{{ $aboutImageAlt }}" class="h-[340px] w-full object-cover transition duration-700 hover:scale-105 sm:h-[440px]" loading="lazy" decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-16 sm:py-20" aria-labelledby="purpose-title">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <p class="text-[#C9A227] font-bold tracking-[0.16em] text-xs uppercase">Our purpose</p>
            <h2 id="purpose-title" class="mt-3 font-['Prata',serif] text-3xl leading-tight text-[#013220] sm:text-4xl">What guides our care</h2>
        </div>

        <div class="mt-9 grid gap-5 md:grid-cols-3">
            @foreach ($aboutAccordionItems as $index => $item)
                <article class="rounded-2xl border border-slate-200 bg-[#FCFDFD] p-6 sm:p-7 {{ $index === 0 ? 'md:bg-[#EDF6F1] md:border-[#CBE8D9]' : '' }}">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl {{ $index === 0 ? 'bg-[#0A6438] text-white' : 'bg-[#FFF8E8] text-[#C9A227]' }} text-lg">
                        <i class="fa-solid {{ $index === 0 ? 'fa-bullseye' : ($index === 1 ? 'fa-eye' : 'fa-heart') }}"></i>
                    </span>
                    <h3 class="mt-5 font-['Prata',serif] text-2xl text-[#013220]">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-[#527163] sm:text-base">{{ $item['content'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-[#0A6438] text-white">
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
                <p class="text-[#C9A227] font-bold tracking-[0.16em] text-xs uppercase mb-4">// Meet our experienced team</p>
                <h2 class="font-['Prata',serif] text-3xl sm:text-4xl lg:text-5xl text-[#013220] leading-tight">Our Dedicated Doctors Team</h2>
                <p class="mt-5 text-[#527163] leading-7">Our clinicians combine specialist knowledge with warm, respectful care for every patient and family.</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-[#013220] text-[#013220] hover:bg-[#013220] hover:text-white transition font-bold text-sm whitespace-nowrap">View all doctors <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse ($doctors as $doctor)
                <article class="group relative bg-white">
                    <div class="block overflow-hidden aspect-[1.1/1] bg-slate-100">
                        <img src="{{ $doctor->profile_image_url }}" alt="{{ $doctor->name }}" loading="lazy" decoding="async" class="w-full h-full object-cover object-top group-hover:scale-105 transition duration-500">
                    </div>
                    <div class="relative mx-7 -mt-14 bg-white p-6 text-center shadow-xl shadow-slate-900/10">
                        <p class="text-sm text-[#527163]">{{ $doctor->specialty }}</p>
                        <h3 class="font-['Prata',serif] mt-2 text-xl text-[#013220]">{{ $doctor->name }}</h3>
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-xl bg-slate-50 p-8 text-center text-[#527163]">Our doctor profiles will be available shortly.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="bg-white pt-8 sm:pt-14 text-white overflow-hidden">
    <div class="grid lg:grid-cols-[.42fr_.58fr] max-w-[1440px] mx-auto">
        <div class="bg-[#0A6438] px-7 sm:px-14 py-14 sm:py-20">
            <p class="font-bold tracking-[0.16em] text-xs uppercase text-white/80">Patients</p>
            <h2 class="font-['Prata',serif] text-4xl sm:text-5xl leading-tight mt-4">Happy with<br>our care</h2>
            <p class="mt-6 leading-7 text-white/85 max-w-sm">Every consultation matters. We listen closely and help patients make informed decisions about their health.</p>
            <a href="{{ route('home') }}#testimonials" class="mt-8 inline-flex items-center gap-2 font-bold hover:gap-3 transition-all">More patient stories <i class="fa-solid fa-arrow-right"></i></a>
        </div>
        <div class="bg-[#013220] px-7 sm:px-14 py-14 sm:py-20 flex items-center">
            <div class="max-w-3xl w-full">
                <div class="flex items-center gap-4 mb-7">
                    @if ($testimonial?->avatar_url)<img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->patient_name }}" class="w-14 h-14 rounded-full object-cover">@endif
                    <div><p class="font-['Prata',serif] text-xl">{{ $testimonial?->patient_name ?? 'Our valued patients' }}</p><p class="text-white/60 text-sm">{{ $testimonial?->patient_role ?? 'Patient' }}</p></div>
                </div>
                <blockquote class="border-l-4 border-[#C9A227] pl-6 text-xl sm:text-2xl leading-9 text-white/90 italic">“{{ $testimonial?->review ?? 'The doctors and staff made us feel heard, informed, and cared for throughout our visit.' }}”</blockquote>
                <div class="mt-6 text-amber-300 tracking-widest"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i></div>
            </div>
        </div>
    </div>
</section>

@endsection
