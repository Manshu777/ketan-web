@if ($testimonials->isNotEmpty())
<section class="bg-beige py-20 lg:py-28">
    <div class="mx-auto max-w-4xl px-5 sm:px-8">
        <p class="eyebrow text-center">{{ $section->eyebrow ?: 'Kind words' }}</p>
        <h2 class="title mt-4 text-center">{{ $section->heading ?: 'Client Notes' }}</h2>
        <div class="swiper mt-12" data-testimonial-swiper>
            <div class="swiper-wrapper">
                @foreach ($testimonials as $testimonial)
                    <figure class="swiper-slide text-center">
                        @if ($testimonial->is_sample)
                            <p class="text-[0.65rem] uppercase tracking-[0.22em] text-gold">Sample review</p>
                        @endif
                        @if ($testimonial->photoUrl())
                            <img src="{{ $testimonial->photoUrl() }}" alt="" class="mx-auto mt-6 h-16 w-16 object-cover">
                        @endif
                        <blockquote class="mt-6 font-serif text-3xl leading-snug sm:text-4xl">“{{ $testimonial->review }}”</blockquote>
                        <figcaption class="mt-6 text-sm uppercase tracking-[0.16em] text-muted">
                            {{ $testimonial->client_name }}
                            @if ($testimonial->event_type) · {{ $testimonial->event_type }} @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>
            <div class="mt-8 flex justify-center" data-testimonial-pagination></div>
        </div>
    </div>
</section>
@endif
