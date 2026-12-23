@php
    $filmCopy = [
        'wedding-film' => ['title' => 'Wedding Film', 'blurb' => 'The complete wedding story'],
        'pre-wedding-film' => ['title' => 'Pre-Wedding Film', 'blurb' => 'A glimpse of your love story'],
        'birthday-highlights' => ['title' => 'Birthday Highlights', 'blurb' => 'Celebrations, fun and memories'],
        'music-film' => ['title' => 'Music Film', 'blurb' => 'Creative and artistic video productions'],
        'promotional-film' => ['title' => 'Promotional Film', 'blurb' => 'Brand, product and event promotions'],
    ];
    $filmCards = $films->map(function ($film) use ($filmCopy) {
        $copy = $filmCopy[$film->slug] ?? ['title' => $film->title, 'blurb' => $film->description];

        return [
            'title' => $copy['title'],
            'blurb' => $copy['blurb'],
            'poster' => $film->poster(),
            'provider' => $film->video_provider,
            'embed' => $film->video_embed_id,
            'src' => $film->playbackSource() ?? '',
            'duration' => str_contains((string) $film->original_path, 'sample-') ? '00:08' : '',
        ];
    })->values();
@endphp
<section id="films" class="relative overflow-hidden bg-[#f6f1e7] py-16 text-ink lg:py-24" style="scroll-margin-top: 6.5rem" x-data="{ active: 0, films: @js($filmCards) }">
    <svg class="pointer-events-none absolute -right-6 top-6 h-36 w-36 text-[#d9c7a4]/80" viewBox="0 0 120 160" fill="none" aria-hidden="true">
        <path d="M24 148c16-34 12-66 36-104" stroke="currentColor" stroke-width="1.2"></path>
        <path d="M48 108c14-2 26-12 34-28" stroke="currentColor" stroke-width="1.2"></path>
        <path d="M52 86c12-10 18-16 26-28" stroke="currentColor" stroke-width="1.2"></path>
    </svg>

    <div class="relative mx-auto grid max-w-[1400px] items-center gap-10 px-5 sm:px-8 lg:grid-cols-2 lg:gap-14 lg:px-12">
        <div data-reveal>
            @if ($filmCards->isNotEmpty())
                <div class="relative px-3 py-3 sm:px-4 sm:py-4">
                    <span class="pointer-events-none absolute left-0 top-0 h-16 w-16 border-l-2 border-t-2 border-gold"></span>
                    <span class="pointer-events-none absolute bottom-0 right-0 h-16 w-16 border-b-2 border-r-2 border-gold"></span>
                    <button
                        type="button"
                        class="group relative block w-full overflow-hidden rounded-2xl border border-[#c4a36a] bg-ink text-left"
                        data-video-open
                        :data-provider="films[active].provider"
                        :data-embed="films[active].embed"
                        :data-src="films[active].src"
                    >
                        <img :src="films[active].poster" src="{{ $filmCards[0]['poster'] }}" :alt="films[active].title" alt="{{ $filmCards[0]['title'] }}" class="aspect-video w-full object-cover transition duration-700 group-hover:scale-[1.03]">
                        <span class="absolute inset-0 bg-black/10"></span>
                        <span class="absolute inset-0 flex items-center justify-center">
                            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-white/90 text-ink shadow-lg transition group-hover:scale-105 sm:h-[4.5rem] sm:w-[4.5rem]">
                                <x-icon name="play" class="ml-1 h-6 w-6" />
                            </span>
                        </span>
                        <span class="absolute bottom-3 right-3 rounded-md bg-black/80 px-2 py-1 text-xs font-medium tracking-wide text-white" x-show="films[active].duration" x-text="films[active].duration"></span>
                    </button>
                </div>
            @endif
        </div>

        <div data-reveal>
            <p class="flex items-center gap-4 text-[0.72rem] uppercase tracking-[0.32em] text-gold">
                <span>Films</span>
                <span class="h-px w-16 bg-gold"></span>
            </p>
            <h2 class="mt-4 font-serif font-medium tracking-[-0.03em] text-ink text-[clamp(2.6rem,5vw,4.4rem)] leading-[1.02]">
                Cinematic <span class="italic text-gold">Films</span>
            </h2>
            <p class="mt-4 max-w-md text-sm leading-7 text-ink/70">
                Wedding films, highlights and promotional pictures that move. Press play only when you want the film.
            </p>

            <div class="mt-6 divide-y divide-ink/10 border-b border-ink/10">
                @foreach ($filmCards as $index => $film)
                    <button type="button" class="flex w-full items-center gap-4 py-3 text-left transition hover:bg-white/50" :class="active === {{ $index }} ? 'bg-white/70' : ''" @click="active = {{ $index }}">
                        <span class="relative h-14 w-20 shrink-0 overflow-hidden rounded-lg bg-ink sm:h-16 sm:w-24">
                            <img src="{{ $film['poster'] }}" alt="" class="h-full w-full object-cover">
                            <span class="absolute inset-0 flex items-center justify-center bg-black/20">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/90 text-ink">
                                    <x-icon name="play" class="ml-0.5 h-3 w-3" />
                                </span>
                            </span>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-semibold text-ink">{{ $film['title'] }}</span>
                            <span class="mt-0.5 block truncate text-sm text-ink/55">{{ $film['blurb'] }}</span>
                        </span>
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-ink/15 text-ink/70">
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>
