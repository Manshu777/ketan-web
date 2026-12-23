@extends('layouts.site')

@section('meta')
    <x-seo title="Photographs" description="Browse wedding, portrait, fashion, family, commercial and cinematic collections by Ketan Grover Photography." />
@endsection

@section('content')
    @php($heroCategory = $popularCategories->first() ?? $categories->first())
    <div class="min-h-screen bg-[#0c0a09] text-ivory">
        <section class="relative isolate overflow-hidden border-b border-ivory/10 px-5 pb-10 pt-32 sm:px-8 lg:px-12 lg:pb-12 lg:pt-36">
            @if ($heroCategory)<img src="{{ $heroCategory->coverUrl() }}" alt="" class="absolute inset-y-0 right-0 -z-20 h-full w-full object-cover opacity-40 lg:w-[58%]" fetchpriority="high">@endif
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#0c0a09] via-[#0c0a09]/95 to-[#0c0a09]/35"></div>
            <div class="mx-auto max-w-[1600px]">
                <p class="flex items-center gap-4 text-[0.68rem] font-semibold uppercase tracking-[0.3em] text-gold">Portfolio <span class="h-px w-10 bg-gold"></span></p>
                <h1 class="mt-3 font-serif text-[clamp(3.2rem,7vw,6rem)] leading-[0.92] tracking-[-0.035em]">Photos <span class="italic text-gold">& Films</span></h1>
                <p class="mt-5 max-w-xl text-sm leading-7 text-ivory/65 sm:text-base">Explore our collection across weddings, celebrations, portraits, fashion and cinematic films.</p>
            </div>
        </section>
        <section class="sticky top-[4.5rem] z-30 border-b border-ivory/10 bg-[#0c0a09]/95 px-5 py-3 backdrop-blur-xl sm:px-8 lg:top-[5.25rem] lg:px-12">
            <div class="mx-auto flex max-w-[1600px] gap-2 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                <a href="#all-categories" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-gold px-5 py-3 text-xs font-bold text-ink"><x-icon name="layout-dashboard" class="h-4 w-4" /> All Categories</a>
                @foreach ($popularCategories as $category)<a href="{{ route('photos.show', $category) }}" class="inline-flex shrink-0 items-center gap-2 rounded-full border border-ivory/15 px-5 py-3 text-xs font-semibold text-ivory/80 transition hover:border-gold hover:text-gold"><x-icon name="camera" class="h-4 w-4" /> {{ $category->name }}</a>@endforeach
            </div>
        </section>
        <section id="all-categories" class="scroll-mt-40 px-5 py-8 sm:px-8 lg:px-12">
        <div class="mx-auto grid max-w-[1600px] gap-3 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('photos.show', $category) }}" class="group relative isolate min-h-[260px] overflow-hidden rounded-2xl bg-ink-soft">
                    <img src="{{ $category->coverUrl() }}" alt="{{ $category->name }}" class="absolute inset-0 -z-20 h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-black/95 via-black/25 to-black/5"></div>
                    <div class="flex h-full min-h-[260px] items-end gap-3 p-5">
                        <div class="min-w-0 flex-1">
                            @if ($category->parent)<p class="mb-2 text-[0.58rem] uppercase tracking-[0.18em] text-gold">{{ $category->parent->name }}</p>@endif
                            <h2 class="font-serif text-[1.7rem] leading-tight">{{ $category->name }}</h2>
                            <p class="mt-1.5 text-xs text-ivory/55">{{ $category->media_count > 0 ? $category->media_count.' photographs' : ($category->children->isNotEmpty() ? $category->children->count().' collections' : 'View collection') }}</p>
                        </div>
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gold text-ink transition group-hover:-rotate-45 group-hover:bg-ivory"><x-icon name="arrow-right" class="h-4 w-4" /></span>
                    </div>
                </a>
            @endforeach
        </div>
        </section>
    </div>
@endsection
