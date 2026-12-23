@php
    $categoryCopy = [
        'wedding' => ['icon' => 'rings', 'blurb' => 'The full wedding day, told in still photographs.'],
        'pre-wedding' => ['icon' => 'heart', 'blurb' => 'The story before the forever.'],
        'bridal-shoots' => ['icon' => 'lipstick', 'blurb' => 'Capturing elegance, beauty and bridal transformations.'],
        'model-shoots' => ['icon' => 'camera', 'blurb' => 'Portfolios and fashion pictures with a modern edge.'],
        'baby-family' => ['icon' => 'baby', 'blurb' => 'Babies, maternity and the family together.'],
        'commercial' => ['icon' => 'utensils', 'blurb' => 'Food, products, restaurants and brand pictures.'],
        'videography' => ['icon' => 'video', 'blurb' => 'Wedding films, highlights and promotional videos.'],
        'birthday-photography' => ['icon' => 'gift', 'blurb' => 'Birthday celebrations, events and the people who matter.'],
    ];
    $featureTall = $homeCategories->count() >= 5;
@endphp
<section class="relative overflow-hidden bg-[#f6f1e7] pb-16 pt-4 sm:pb-20">
    <svg class="pointer-events-none absolute -right-8 top-8 h-40 w-40 text-[#d9c7a4]/80" viewBox="0 0 120 160" fill="none" aria-hidden="true">
        <path d="M20 150c18-36 14-70 40-110" stroke="currentColor" stroke-width="1.2"></path>
        <path d="M46 110c16-2 28-14 36-30" stroke="currentColor" stroke-width="1.2"></path>
        <path d="M50 88c12-10 20-16 28-28" stroke="currentColor" stroke-width="1.2"></path>
    </svg>

    <div class="relative mx-auto max-w-[1400px] px-5 sm:px-8 lg:px-12">
        <div class="flex flex-col gap-8 py-12 lg:flex-row lg:items-end lg:justify-between lg:py-16" data-reveal>
            <div>
                <p class="flex items-center gap-4 text-[0.72rem] uppercase tracking-[0.32em] text-gold">
                    <span>Explore Our Work</span>
                    <span class="h-px w-16 bg-gold"></span>
                </p>
                <h2 class="mt-4 font-serif font-medium tracking-[-0.03em] text-ink text-[clamp(2.6rem,5vw,4.4rem)] leading-[1.02]">
                    Popular <span class="italic text-gold">Photography</span>
                </h2>
            </div>
            <p class="max-w-sm border-gold/70 text-sm leading-7 text-ink/70 lg:border-l lg:pl-6">
                A glimpse into our most loved stories — from weddings and pre-weddings to portraits, events and more. Explore a curated selection of our popular photography categories.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:auto-rows-[228px]">
            @foreach ($homeCategories as $category)
                @php($copy = $categoryCopy[$category->slug] ?? ['icon' => 'camera', 'blurb' => $category->excerpt])
                <a href="{{ route('photos.show', $category) }}" class="group relative block min-h-[250px] overflow-hidden rounded-2xl bg-ink {{ $featureTall && $loop->first ? 'min-h-[460px] sm:col-span-2 lg:col-span-1 lg:row-span-2 lg:h-full lg:min-h-0' : 'lg:h-full lg:min-h-0' }}">
                    <img src="{{ $category->coverUrl() }}" alt="{{ $category->name }}" class="absolute inset-0 h-full w-full object-cover transition duration-700 group-hover:scale-105" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-black/15"></div>
                    <div class="absolute inset-x-0 bottom-0 p-5 text-ivory drop-shadow-sm sm:p-6">
                        <x-icon :name="$copy['icon']" class="h-6 w-6 text-gold" />
                        <h3 class="mt-3 max-w-[16rem] font-serif text-[1.65rem] leading-tight sm:text-3xl">{{ $category->name }}</h3>
                        @if ($copy['blurb'])
                            <p class="mt-2 max-w-xs text-sm leading-6 text-ivory/80">{{ $copy['blurb'] }}</p>
                        @endif
                        <span class="mt-4 inline-flex items-center gap-2 text-[0.68rem] uppercase tracking-[0.18em] text-gold">
                            Explore Gallery
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
