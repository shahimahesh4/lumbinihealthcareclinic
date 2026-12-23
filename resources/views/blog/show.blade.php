@extends('layouts.app')

@section('title', $post->meta_title ?: ($post->title . ' | Lumbini Health Care Center'))
@section('meta_description', $post->meta_description ?: $post->excerpt)
@section('meta_keywords', $post->meta_keywords ?: ($post->title . ', ' . $post->category . ', Lumbini Health Care Center'))
@section('canonical_url', $post->canonical_url ?: route('blog.show', ['category' => \Illuminate\Support\Str::slug($post->category), 'slug' => $post->slug]))
@section('og_type', 'article')
@section('og_title', $post->meta_title ?: $post->title)
@section('og_description', $post->meta_description ?: $post->excerpt)
@section('og_image', $post->og_image_url ?: ($post->image_url ?: asset('images/logo.jpg')))
@section('twitter_title', $post->meta_title ?: $post->title)
@section('twitter_description', $post->meta_description ?: $post->excerpt)
@section('twitter_image', $post->og_image_url ?: ($post->image_url ?: asset('images/logo.jpg')))

@section('content')
    <section class="relative isolate min-h-[440px] overflow-hidden bg-[#013220] text-white sm:min-h-[520px]">
        @if ($post->image_url)
            <img src="{{ $post->image_url }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover object-center">
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-[#0A6438] to-[#013220]"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-r from-[#013220]/95 via-[#013220]/85 to-[#013220]/55"></div>
        <div class="relative z-10 mx-auto flex min-h-[440px] max-w-7xl flex-col justify-end px-4 pb-14 pt-16 sm:min-h-[520px] sm:px-6 sm:pb-20 lg:px-8">
            <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-white/70" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <a href="{{ route('blog.index') }}" class="transition hover:text-white">Health Articles</a>
                <i class="fa-solid fa-chevron-right text-[9px]"></i>
                <a href="{{ route('blog.category', ['category' => \Illuminate\Support\Str::slug($post->category)]) }}" class="max-w-48 truncate text-[#C9A227] transition hover:text-white">{{ $post->category }}</a>
            </nav>
            <span class="mb-4 inline-flex w-fit rounded-full border border-[#C9A227]/50 bg-[#013220]/40 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-[#C9A227] backdrop-blur">{{ $post->category }}</span>
            <h1 class="max-w-4xl font-['Prata',serif] text-4xl leading-tight sm:text-5xl lg:text-6xl">{{ $post->title }}</h1>
            <div class="mt-7 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-white/80">
                <span class="inline-flex items-center gap-2"><i class="fa-regular fa-user text-[#C9A227]"></i>{{ $post->author_name ?: 'Lumbini Health Care Team' }}</span>
                @if ($post->published_at)<span class="inline-flex items-center gap-2"><i class="fa-regular fa-calendar text-[#C9A227]"></i>{{ $post->published_at->format('F d, Y') }}</span>@endif
            </div>
        </div>
    </section>

    <main class="bg-[#F8FAFC] py-12 sm:py-16 lg:py-20">
        <div class="mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-[minmax(0,1fr)_300px] lg:px-8">
            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10 lg:p-12">
                <p class="border-l-4 border-[#C9A227] pl-5 text-xl leading-9 text-[#527163] sm:text-2xl">{{ $post->excerpt }}</p>
                @if ($post->image_url)
                    <figure class="my-10 overflow-hidden rounded-2xl bg-slate-100">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="h-auto w-full object-cover" loading="eager">
                    </figure>
                @endif
                <div class="whitespace-pre-line text-base leading-8 text-[#34584a] sm:text-lg sm:leading-9">{{ $post->content ?: $post->excerpt }}</div>

                <div class="mt-12 flex flex-col gap-4 border-t border-slate-200 pt-7 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#013220] transition hover:text-[#0A6438]"><i class="fa-solid fa-arrow-left text-[10px]"></i> All articles</a>
                    <div class="flex items-center gap-2 text-xs font-bold text-[#527163]"><span>Share:</span><a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-[#013220] transition hover:bg-[#0A6438] hover:text-white" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a><a href="https://wa.me/?text={{ urlencode($post->title . ' ' . url()->current()) }}" target="_blank" rel="noopener" class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-[#013220] transition hover:bg-[#0A6438] hover:text-white" aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></div>
                </div>
            </article>

            <aside class="space-y-6 lg:sticky lg:top-28 lg:self-start">
                <section class="overflow-hidden rounded-3xl bg-[#013220] p-7 text-white shadow-sm">
                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#C9A227]">Need medical guidance?</p>
                    <h2 class="mt-3 font-['Prata',serif] text-2xl leading-snug">Speak with our clinical team.</h2>
                    <p class="mt-4 text-sm leading-6 text-white/75">Book an appointment for care tailored to you and your family.</p>
                    <a href="{{ route('home') }}#appointment" class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-full bg-[#0A6438] px-5 py-3 text-xs font-bold uppercase tracking-wider text-white transition hover:bg-white hover:text-[#013220]">Book appointment <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                </section>

                @if ($relatedPosts->isNotEmpty())
                    <section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#C9A227]">Continue reading</p>
                        <h2 class="mt-2 font-['Prata',serif] text-2xl text-[#013220]">Related articles</h2>
                        <div class="mt-5 space-y-5">
                            @foreach ($relatedPosts as $relatedPost)
                                <a href="{{ route('blog.show', ['category' => \Illuminate\Support\Str::slug($relatedPost->category), 'slug' => $relatedPost->slug]) }}" class="group block border-b border-slate-100 pb-5 last:border-0 last:pb-0">
                                    <span class="text-[11px] font-bold uppercase tracking-wide text-[#0A6438]">{{ $relatedPost->category }}</span>
                                    <h3 class="mt-1 font-['Prata',serif] text-lg leading-snug text-[#013220] transition group-hover:text-[#0A6438]">{{ $relatedPost->title }}</h3>
                                    @if ($relatedPost->published_at)<span class="mt-2 block text-xs text-[#527163]">{{ $relatedPost->published_at->format('M d, Y') }}</span>@endif
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </aside>
        </div>
    </main>
@endsection
