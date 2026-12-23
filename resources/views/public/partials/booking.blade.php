@php
    $heading = $heading ?? "Let's Create Something Beautiful.";
    $body = $body ?? 'Every picture tells a story. Let us capture yours.';
    $whatsapp = $site->whatsappUrl('Hello Ketan Grover Photography, I would like to enquire about a shoot.');
@endphp
<section class="relative isolate overflow-hidden bg-[#120e0b] text-ivory">
    @if (!empty($image))
        <div class="absolute inset-x-0 top-0 h-[46vh] lg:inset-y-0 lg:left-auto lg:right-0 lg:h-full lg:w-[56%]">
            <img src="{{ $image }}" alt="" class="h-full w-full object-cover object-[center_30%]" data-parallax>
            <div class="absolute inset-0 bg-gradient-to-b from-[#120e0b]/30 via-[#120e0b]/20 to-[#120e0b] lg:bg-gradient-to-r lg:from-[#120e0b] lg:via-[#120e0b]/55 lg:to-transparent"></div>
        </div>
    @endif

    <div class="relative mx-auto flex min-h-[560px] max-w-[1400px] flex-col justify-end px-5 pb-14 pt-[40vh] sm:px-8 lg:min-h-[520px] lg:justify-center lg:px-12 lg:py-24 lg:pt-24">
        <div class="max-w-xl">
            <p class="flex items-center gap-4 text-[0.72rem] uppercase tracking-[0.32em] text-gold">
                <span>Book a Shoot</span>
                <span class="h-px w-16 bg-gold"></span>
            </p>
            <h2 class="mt-5 font-serif font-medium tracking-[-0.03em] text-ivory text-[clamp(2.6rem,5vw,4.5rem)] leading-[1.02]">
                <span class="block">Let’s Create</span>
                <span class="block">Something <span class="italic text-gold">Beautiful.</span></span>
            </h2>
            <p class="mt-5 max-w-md text-sm leading-7 text-ivory/75 sm:text-base">{{ $body }}</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <button type="button" @click="$dispatch('booking-open')" class="inline-flex items-center justify-center gap-2 rounded-md bg-gold px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#ddc08a]">
                    <x-icon name="camera" class="h-4 w-4" />
                    Book Your Shoot
                </button>
                @if ($whatsapp)
                    <a href="{{ $whatsapp }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-ivory/35 px-5 py-3 text-sm font-semibold text-ivory transition hover:border-gold hover:text-gold" target="_blank" rel="noopener">
                        <x-icon name="whatsapp" class="h-4 w-4" />
                        WhatsApp Enquiry
                    </a>
                @endif
                <a href="{{ route('contact') }}" class="inline-flex items-center justify-center gap-2 rounded-md border border-ivory/35 px-5 py-3 text-sm font-semibold text-ivory transition hover:border-gold hover:text-gold">
                    <x-icon name="mail" class="h-4 w-4" />
                    Contact Us
                </a>
            </div>
        </div>
    </div>
</section>
