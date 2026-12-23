@extends('layouts.app')

@section('title', ($aboutPage->seo_title ?: $aboutPage->title) . ' | Lumbini Health Care Center')
@section('meta_description', $aboutPage->meta_description ?: $aboutPage->excerpt)

@section('content')
@php
    $aboutImage = $homepageHero?->about_image_url
        ?? ($aboutPage->featured_image ? Storage::disk('public')->url($aboutPage->featured_image) : $doctors->first()?->profile_image_url ?? asset('images/logo.jpg'));
    $aboutSectionTitle = $homepageHero?->about_title ?? $aboutPage->excerpt ?? $aboutPage->title;
    $aboutContent = preg_replace('/<\/p>\s*<p[^>]*>/', "\n\n", $aboutPage->content ?? '');
    $aboutSectionDescription = trim(strip_tags($aboutContent)) ?: ($homepageHero?->about_description ?? '');
    $aboutSectionParagraphs = array_filter(preg_split('/\r?\n\s*\r?\n/', $aboutSectionDescription));
    $accordionItems = collect($aboutPage->accordion_items ?? [])->filter(fn ($item) => filled($item['title'] ?? null) && filled($item['content'] ?? null))->values();
    $statistics = collect($siteSetting?->homepage_statistics ?: [
        ['value' => '25k+', 'label' => 'Happy Patients', 'icon' => 'hospital-user'],
        ['value' => '920+', 'label' => 'Safe Deliveries', 'icon' => 'heart'],
        ['value' => '850+', 'label' => 'Emergency Care', 'icon' => 'stethoscope'],
        ['value' => '620+', 'label' => 'Specialist Staff', 'icon' => 'user-doctor'],
    ])->filter(fn ($item) => filled($item['value'] ?? null) && filled($item['label'] ?? null))->take(4)->values();
@endphp

<section class="relative isolate overflow-hidden bg-[#013220] h-[355px] sm:h-[420px] flex items-center" aria-labelledby="about-page-title">
    <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-top">
    <div class="absolute inset-0 bg-[#013220]/70"></div>
    <div class="relative z-10 max-w-7xl mx-auto w-full px-5 sm:px-6 lg:px-8 py-12 flex flex-col gap-8 sm:flex-row sm:items-center sm:justify-between">
        <h1 id="about-page-title" class="font-['Prata',serif] text-5xl sm:text-6xl text-white leading-tight">{{ $aboutPage->title }}</h1>
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 self-start sm:self-auto bg-white/10 px-4 py-3 text-sm text-white/90 backdrop-blur-sm">
            <a href="{{ route('home') }}" class="hover:text-white transition"><i class="fa-solid fa-house text-xs mr-1.5"></i>Home</a>
            <span class="text-white/40">|</span>
            <span class="text-rose-200">{{ $aboutPage->title }}</span>
        </nav>
    </div>
</section>

<section class="bg-white py-16 sm:py-24">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div class="space-y-6 lg:col-span-6">
                <p class="text-xs font-bold uppercase tracking-widest text-[#C9A227]">{{ $homepageHero?->about_eyebrow ?? '- ABOUT US -' }}</p>
                <h2 class="font-['Prata',serif] text-3xl leading-snug text-[#013220] sm:text-4xl lg:text-[42px]">{{ $aboutSectionTitle }}</h2>
                @if (filled($aboutSectionDescription))
                    <div class="space-y-4 text-base leading-relaxed text-[#527163] sm:text-lg">
                        @foreach ($aboutSectionParagraphs as $paragraph)
                            <p>{{ $paragraph }}</p>
                        @endforeach
                    </div>
                @endif

            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-2xl border-4 border-white bg-slate-100 shadow-2xl">
                    <img src="{{ $aboutImage }}" alt="{{ $aboutPage->title }}" class="h-[340px] w-full object-cover transition duration-700 hover:scale-105 sm:h-[440px]" loading="lazy" decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

@if ($accordionItems->isNotEmpty())
<section class="bg-[#F8FAFC] py-16 sm:py-20" aria-labelledby="about-purpose-title">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-[#C9A227]">Our purpose</p>
        <h2 id="about-purpose-title" class="mt-3 font-['Prata',serif] text-3xl text-[#013220] sm:text-4xl">What guides our care</h2>
        <div class="mt-9 grid gap-5 md:grid-cols-3">
            @foreach ($accordionItems as $index => $item)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 {{ $index === 0 ? 'md:border-[#CBE8D9] md:bg-[#EDF6F1]' : '' }}">
                    <h3 class="font-['Prata',serif] text-2xl text-[#013220]">{{ $item['title'] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-[#527163] sm:text-base">{{ $item['content'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($statistics->isNotEmpty())
<section class="bg-[#0A6438] py-12 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 gap-8 text-center divide-y divide-white/20 lg:grid-cols-4 lg:divide-x lg:divide-y-0">
        @foreach ($statistics as $statistic)
            <div class="pt-4 lg:pt-0">
                <div class="mb-1 flex items-center justify-center gap-2 font-['Prata',serif] text-3xl font-bold sm:text-4xl">
                    <i class="fa-solid fa-{{ $statistic['icon'] ?? 'heart' }} text-2xl opacity-90"></i>
                    <span>{{ $statistic['value'] }}</span>
                </div>
                <p class="text-xs font-semibold uppercase tracking-widest opacity-90">{{ $statistic['label'] }}</p>
            </div>
        @endforeach
    </div>
    </div>
</section>
@endif

@if ($doctors->isNotEmpty())
<section class="bg-[#F8FAFC] py-20 sm:py-24" aria-labelledby="about-doctors-title">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="mb-12 text-center max-w-3xl mx-auto">
            <p class="text-[#C9A227] font-bold tracking-[0.16em] text-xs uppercase">// Our specialists</p>
            <h2 id="about-doctors-title" class="mt-4 font-['Prata',serif] text-3xl sm:text-4xl lg:text-5xl text-[#013220]">Meet Our Medical Team</h2>
            <p class="mt-5 text-[#527163] leading-7">Experienced clinicians providing thoughtful, personalised care for every patient and family.</p>
        </div>

        <div class="mx-auto grid max-w-5xl gap-7 md:grid-cols-2">
            @foreach ($doctors as $doctor)
                <article class="group overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-300/50">
                    <div class="relative aspect-[1.35/1] overflow-hidden bg-slate-100">
                        <img src="{{ $doctor->profile_image_url }}" alt="{{ $doctor->card_name }}" class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105" loading="lazy" decoding="async">
                        @if ($doctor->nmc_number)
                            <span class="absolute bottom-3 right-3 rounded-lg border border-slate-200 bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-sm backdrop-blur"><i class="fa-solid fa-shield-halved mr-1 text-[#C9A227]"></i>NMC No: {{ $doctor->nmc_number }}</span>
                        @endif
                    </div>

                    <div class="space-y-3 p-6 text-center">
                        <div>
                            <h3 class="font-['Prata',serif] text-2xl leading-tight text-[#013220] transition group-hover:text-[#0A6438]"><a href="{{ route('doctors.show', $doctor->slug) }}">{{ $doctor->card_name }}</a></h3>
                            <p class="mt-2 font-bold text-sm text-[#C9A227]">{{ $doctor->specialty }}</p>
                            @if ($doctor->qualification)
                                <p class="mt-2 line-clamp-1 text-xs text-[#527163]"><i class="fa-solid fa-graduation-cap mr-2 text-slate-400"></i>{{ $doctor->qualification }}</p>
                            @endif
                        </div>
                        <p class="line-clamp-2 text-sm leading-6 text-[#527163]">{{ $doctor->bio ?: 'Dedicated to safe, evidence-based care and clear guidance for every patient.' }}</p>

                        <div class="space-y-2 border-t border-slate-100 pt-4 text-xs text-slate-600">
                            @if ($doctor->opd_schedule)
                                <p class="flex items-start justify-center gap-2"><i class="fa-regular fa-clock mt-0.5 text-[#C9A227]"></i><span class="line-clamp-1">{{ explode("\n", $doctor->opd_schedule)[0] }}</span></p>
                            @endif
                        </div>

                        <div class="border-t border-slate-100 pt-4">
                            <a href="{{ route('appointments.create') }}" class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-[#0A6438] px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#013220]"><i class="fa-regular fa-calendar-check text-[11px]"></i>Book an Appointment</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
