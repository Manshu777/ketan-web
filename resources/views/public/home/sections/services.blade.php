{{-- <section class="bg-ivory py-20 lg:py-28">
    <div class="mx-auto max-w-[1400px] px-5 sm:px-8 lg:px-12">
        <div data-reveal>
            <p class="eyebrow">{{ $section->eyebrow ?: 'Services' }}</p>
            <h2 class="title mt-4 max-w-2xl">{{ $section->heading ?: 'Photography & Film' }}</h2>
        </div>
        <div class="mt-12 divide-y divide-ink/10 border-y border-ink/10">
            @foreach ($services as $service)
                <article class="grid items-center gap-6 py-8 md:grid-cols-[180px_1fr_auto]" data-reveal>
                    <img src="{{ $service->imageUrl() }}" alt="" class="aspect-[4/3] w-full object-cover md:h-28 md:w-44">
                    <div>
                        <h3 class="font-serif text-3xl">{{ $service->title }}</h3>
                        <p class="mt-3 max-w-2xl text-sm leading-7 text-ink/70">{{ $service->description }}</p>
                    </div>
                    <a href="{{ $service->cta_url ?: route('contact') }}" class="text-[0.72rem] uppercase tracking-[0.2em] text-gold">{{ $service->cta_label ?: 'Enquire' }}</a>
                </article>
            @endforeach
        </div>
    </div>
</section> --}}
