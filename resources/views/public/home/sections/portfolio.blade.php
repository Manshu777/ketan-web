<section class="bg-ivory py-20 lg:py-28" id="portfolio">
    <div class="mx-auto max-w-[1600px] px-5 sm:px-8 lg:px-12">
        <div class="flex flex-col justify-between gap-8 md:flex-row md:items-end" data-reveal>
            <div>
                <p class="eyebrow">{{ $section->eyebrow ?: 'Selected work' }}</p>
                <h2 class="title mt-4">{{ $section->heading ?: 'Featured Portfolio' }}</h2>
            </div>
            <div class="flex flex-wrap gap-x-5 gap-y-2 text-[0.72rem] uppercase tracking-[0.18em]">
                <button type="button" data-portfolio-filter="" class="{{ $collection ? 'text-muted' : 'text-gold' }}">All</button>
                @foreach ($portfolioFilters as $filter)
                    <button type="button" data-portfolio-filter="{{ $filter->slug }}" class="{{ $collection === $filter->slug ? 'text-gold' : 'text-muted hover:text-ink' }}">{{ $filter->name }}</button>
                @endforeach
            </div>
        </div>
        <div id="portfolio-grid" class="mt-12 columns-1 gap-4 sm:columns-2 lg:columns-3" data-lightbox>
            @include('public.gallery.items', ['media' => $portfolio])
        </div>
        <div class="mt-6 hidden space-y-4" data-portfolio-skeletons>
            <div class="skeleton h-64"></div>
        </div>
        <div class="mt-12 text-center">
            <button type="button" class="btn btn-line-dark {{ $portfolio->hasMorePages() ? '' : 'hidden' }}" data-load-more data-portfolio-more data-target="#portfolio-grid" data-endpoint="{{ route('gallery.featured') }}" data-url="{{ $portfolio->nextPageUrl() ?: route('gallery.featured') }}">Load More</button>
        </div>
        @if ($portfolio->isEmpty())
            <p class="mt-12 text-center text-muted">Featured photographs will appear here once they are chosen in the admin panel.</p>
        @endif
    </div>
</section>
