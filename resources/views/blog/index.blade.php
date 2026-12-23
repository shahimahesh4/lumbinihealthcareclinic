@extends('layouts.app')

@section('title', 'Health Articles & News | Lumbini Health Care Center')
@section('meta_description', 'Practical health guidance, clinic news, and preventive care insights from Lumbini Health Care Center.')

@section('content')
    <section class="relative isolate overflow-hidden bg-[#013220] py-16 sm:py-20 text-white">
        <img src="{{ asset('images/page-header.png') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center opacity-45">
        <div class="absolute inset-0 bg-gradient-to-r from-[#013220]/95 via-[#013220]/85 to-[#0A6438]/70"></div>
        <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <nav class="mb-5 flex items-center gap-2 text-xs text-white/70" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <span class="text-[#C9A227]">Health Articles</span>
            </nav>
            <p class="mb-3 text-xs font-bold uppercase tracking-[0.22em] text-[#C9A227]">Health resources</p>
            <h1 class="max-w-3xl font-['Prata',serif] text-4xl leading-tight sm:text-5xl">Practical guidance for healthier living.</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg">Trusted clinical insights, preventive care advice, and news from the Lumbini Health Care team.</p>
        </div>
    </section>

    <main class="bg-[#F8FAFC] py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mb-10 flex flex-col gap-5 border-b border-slate-200 pb-7 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#C9A227]">Explore by topic</p>
                    <h2 class="mt-2 font-['Prata',serif] text-2xl text-[#013220]">Latest health articles</h2>
                </div>
                <div class="flex flex-wrap gap-2" aria-label="Blog category filters">
                    <a href="{{ route('blog.index') }}" class="rounded-full px-4 py-2 text-xs font-bold transition {{ $selectedCategory ? 'border border-slate-200 bg-white text-[#527163] hover:border-[#0A6438] hover:text-[#0A6438]' : 'bg-[#0A6438] text-white shadow-sm' }}">All articles</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('blog.category', ['category' => \Illuminate\Support\Str::slug($category)]) }}" class="rounded-full px-4 py-2 text-xs font-bold transition {{ $selectedCategory === $category ? 'bg-[#0A6438] text-white shadow-sm' : 'border border-slate-200 bg-white text-[#527163] hover:border-[#0A6438] hover:text-[#0A6438]' }}">{{ $category }}</a>
                    @endforeach
                </div>
            </div>

            @if ($featuredPost)
                <article class="group mb-12 grid overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg lg:grid-cols-2">
                    <a href="{{ route('blog.show', ['category' => \Illuminate\Support\Str::slug($featuredPost->category), 'slug' => $featuredPost->slug]) }}" class="min-h-[280px] overflow-hidden bg-slate-100 sm:min-h-[360px]">
                        @if ($featuredPost->image_url)
                            <img src="{{ $featuredPost->image_url }}" alt="{{ $featuredPost->title }}" class="h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="eager">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-[#0A6438] to-[#013220] text-6xl text-[#C9A227]"><i class="fa-solid fa-heart-pulse"></i></div>
                        @endif
                    </a>
                    <div class="flex flex-col justify-center p-7 sm:p-10 lg:p-12">
                        <div class="mb-5 flex flex-wrap items-center gap-3 text-xs font-bold uppercase tracking-wider">
                            <span class="rounded-full bg-[#0A6438]/10 px-3 py-1.5 text-[#0A6438]">{{ $featuredPost->category }}</span>
                            @if ($featuredPost->published_at)<span class="text-[#527163]">{{ $featuredPost->published_at->format('M d, Y') }}</span>@endif
                        </div>
                        <p class="mb-3 text-xs font-bold uppercase tracking-[0.18em] text-[#C9A227]">Featured article</p>
                        <h3 class="font-['Prata',serif] text-3xl leading-tight text-[#013220] sm:text-4xl"><a href="{{ route('blog.show', ['category' => \Illuminate\Support\Str::slug($featuredPost->category), 'slug' => $featuredPost->slug]) }}" class="transition group-hover:text-[#0A6438]">{{ $featuredPost->title }}</a></h3>
                        <p class="mt-5 text-base leading-8 text-[#527163]">{{ $featuredPost->excerpt }}</p>
                        <a href="{{ route('blog.show', ['category' => \Illuminate\Support\Str::slug($featuredPost->category), 'slug' => $featuredPost->slug]) }}" class="mt-7 inline-flex w-fit items-center gap-2 rounded-full bg-[#0A6438] px-6 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-[#013220]">Read article <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                    </div>
                </article>
            @endif

            @if ($posts->isNotEmpty())
                <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($posts as $post)
                        <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                            <a href="{{ route('blog.show', ['category' => \Illuminate\Support\Str::slug($post->category), 'slug' => $post->slug]) }}" class="block h-56 overflow-hidden bg-slate-100">
                                @if ($post->thumbnail_url ?: $post->image_url)
                                    <img src="{{ $post->thumbnail_url ?: $post->image_url }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                @else
                                    <div class="flex h-full items-center justify-center bg-gradient-to-br from-[#0A6438] to-[#013220] text-4xl text-[#C9A227]"><i class="fa-solid fa-notes-medical"></i></div>
                                @endif
                            </a>
                            <div class="flex flex-1 flex-col p-6">
                                <div class="mb-4 flex items-center justify-between gap-3 text-xs font-bold uppercase tracking-wide">
                                    <span class="text-[#0A6438]">{{ $post->category }}</span>
                                    @if ($post->published_at)<span class="whitespace-nowrap text-[#527163]">{{ $post->published_at->format('M d') }}</span>@endif
                                </div>
                                <h3 class="font-['Prata',serif] text-2xl leading-snug text-[#013220] transition group-hover:text-[#0A6438]"><a href="{{ route('blog.show', ['category' => \Illuminate\Support\Str::slug($post->category), 'slug' => $post->slug]) }}">{{ $post->title }}</a></h3>
                                <p class="mt-4 line-clamp-3 text-sm leading-6 text-[#527163]">{{ $post->excerpt }}</p>
                                <a href="{{ route('blog.show', ['category' => \Illuminate\Support\Str::slug($post->category), 'slug' => $post->slug]) }}" class="mt-6 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#013220] transition hover:text-[#0A6438]">Read more <i class="fa-solid fa-arrow-right text-[10px] text-[#C9A227]"></i></a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="mt-10">{{ $posts->links() }}</div>
            @elseif (! $featuredPost)
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white px-6 py-20 text-center">
                    <i class="fa-regular fa-newspaper text-4xl text-[#C9A227]"></i>
                    <h2 class="mt-5 font-['Prata',serif] text-2xl text-[#013220]">Articles are coming soon</h2>
                    <p class="mx-auto mt-3 max-w-md text-sm leading-6 text-[#527163]">Please check back soon for practical health guidance from our clinical team.</p>
                </div>
            @endif
        </div>
    </main>
@endsection
