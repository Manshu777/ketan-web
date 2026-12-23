@php
    $footerSocial = $socialLinks
        ->whereIn('platform', ['instagram', 'facebook', 'youtube', 'whatsapp'])
        ->map(fn ($link) => [
            'platform' => $link->platform,
            'label' => $link->label,
            'url' => $link->url,
        ])
        ->values();
    $footerCollections = collect([
        'weddings' => 'Weddings & Films',
        'baby-family' => 'Portraits & Family',
        'fashion-model' => 'Fashion & Model',
        'commercial' => 'Commercial & Brands',
    ])->map(function (string $label, string $slug) use ($navigation) {
        $category = $navigation->firstWhere('slug', $slug);

        return $category ? ['category' => $category, 'label' => $label] : null;
    })->filter();
@endphp
<footer class="relative overflow-hidden bg-[#f6f1e7] text-ink">
    <svg class="pointer-events-none absolute -left-8 bottom-16 h-40 w-40 text-[#d9c7a4]/70" viewBox="0 0 120 160" fill="none" aria-hidden="true">
        <path d="M28 150c16-34 12-68 38-108" stroke="currentColor" stroke-width="1.2"></path>
        <path d="M52 112c16-2 28-14 36-30" stroke="currentColor" stroke-width="1.2"></path>
    </svg>
    <svg class="pointer-events-none absolute -right-6 top-8 h-36 w-36 text-[#d9c7a4]/80" viewBox="0 0 120 160" fill="none" aria-hidden="true">
        <path d="M24 148c16-34 12-66 36-104" stroke="currentColor" stroke-width="1.2"></path>
        <path d="M48 108c14-2 26-12 34-28" stroke="currentColor" stroke-width="1.2"></path>
    </svg>

    <div class="relative mx-auto grid max-w-[1400px] gap-12 px-5 py-16 sm:px-8 lg:grid-cols-12 lg:px-12 lg:py-20">
        <div class="lg:col-span-4">
            <img src="{{ asset('brand/ketan-grover-logo.png') }}" alt="{{ $site->name() }}" class="h-16 w-auto object-contain object-left sm:h-20">
            <p class="mt-6 max-w-xs text-sm leading-7 text-ink/70">{{ $site->get('footer_text') }}</p>
            <div class="mt-6 flex gap-3">
                @foreach ($footerSocial as $link)
                    <a href="{{ $link['url'] }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-ink/15 text-ink/80 transition hover:border-gold hover:text-gold" aria-label="{{ $link['label'] }}" target="_blank" rel="noopener">
                        <x-icon :name="$link['platform']" class="h-4 w-4" />
                    </a>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-2">
            <p class="text-[0.72rem] uppercase tracking-[0.28em] text-gold">Explore</p>
            <div class="mt-5 space-y-3 text-sm text-ink/75">
                <a class="block hover:text-gold" href="{{ route('home') }}">Home</a>
                <a class="block hover:text-gold" href="{{ route('about') }}">About</a>
                <a class="block hover:text-gold" href="{{ route('photos.index') }}">Photos</a>
                <a class="block hover:text-gold" href="{{ route('contact') }}">Contact</a>
                <a class="block hover:text-gold" href="{{ route('privacy') }}">Privacy Policy</a>
                <a class="block hover:text-gold" href="{{ route('terms') }}">Terms & Conditions</a>
            </div>
        </div>

        <div class="lg:col-span-3">
            <p class="text-[0.72rem] uppercase tracking-[0.28em] text-gold">Collections</p>
            <div class="mt-5 space-y-4">
                @foreach ($footerCollections as $item)
                    <a class="group flex items-center gap-3" href="{{ route('photos.show', $item['category']) }}">
                        <img src="{{ $item['category']->coverUrl() }}" alt="" class="h-12 w-14 rounded-lg object-cover" loading="lazy">
                        <span class="flex-1 text-sm text-ink/80 group-hover:text-gold">{{ $item['label'] }}</span>
                        <x-icon name="arrow-right" class="h-4 w-4 text-ink/35 group-hover:text-gold" />
                    </a>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-3">
            <p class="text-[0.72rem] uppercase tracking-[0.28em] text-gold">Contact</p>
            <div class="mt-5 space-y-4 text-sm text-ink/75">
                @if ($site->phoneHref())
                    <a class="flex items-center gap-3 hover:text-gold" href="{{ $site->phoneHref() }}">
                        <x-icon name="phone" class="h-4 w-4 text-gold" />
                        {{ $site->get('phone') }}
                    </a>
                @endif
                <a class="flex items-center gap-3 hover:text-gold" href="mailto:{{ $site->get('email') }}">
                    <x-icon name="mail" class="h-4 w-4 text-gold" />
                    {{ $site->get('email') }}
                </a>
                <p class="flex items-start gap-3">
                    <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-gold" />
                    <span>{{ $site->get('address') }}<br>{{ $site->get('city') }}</span>
                </p>
                <p class="flex items-center gap-3">
                    <x-icon name="calendar" class="h-4 w-4 text-gold" />
                    {{ $site->get('hours') }}
                </p>
            </div>
        </div>
    </div>

    <div class="relative border-t border-ink/10">
        <div class="mx-auto grid max-w-[1400px] gap-4 px-5 py-6 text-[0.68rem] uppercase tracking-[0.18em] text-ink/45 sm:px-8 lg:grid-cols-3 lg:items-center lg:px-12">
            <p>© {{ now()->year }} {{ $site->get('copyright_name') }}</p>
            <div class="flex justify-start lg:justify-center">
                <x-icon name="camera" class="h-5 w-5 text-gold" />
            </div>
            <p class="lg:text-right">{{ $site->get('tagline') }}</p>
        </div>
    </div>
</footer>
