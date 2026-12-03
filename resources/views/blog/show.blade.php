@extends('layouts.app')

@section('title', $post->title . ' | Lumbini Health Care Center')
@section('meta_description', $post->excerpt)

@section('content')
    <section class="relative isolate overflow-hidden bg-[#223645] py-14 sm:py-20 text-white">
        <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-[#172431]/80"></div>
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-300 mb-5" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <span class="text-[#b10303]">Health Articles</span>
            </nav>
            <p class="text-xs font-bold uppercase tracking-widest text-[#b10303] mb-3">{{ $post->category }}</p>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-['Prata',serif] leading-tight">{{ $post->title }}</h1>
            <p class="mt-5 text-sm text-slate-300">
                By {{ $post->author_name }}
                @if ($post->published_at)
                    <span class="mx-2 text-slate-500">&bull;</span>{{ $post->published_at->format('F d, Y') }}
                @endif
            </p>
        </div>
    </section>

    <article class="bg-[#f8fafc] py-12 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($post->image_url)
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full max-h-[680px] object-contain rounded-2xl bg-white shadow-lg mb-10">
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 shadow-sm">
                <p class="text-lg sm:text-xl leading-relaxed text-[#647589] mb-8">{{ $post->excerpt }}</p>
                <div class="text-base sm:text-lg leading-8 text-[#334e68] whitespace-pre-line">{{ $post->content }}</div>
            </div>
        </div>
    </article>
@endsection
