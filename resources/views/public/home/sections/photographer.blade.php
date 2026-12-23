<section class="bg-beige">
    <div class="mx-auto grid max-w-[1400px] items-center gap-10 px-5 py-20 sm:px-8 lg:grid-cols-2 lg:px-12 lg:py-28">
        <div class="overflow-hidden" data-reveal>
            <img src="{{ asset('brand/ketan-grover-owner-main.jpeg') }}" alt="{{ $site->get('owner_name') }} with his camera" class="aspect-[4/5] w-full object-cover">
        </div>
        <div data-reveal>
            <p class="eyebrow">{{ $section->eyebrow ?: 'The photographer' }}</p>
            <h2 class="title mt-4">{{ $section->heading ?: $site->get('owner_name') }}</h2>
            <div class="mt-6 space-y-5 text-base leading-8 text-ink/75">
                {!! nl2br(e($section->content('body', $aboutPage?->content('biography')))) !!}
            </div>
            @if ($site->statistics())
                <dl class="mt-8 grid grid-cols-3 gap-4 border-t border-ink/10 pt-6">
                    @foreach ($site->statistics() as $stat)
                        <div>
                            <dt class="text-[0.65rem] uppercase tracking-[0.16em] text-muted">{{ $stat['label'] }}</dt>
                            <dd class="mt-2 font-serif text-3xl">{{ $stat['value'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
            <p class="signature mt-8 text-5xl text-gold">{{ $site->get('owner_name') }}</p>
            <a href="{{ route('about') }}" class="btn btn-line-dark mt-8">{{ $section->content('link_label', 'Learn More') }}</a>
        </div>
    </div>
</section>
