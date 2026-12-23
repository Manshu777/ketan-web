<section data-homepage-hero class="relative isolate min-h-svh overflow-hidden bg-[#0c0a09] text-ivory">
    <div class="pointer-events-none absolute -right-24 top-10 h-[28rem] w-[28rem] rounded-full bg-amber-700/20 blur-3xl"></div>

    <div class="pointer-events-none absolute inset-x-0 top-0 h-[48vh] sm:h-[54vh] lg:inset-y-0 lg:left-[42%] lg:right-0 lg:h-full lg:w-auto">
        <picture>
            @if ($heroSlide?->mobileImageUrl())
                <source media="(max-width: 639px)" srcset="{{ $heroSlide->mobileImageUrl() }}">
            @endif
            <img
                src="{{ $heroImage }}"
                alt="{{ $heroSlide?->alt_text ?: 'Ketan Grover, photographer' }}"
                class="h-full w-full object-cover object-[center_30%] lg:object-[58%_center]"
                fetchpriority="high"
                onerror="this.onerror=null; this.src='{{ asset('brand/ketan-grover-owner.png') }}'"
            >
        </picture>
        <div class="hero-photo-fade absolute inset-0"></div>
    </div>

    <div class="relative z-10 mx-auto flex min-h-svh max-w-[1600px] flex-col justify-end px-5 pb-8 pt-[46vh] sm:px-8 sm:pt-[50vh] lg:justify-center lg:px-10 lg:pb-12 lg:pt-28">
        <div class="max-w-xl lg:max-w-[34rem] xl:max-w-[40rem]">
            <p class="flex items-center gap-4 text-[0.68rem] uppercase tracking-[0.28em] text-ivory/80 sm:text-xs" data-hero-reveal>
                <span>Professional Photographer &amp; Visual Storyteller</span>
                <span class="hidden h-px w-16 bg-gold sm:block"></span>
            </p>

            <h1 class="mt-5 font-serif font-medium tracking-[-0.03em] text-ivory text-[clamp(2.55rem,4.6vw,4.45rem)] leading-[1.05]" data-hero-reveal>
                <span class="block">Capturing Moments.</span>
                <span class="block">Creating Timeless</span>
                <span class="relative inline-block italic text-gold">
                    Memories.
                    <svg class="absolute -bottom-1 left-0 h-3 w-full text-gold" viewBox="0 0 220 14" fill="none" aria-hidden="true">
                        <path d="M2 9C38 3 70 12 110 7c38-5 72 6 108-2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"></path>
                    </svg>
                </span>
            </h1>

            <p class="mt-6 max-w-md text-sm leading-7 text-ivory/75 sm:text-[0.95rem]" data-hero-reveal>
                We capture beautiful moments, emotions and memories through creative photography and cinematic videography. From weddings to professional portfolios, we bring every vision to life.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-center" data-hero-reveal>
                <a href="{{ route('photos.index') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-gold px-6 py-3.5 text-sm font-semibold text-ink transition hover:bg-[#ddc08a]">
                    Explore Portfolio
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
                <a href="{{ route('contact') }}#enquiry" class="inline-flex items-center justify-center gap-2 rounded-full border border-gold/80 px-6 py-3.5 text-sm font-semibold text-ivory transition hover:bg-gold hover:text-ink">
                    Book a Shoot
                    <x-icon name="camera" class="h-4 w-4" />
                </a>
            </div>

            <div class="mt-10 grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-4 sm:gap-6" data-hero-reveal>
                <div>
                    <x-icon name="camera" class="h-6 w-6 text-gold" />
                    <p class="mt-2 text-xs leading-5 text-ivory/80">Weddings<br>&amp; Films</p>
                </div>
                <div>
                    <x-icon name="video" class="h-6 w-6 text-gold" />
                    <p class="mt-2 text-xs leading-5 text-ivory/80">Pre-Wedding<br>Shoots</p>
                </div>
                <div>
                    <x-icon name="users" class="h-6 w-6 text-gold" />
                    <p class="mt-2 text-xs leading-5 text-ivory/80">Portraits<br>&amp; Family</p>
                </div>
                <div>
                    <x-icon name="clapperboard" class="h-6 w-6 text-gold" />
                    <p class="mt-2 text-xs leading-5 text-ivory/80">Commercial<br>&amp; Brands</p>
                </div>
            </div>

            <a href="#introduction" class="mt-8 inline-flex items-center gap-3 text-xs text-ivory/60 transition hover:text-gold" data-hero-reveal>
                <span class="flex h-9 w-6 items-start justify-center rounded-full border border-ivory/35 pt-1.5">
                    <span class="h-1.5 w-1 rounded-full bg-ivory/80"></span>
                </span>
                Scroll to Explore
            </a>
        </div>
    </div>
</section>
