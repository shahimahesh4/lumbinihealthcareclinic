@extends('layouts.app')

@section('title', ($aboutPage->seo_title ?: $aboutPage->title) . ' | Lumbini Health Care Center')
@section('meta_description', $aboutPage->meta_description ?: $aboutPage->excerpt)

@section('content')
@php
    $aboutImage = $aboutPage->featured_image
        ? Storage::disk('public')->url($aboutPage->featured_image)
        : ($homepageHero?->about_image_url ?? $doctors->first()?->profile_image_url ?? asset('images/logo.jpg'));
    $accordionItems = collect($aboutPage->accordion_items ?? [])->filter(fn ($item) => filled($item['title'] ?? null) && filled($item['content'] ?? null))->values();
    $statistics = collect($aboutPage->statistics ?? [])->filter(fn ($item) => filled($item['value'] ?? null) && filled($item['label'] ?? null))->take(4)->values();
@endphp

<section class="relative isolate overflow-hidden bg-[#223645] h-[355px] sm:h-[420px] flex items-center" aria-labelledby="about-page-title">
    <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-top">
    <div class="absolute inset-0 bg-[#172431]/70"></div>
    <div class="relative z-10 max-w-7xl mx-auto w-full px-5 sm:px-6 lg:px-8 py-12 flex flex-col gap-8 sm:flex-row sm:items-center sm:justify-between">
        <h1 id="about-page-title" class="font-['Prata',serif] text-5xl sm:text-6xl text-white leading-tight">{{ $aboutPage->title }}</h1>
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 self-start sm:self-auto bg-white/10 px-4 py-3 text-sm text-white/90 backdrop-blur-sm">
            <a href="{{ route('home') }}" class="hover:text-white transition"><i class="fa-solid fa-house text-xs mr-1.5"></i>Home</a>
            <span class="text-white/40">|</span>
            <span class="text-rose-200">{{ $aboutPage->title }}</span>
        </nav>
    </div>
</section>

<section class="relative isolate overflow-hidden bg-white py-20 sm:py-28 lg:py-32">
    <div class="absolute inset-y-0 left-0 w-full lg:w-[27%] bg-[#edf4f8]"></div>
    <div class="relative max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 grid lg:grid-cols-[.72fr_1.28fr] gap-12 lg:gap-20 items-center">
        <div class="relative mx-auto w-full max-w-md">
            <div class="absolute -left-2 -top-2 h-full w-full bg-white ring-1 ring-slate-200 shadow-lg"></div>
            <img src="{{ $aboutImage }}" alt="{{ $aboutPage->title }}" class="relative w-full aspect-[.73/1] object-cover shadow-xl" loading="lazy" decoding="async">
        </div>
        <div class="max-w-2xl" x-data="{ open: null }">
            <p class="text-[#b10303] font-bold tracking-[0.16em] text-xs uppercase mb-4">// About us</p>
            <h2 class="font-['Prata',serif] text-3xl sm:text-4xl lg:text-[52px] text-[#223645] leading-tight">{{ $aboutPage->excerpt ?: $aboutPage->title }}</h2>
            @if ($aboutPage->content)
                <div class="mt-6 text-[#647589] leading-8 text-base sm:text-lg prose prose-slate max-w-none prose-p:my-0">{!! $aboutPage->content !!}</div>
            @endif
            @if ($accordionItems->isNotEmpty())
                <div class="mt-9 divide-y divide-slate-200 border-y border-slate-200">
                    @foreach ($accordionItems as $index => $item)
                        <div class="py-5">
                            <button type="button" class="w-full flex items-center justify-between gap-6 text-left font-['Prata',serif] text-xl text-[#223645]" @click="open === {{ $index }} ? open = null : open = {{ $index }}" :aria-expanded="open === {{ $index }}">
                                <span>{{ $item['title'] }}</span>
                                <span class="h-7 w-7 shrink-0 rounded-full border border-[#223645] flex items-center justify-center text-sm" x-text="open === {{ $index }} ? '−' : '+'"></span>
                            </button>
                            <p x-cloak x-show="open === {{ $index }}" x-transition class="pt-4 pr-10 text-[#647589] leading-7">{{ $item['content'] }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

@if ($statistics->isNotEmpty())
<section class="bg-[#b10303] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-2 lg:grid-cols-4 divide-x divide-white/25">
        @foreach ($statistics as $statistic)
            <div class="px-5 py-14 sm:py-16 text-center">
                <i class="{{ $statistic['icon'] ?? 'fa-regular fa-heart' }} text-3xl text-white/90"></i>
                <p class="font-['Prata',serif] text-4xl sm:text-6xl mt-4">{{ $statistic['value'] }}</p>
                <p class="text-sm sm:text-base mt-2 text-white/85">{{ $statistic['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>
@endif

@if ($doctors->isNotEmpty())
<section class="bg-[#f4f8fa] py-20 sm:py-24" aria-labelledby="about-doctors-title">
    <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
        <div class="mb-12 text-center max-w-3xl mx-auto">
            <p class="text-[#b10303] font-bold tracking-[0.16em] text-xs uppercase">// Our specialists</p>
            <h2 id="about-doctors-title" class="mt-4 font-['Prata',serif] text-3xl sm:text-4xl lg:text-5xl text-[#223645]">Meet Our Medical Team</h2>
            <p class="mt-5 text-[#647589] leading-7">Experienced clinicians providing thoughtful, personalised care for every patient and family.</p>
        </div>

        <div class="grid gap-7 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($doctors as $doctor)
                <article class="group overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl hover:shadow-slate-300/50">
                    <div class="relative aspect-[1.35/1] overflow-hidden bg-slate-100">
                        <img src="{{ $doctor->profile_image_url }}" alt="{{ $doctor->display_name }}" class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105" loading="lazy" decoding="async">
                        <div class="absolute left-4 top-4 flex flex-col items-start gap-2">
                            @if ($doctor->experience_years)
                                <span class="rounded-full bg-slate-900/85 px-3 py-1.5 text-[11px] font-bold text-white backdrop-blur"><i class="fa-solid fa-award mr-1 text-amber-400"></i>{{ $doctor->experience_years }}</span>
                            @endif
                            <span class="rounded-full bg-[#b10303] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-white">{{ $doctor->service?->title ?? $doctor->specialty }}</span>
                        </div>
                        @if ($doctor->nmc_number)
                            <span class="absolute bottom-3 right-3 rounded-lg border border-slate-200 bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-slate-700 shadow-sm backdrop-blur"><i class="fa-solid fa-shield-halved mr-1 text-[#b10303]"></i>{{ $doctor->nmc_number }}</span>
                        @endif
                    </div>

                    <div class="space-y-3 p-6">
                        <div class="flex items-center justify-between gap-4 text-xs text-slate-500">
                            <span>{{ $doctor->title_prefix ?? 'Consultant' }}</span>
                            @if ($doctor->consultation_fee)
                                <span class="rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 font-bold text-emerald-700">Fee: {{ $doctor->consultation_fee }}</span>
                            @endif
                        </div>
                        <div>
                            <h3 class="font-['Prata',serif] text-2xl leading-tight text-[#223645] transition group-hover:text-[#b10303]"><a href="{{ route('doctors.show', $doctor->slug) }}">{{ $doctor->display_name }}</a></h3>
                            <p class="mt-2 font-bold text-sm text-[#b10303]">{{ $doctor->specialty }}</p>
                            @if ($doctor->qualification)
                                <p class="mt-2 line-clamp-1 text-xs text-[#647589]"><i class="fa-solid fa-graduation-cap mr-2 text-slate-400"></i>{{ $doctor->qualification }}</p>
                            @endif
                        </div>
                        <p class="line-clamp-2 text-sm leading-6 text-[#647589]">{{ $doctor->bio ?: 'Dedicated to safe, evidence-based care and clear guidance for every patient.' }}</p>

                        <div class="space-y-2 border-t border-slate-100 pt-4 text-xs text-slate-600">
                            @if ($doctor->opd_schedule)
                                <p class="flex items-start gap-2"><i class="fa-regular fa-clock mt-0.5 text-[#b10303]"></i><span class="line-clamp-1">{{ explode("\n", $doctor->opd_schedule)[0] }}</span></p>
                            @endif
                            @if ($doctor->room_number)
                                <p class="flex items-center gap-2"><i class="fa-solid fa-door-open text-slate-400"></i><span>{{ $doctor->room_number }}</span></p>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-3 border-t border-slate-100 pt-4">
                            <a href="{{ route('doctors.show', $doctor->slug) }}" class="flex items-center justify-center gap-1.5 rounded-xl bg-slate-100 px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-[#223645] transition hover:bg-slate-200">Profile <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                            <a href="{{ route('doctors.show', $doctor->slug) }}#appointment" class="flex items-center justify-center gap-1.5 rounded-xl bg-[#b10303] px-3 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-white shadow-sm transition hover:bg-[#8d0202]"><i class="fa-regular fa-calendar-check text-[11px]"></i>Book Slot</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
