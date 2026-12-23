@php
    $hands = \App\Models\Media::query()->find(4);
    $sunset = \App\Models\Media::query()->find(10);
    $handsUrl = $hands?->url(1400) ?? ($homeCategories->get(0)?->coverUrl() ?? asset('brand/placeholder.svg'));
    $sunsetUrl = $sunset?->url(1200) ?? ($homeCategories->get(1)?->coverUrl() ?? $handsUrl);
    $photographyServices = [
        ['icon' => 'camera', 'label' => 'Weddings & Films'],
        ['icon' => 'users', 'label' => 'Portraits & Family'],
        ['icon' => 'clapperboard', 'label' => 'Fashion & Model'],
        ['icon' => 'store', 'label' => 'Commercial & Brands'],
    ];
@endphp
<section id="introduction" class="relative overflow-hidden bg-[#f6f1e7] text-ink" style="scroll-margin-top: 6.5rem">
    <div class="relative mx-auto grid max-w-[1400px] items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:gap-14 lg:px-12 lg:py-20">
        <div data-reveal>
            <p class="flex items-center gap-4 text-[0.72rem] uppercase tracking-[0.32em] text-gold">
                <span>{{ $section->eyebrow ?: 'About Us' }}</span>
                <span class="h-px w-16 bg-gold"></span>
            </p>

            <h2 class="mt-6 max-w-xl font-serif font-medium tracking-[-0.03em] text-ink text-[clamp(2.4rem,4.4vw,4.15rem)] leading-[1.05]">
                <span class="block">Photography Is Not</span>
                <span class="block">Just About Pictures.</span>
                <span class="block">It’s About Preserving</span>
                <span class="relative inline-block italic text-gold">
                    Feelings.
                    <svg class="absolute -bottom-1 left-0 h-3 w-full text-gold" viewBox="0 0 220 14" fill="none" aria-hidden="true">
                        <path d="M2 9C38 3 70 12 110 7c38-5 72 6 108-2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"></path>
                    </svg>
                </span>
            </h2>

            <p class="mt-7 max-w-md text-sm leading-7 text-ink/75 sm:text-base">
                {{ $section->content('body', 'Ketan Grover photographs weddings, portraits and fashion, and creates films. We work quietly, watch the light, and stay with a moment until it feels true.') }}
            </p>

            <p class="signature mt-8 text-5xl text-ink sm:text-6xl">{{ $section->content('signature', $site->get('owner_name')) }}</p>
            <div class="mt-3">
                <span class="block h-px w-14 bg-gold"></span>
                <p class="mt-3 text-[0.68rem] uppercase tracking-[0.28em] text-ink/60">{{ $site->get('owner_role', 'Photographer & Visual Storyteller') }}</p>
            </div>

            <a href="{{ $section->content('link_url', route('about')) }}" class="mt-8 inline-flex items-center gap-3 border border-gold bg-ink px-6 py-3.5 text-[0.72rem] font-semibold uppercase tracking-[0.22em] text-ivory transition hover:bg-[#1c1c1c]">
                {{ $section->content('link_label', 'About Us') }}
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <div data-reveal>
            <div class="relative mx-auto h-[430px] w-full max-w-xl sm:h-[500px]">
                <div class="absolute left-0 top-0 z-10 h-[86%] w-[68%] border border-[#c4a36a] bg-[#f6f1e7] p-1.5 sm:p-2">
                    <img src="{{ $handsUrl }}" alt="{{ $hands?->alt_text ?: 'Wedding photograph' }}" class="h-full w-full object-cover" loading="lazy" width="900" height="1120">
                </div>
                <svg class="absolute right-[2%] top-4 z-0 h-40 w-24 text-[#c4a36a] sm:h-48 sm:w-28" viewBox="0 0 120 200" fill="none" aria-hidden="true">
                    <path d="M18 188c22-42 16-84 48-132" stroke="currentColor" stroke-width="1.3"></path>
                    <path d="M48 150c22-2 40-16 52-36" stroke="currentColor" stroke-width="1.3"></path>
                    <path d="M52 124c18-14 30-22 40-40" stroke="currentColor" stroke-width="1.3"></path>
                    <path d="M44 168c-16 2-30 12-40 26" stroke="currentColor" stroke-width="1.3"></path>
                    <path d="M62 96c14-8 22-10 32-22" stroke="currentColor" stroke-width="1.2"></path>
                    <path d="M70 78c10 8 8 16 2 24" stroke="currentColor" stroke-width="1.1"></path>
                    <path d="M86 112c12 6 14 16 8 26" stroke="currentColor" stroke-width="1.1"></path>
                </svg>
                <div class="absolute bottom-0 right-0 z-20 h-[46%] w-[52%] border border-[#c4a36a] bg-[#f6f1e7] p-1.5 shadow-[0_22px_40px_rgba(48,32,12,0.16)] sm:p-2">
                    <img src="{{ $sunsetUrl }}" alt="{{ $sunset?->alt_text ?: 'Couple at sunset' }}" class="h-full w-full object-cover object-[center_42%]" loading="lazy" width="800" height="640">
                </div>
            </div>

            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-6 sm:mt-10 sm:grid-cols-4 sm:divide-x sm:divide-ink/15">
                @foreach ($photographyServices as $service)
                    <div class="flex flex-col items-center px-2 text-center">
                        <x-icon :name="$service['icon']" class="h-6 w-6 text-gold" />
                        <p class="mt-3 text-xs leading-5 text-ink/75">{!! nl2br(e(str_replace(' & ', " &\n", $service['label']))) !!}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
