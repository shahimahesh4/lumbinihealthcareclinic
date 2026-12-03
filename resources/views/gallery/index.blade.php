@extends('layouts.app')

@section('title', 'Photo Gallery | Lumbini Health Care Center')

@section('content')
<section class="relative isolate overflow-hidden bg-[#223645] py-16 sm:py-20 text-white">
    <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center">
    <div class="absolute inset-0 bg-[#172431]/80"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[.18em] text-[#b10303]">// Photo gallery</p>
        <h1 class="mt-3 font-['Prata',serif] text-4xl sm:text-5xl">Moments From Our Care Center</h1>
    </div>
</section>
<section class="bg-[#f0f5f8] py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @forelse($albums as $album)
            <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200 mb-10">
                @if($album->cover_image_url)
                    <img src="{{ $album->cover_image_url }}" alt="{{ $album->title }}" class="w-full h-72 object-cover" loading="lazy" decoding="async">
                @endif
                <div class="p-7">
                    <h2 class="text-2xl font-['Prata',serif] text-[#223645]">{{ $album->title }}</h2>
                    @if($album->description)<p class="mt-3 text-[#647589]">{{ $album->description }}</p>@endif
                    @if(count($album->imageUrls()))
                        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 mt-6">
                            @foreach($album->imageUrls() as $image)
                                <img src="{{ $image }}" alt="{{ $album->title }}" class="w-full aspect-square object-cover rounded-xl" loading="lazy" decoding="async">
                            @endforeach
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <p class="text-center text-[#647589]">New photos will be added soon.</p>
        @endforelse
    </div>
</section>
@endsection
