@extends('layouts.site')

@section('meta')
    <x-seo :title="$category->meta_title ?: $category->name" :description="$category->meta_description ?: $category->excerpt" :image="$category->coverUrl()" :canonical="route('photos.show', $category)" />
@endsection

@push('schema')
    <script type="application/ld+json">
        {!! json_encode([
            '@@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect([['name' => 'Home', 'url' => route('home')], ['name' => 'Photos', 'url' => route('photos.index')]])
                ->merge($category->ancestors()->map(fn ($ancestor) => ['name' => $ancestor->name, 'url' => route('photos.show', $ancestor)]))
                ->push(['name' => $category->name, 'url' => route('photos.show', $category)])
                ->values()
                ->map(fn ($item, $index) => ['@type' => 'ListItem', 'position' => $index + 1, 'name' => $item['name'], 'item' => $item['url']])
                ->all(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <section class="relative flex min-h-[58svh] items-end bg-ink text-ivory">
        <img src="{{ $category->coverUrl() }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-50">
        <div class="relative mx-auto w-full max-w-[1600px] px-5 pb-12 pt-36 sm:px-8 lg:px-12">
            <nav class="text-[0.68rem] uppercase tracking-[0.18em] text-ivory/70" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-gold">Home</a>
                <span class="px-2">/</span>
                <a href="{{ route('photos.index') }}" class="hover:text-gold">Photos</a>
                @foreach ($category->ancestors() as $ancestor)
                    <span class="px-2">/</span>
                    <a href="{{ route('photos.show', $ancestor) }}" class="hover:text-gold">{{ $ancestor->name }}</a>
                @endforeach
                <span class="px-2">/</span>
                <span class="text-ivory">{{ $category->name }}</span>
            </nav>
            <h1 class="display mt-5 max-w-4xl text-ivory">{{ $category->name }}</h1>
            @if ($category->description)
                <p class="mt-5 max-w-2xl text-ivory/75">{{ $category->description }}</p>
            @endif
        </div>
    </section>

    @if ($category->children->isNotEmpty())
        <div class="overflow-x-auto border-b border-ink/10 bg-ivory">
            <div class="mx-auto flex w-max gap-6 px-5 py-4 text-[0.72rem] uppercase tracking-[0.16em] sm:px-8 lg:px-12">
                @foreach ($category->children as $child)
                    <a href="{{ route('photos.show', $child) }}" class="whitespace-nowrap text-ink/70 hover:text-gold">{{ $child->name }}</a>
                @endforeach
            </div>
        </div>
    @endif

    <section class="bg-ivory px-5 py-12 sm:px-8 lg:px-12">
        @if ($media->isEmpty())
            <div class="mx-auto max-w-lg py-24 text-center">
                <p class="eyebrow">Collection</p>
                <h2 class="title mt-4">This gallery is being curated.</h2>
                <p class="mt-4 text-ink/70">Photographs and films will appear here as soon as they are published.</p>
                <a href="{{ route('contact') }}" class="btn btn-line-dark mt-8">Book a Shoot</a>
            </div>
        @else
            <div id="gallery" class="columns-1 gap-4 sm:columns-2 lg:columns-3" data-lightbox>
                @include('public.gallery.items', ['media' => $media])
            </div>
            @if ($media->hasMorePages())
                <div class="mt-12 text-center">
                    <button type="button" class="btn btn-line-dark" data-load-more data-target="#gallery" data-url="{{ $media->nextPageUrl() }}">Load More</button>
                </div>
            @endif
        @endif
    </section>

    @if ($related->isNotEmpty())
        <section class="bg-beige px-5 py-16 sm:px-8 lg:px-12">
            <h2 class="font-serif text-4xl">Related collections</h2>
            <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $item)
                    <a href="{{ route('photos.show', $item) }}" class="group block">
                        <img src="{{ $item->coverUrl() }}" alt="" class="aspect-[4/5] w-full object-cover">
                        <span class="mt-3 block font-serif text-2xl group-hover:text-gold">{{ $item->name }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @include('public.partials.booking', ['image' => $category->coverUrl()])
@endsection
