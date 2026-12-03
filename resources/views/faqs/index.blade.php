@extends('layouts.app')

@section('title', 'Frequently Asked Questions | Lumbini Health Care Center')
@section('meta_description', 'Answers to common questions about appointments, clinical services and visiting Lumbini Health Care Center in Bhairahawa.')
@section('canonical_url', route('faqs.index'))

@section('schema_json')
<script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

@section('content')
<section class="relative overflow-hidden bg-[#223645] py-20 sm:py-28 text-white">
    <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center">
    <div class="absolute inset-0 bg-[#172431]/80"></div>
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#b10303_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="relative max-w-4xl mx-auto px-5 sm:px-6 text-center">
        <p class="text-[#b10303] font-bold tracking-[0.18em] text-xs uppercase">// Helpful information</p>
        <h1 class="mt-4 font-['Prata',serif] text-4xl sm:text-5xl leading-tight">Frequently Asked Questions</h1>
        <p class="mt-5 text-slate-300 leading-7 max-w-2xl mx-auto">Find quick answers about appointments, our healthcare services, and preparing for your visit.</p>
    </div>
</section>

<section class="bg-[#f0f5f8] py-16 sm:py-24">
    <div class="max-w-4xl mx-auto px-5 sm:px-6 space-y-10">
        @foreach ($faqGroups as $groupIndex => $group)
            <div class="rounded-2xl bg-white shadow-sm border border-slate-200 overflow-hidden" x-data="{ open: null }">
                @if ($group['service'])
                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 bg-slate-50 flex items-center gap-3">
                        <span class="h-9 w-9 rounded-full bg-[#b10303]/10 text-[#b10303] flex items-center justify-center"><i class="fa-solid fa-stethoscope"></i></span>
                        <h2 class="font-['Prata',serif] text-xl text-[#223645]">{{ $group['service']->title }}</h2>
                    </div>
                @endif
                <div class="divide-y divide-slate-200">
                    @foreach ($group['faqs'] as $faqIndex => $faq)
                        @php($itemId = $groupIndex . '-' . $faqIndex)
                        <article class="px-6 sm:px-8 py-5">
                            <button type="button" class="w-full flex items-start justify-between gap-5 text-left" @click="open === '{{ $itemId }}' ? open = null : open = '{{ $itemId }}'" :aria-expanded="open === '{{ $itemId }}'">
                                <span class="font-semibold text-[#223645] text-base sm:text-lg leading-7">{{ $faq['question'] }}</span>
                                <span class="mt-0.5 h-7 w-7 rounded-full shrink-0 bg-[#b10303] text-white flex items-center justify-center" x-text="open === '{{ $itemId }}' ? '−' : '+'"></span>
                            </button>
                            <div x-cloak x-show="open === '{{ $itemId }}'" x-transition class="pt-4 pr-8 text-[#647589] leading-7 text-sm sm:text-base">{{ $faq['answer'] }}</div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach

        <div class="rounded-2xl bg-[#b10303] text-white px-6 sm:px-10 py-8 sm:py-10 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
            <div><p class="font-['Prata',serif] text-2xl">Still have a question?</p><p class="mt-2 text-white/85">Our reception team will be happy to help you.</p></div>
            <a href="tel:{{ preg_replace('/\s+/', '', $siteSetting?->phone ?? '+977-071-591486') }}" class="inline-flex items-center gap-2 whitespace-nowrap bg-white text-[#223645] px-6 py-3 font-bold text-sm hover:bg-slate-100 transition"><i class="fa-solid fa-phone"></i>{{ $siteSetting?->phone ?? '+977-071-591486' }}</a>
        </div>
    </div>
</section>
@endsection
