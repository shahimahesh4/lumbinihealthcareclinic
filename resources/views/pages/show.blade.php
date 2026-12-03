@extends('layouts.app')

@section('title', ($page->seo_title ?: $page->title) . ' | Lumbini Health Care Center')
@section('meta_description', $page->meta_description ?: $page->excerpt)
@section('og_title', $page->seo_title ?: $page->title)
@section('og_description', $page->meta_description ?: $page->excerpt)
@section('og_image', $page->featured_image ? Storage::disk('public')->url($page->featured_image) : asset('images/logo.jpg'))

@section('content')
    <section class="relative isolate overflow-hidden bg-[#223645] py-14 sm:py-20 text-white">
        <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-[#172431]/80"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-300 mb-5" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <span class="text-[#b10303]">{{ $page->title }}</span>
            </nav>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-['Prata',serif] leading-tight">{{ $page->title }}</h1>
            @if ($page->excerpt)
                <p class="mt-5 max-w-3xl text-base sm:text-lg text-slate-300 leading-relaxed">{{ $page->excerpt }}</p>
            @endif
        </div>
    </section>

    <article class="bg-[#f8fafc] py-12 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($page->featured_image && $page->layout === 'split-image')
                <div class="grid md:grid-cols-2 overflow-hidden rounded-2xl bg-white shadow-lg mb-10">
                    <img src="{{ Storage::disk('public')->url($page->featured_image) }}" alt="{{ $page->title }}" class="h-full min-h-72 w-full object-cover">
                    @if ($page->content)
                        <div class="p-7 sm:p-10 prose prose-slate max-w-none prose-headings:font-['Prata',serif] prose-a:text-[#b10303]">{!! $page->content !!}</div>
                    @endif
                </div>
            @elseif ($page->featured_image)
                <img src="{{ Storage::disk('public')->url($page->featured_image) }}" alt="{{ $page->title }}" class="w-full max-h-[620px] object-cover rounded-2xl bg-white shadow-lg mb-10">
            @endif
            @if ($page->content && $page->layout !== 'split-image')
                <div class="{{ $page->layout === 'centered' ? 'max-w-3xl mx-auto text-center' : '' }} bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm prose prose-slate max-w-none prose-headings:font-['Prata',serif] prose-a:text-[#b10303]">
                    {!! $page->content !!}
                </div>
            @endif
        </div>
    </article>
@endsection
