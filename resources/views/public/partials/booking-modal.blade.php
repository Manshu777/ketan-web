<div x-data="{ open: {{ old('booking_popup') ? 'true' : 'false' }}, step: {{ old('booking_popup') ? '3' : '1' }}, interest: {{ Js::from(old('service', '')) }}, eventDate: {{ Js::from(old('event_date', '')) }}, location: {{ Js::from(old('event_location', '')) }} }" x-init="if (!open && sessionStorage.getItem('booking_popup_seen') !== '1') { const hero = document.querySelector('[data-homepage-hero]'); const sections = hero ? [...hero.parentElement.children].filter((element) => element.matches('section')) : []; const heroIndex = sections.indexOf(hero); const triggerSection = sections[heroIndex + 4]; if (triggerSection) { const showAfterThreeSections = () => { if (window.scrollY < triggerSection.offsetTop) return; window.removeEventListener('scroll', showAfterThreeSections); open = true; sessionStorage.setItem('booking_popup_seen', '1') }; window.addEventListener('scroll', showAfterThreeSections, { passive: true }); showAfterThreeSections() } }" @booking-open.window="open = true; step = 1; sessionStorage.setItem('booking_popup_seen', '1')" @keydown.escape.window="open = false" x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center bg-black/80 p-3 backdrop-blur-md sm:p-6" role="dialog" aria-modal="true" aria-labelledby="booking-title">
    <div @click.outside="open = false" class="relative max-h-[94vh] w-full max-w-4xl overflow-y-auto rounded-[2rem] border border-gold/20 bg-[#120e0b] text-ivory shadow-2xl shadow-black/60">
        <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-gold/10 blur-3xl"></div>
        <button type="button" @click="open = false" class="absolute right-4 top-4 z-10 inline-flex h-10 w-10 items-center justify-center rounded-full border border-ivory/15 bg-black/20 text-ivory/70 transition hover:border-gold hover:text-gold" aria-label="Close booking form"><x-icon name="x" class="h-5 w-5" /></button>
        <div class="border-b border-ivory/10 px-6 py-6 sm:px-9">
            <p class="text-[0.62rem] font-semibold uppercase tracking-[0.25em] text-gold">Book a Shoot</p>
            <h2 id="booking-title" class="mt-2 pr-12 font-serif text-3xl sm:text-5xl">Let’s capture your <span class="italic text-gold">story.</span></h2>
            <div class="mt-5 grid grid-cols-3 gap-2">
                @foreach ([1 => 'Interest', 2 => 'Date & location', 3 => 'Your details'] as $number => $label)
                    <div class="border-t pt-2 text-[0.6rem] uppercase tracking-[0.12em]" :class="step >= {{ $number }} ? 'border-gold text-gold' : 'border-ivory/15 text-ivory/35'">0{{ $number }} <span class="hidden sm:inline">{{ $label }}</span></div>
                @endforeach
            </div>
        </div>

        <form method="POST" action="{{ route('contact.store') }}" class="px-6 py-7 sm:px-9">
            @csrf
            <input type="hidden" name="booking_popup" value="1">
            <input type="hidden" name="started_at" value="{{ old('started_at', now()->timestamp) }}">
            <input type="text" name="company" value="" class="absolute -left-[9999px]" tabindex="-1" autocomplete="off" aria-hidden="true">

            <div x-show="step === 1">
                <p class="font-serif text-2xl">What are you interested in?</p>
                <p class="mb-5 mt-1 text-sm text-ivory/50">Choose one option to personalise your enquiry.</p>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @foreach ($bookingCategories ?? collect() as $category)
                        <label class="group relative min-h-32 cursor-pointer overflow-hidden rounded-2xl border border-ivory/10 transition has-[:checked]:border-gold has-[:checked]:ring-2 has-[:checked]:ring-gold/25">
                            <input type="radio" name="service" value="{{ $category->name }}" x-model="interest" class="peer sr-only" @checked(old('service') === $category->name) required>
                            <img src="{{ $category->coverUrl() }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-55 transition duration-500 group-hover:scale-105 group-hover:opacity-70">
                            <span class="absolute inset-0 bg-gradient-to-t from-black via-black/30 to-transparent"></span>
                            <span class="relative flex min-h-32 items-end p-3"><span class="font-serif text-lg leading-tight">{{ $category->name }}</span></span>
                        </label>
                    @endforeach
                </div>
                @error('service')<p class="mt-3 text-sm text-red-300">{{ $message }}</p>@enderror
                <button type="button" @click="if (interest) step = 2" :class="interest ? '' : 'opacity-40'" class="btn btn-gold mt-6 w-full rounded-full">Continue to date & location <x-icon name="arrow-right" class="h-4 w-4" /></button>
            </div>

            <div x-show="step === 2" x-cloak>
                <p class="font-serif text-2xl">When and where?</p>
                <p class="mb-5 mt-1 text-sm text-ivory/50">Share your preferred date and event city or venue.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="rounded-2xl border border-ivory/10 bg-ivory/5 p-4 text-sm text-ivory/60"><span class="flex items-center gap-2"><x-icon name="calendar" class="h-4 w-4 text-gold" /> Preferred date</span><input type="date" name="event_date" x-model="eventDate" value="{{ old('event_date') }}" min="{{ now()->toDateString() }}" class="mt-3 w-full border-0 bg-transparent p-0 text-lg text-ivory [color-scheme:dark]" required></label>
                    <label class="rounded-2xl border border-ivory/10 bg-ivory/5 p-4 text-sm text-ivory/60"><span class="flex items-center gap-2"><x-icon name="map-pin" class="h-4 w-4 text-gold" /> Event location</span><input name="event_location" x-model="location" value="{{ old('event_location') }}" placeholder="City or venue" class="mt-3 w-full border-0 bg-transparent p-0 text-lg text-ivory placeholder:text-ivory/25" required></label>
                </div>
                <div x-show="eventDate" x-transition class="mt-4 flex items-start gap-3 rounded-2xl border border-gold/20 bg-gold/10 p-4"><span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gold text-ink"><x-icon name="calendar" class="h-4 w-4" /></span><div><p class="text-sm font-semibold text-gold">Availability request ready</p><p class="mt-1 text-xs leading-5 text-ivory/55">We’ll check this date and personally confirm availability after you submit.</p></div></div>
                @error('event_date')<p class="mt-3 text-sm text-red-300">{{ $message }}</p>@enderror
                @error('event_location')<p class="mt-3 text-sm text-red-300">{{ $message }}</p>@enderror
                <div class="mt-6 flex gap-3"><button type="button" @click="step = 1" class="btn btn-line flex-1 rounded-full">Back</button><button type="button" @click="if (eventDate && location) step = 3" :class="eventDate && location ? '' : 'opacity-40'" class="btn btn-gold flex-1 rounded-full">Continue</button></div>
            </div>

            <div x-show="step === 3" x-cloak>
                <p class="font-serif text-2xl">How can we reach you?</p>
                <p class="mt-1 text-sm text-ivory/50">We’ll contact you to confirm availability and discuss the details.</p>
                <div class="mb-5 mt-4 flex flex-wrap gap-2 text-xs"><span class="rounded-full bg-gold/10 px-3 py-2 text-gold" x-text="interest"></span><span class="rounded-full bg-ivory/5 px-3 py-2 text-ivory/60" x-text="eventDate"></span><span class="rounded-full bg-ivory/5 px-3 py-2 text-ivory/60" x-text="location"></span></div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="text-xs uppercase tracking-[0.12em] text-ivory/45">Full name<input name="name" value="{{ old('name') }}" placeholder="Your name" class="mt-2 w-full rounded-xl border border-ivory/15 bg-ivory/5 px-4 py-3 text-base normal-case tracking-normal text-ivory placeholder:text-ivory/25" required autocomplete="name"></label>
                    <label class="text-xs uppercase tracking-[0.12em] text-ivory/45">Email address<input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" class="mt-2 w-full rounded-xl border border-ivory/15 bg-ivory/5 px-4 py-3 text-base normal-case tracking-normal text-ivory placeholder:text-ivory/25" required autocomplete="email"></label>
                    <label class="text-xs uppercase tracking-[0.12em] text-ivory/45 sm:col-span-2">Phone number<input name="phone" value="{{ old('phone') }}" placeholder="+91 98765 43210" class="mt-2 w-full rounded-xl border border-ivory/15 bg-ivory/5 px-4 py-3 text-base normal-case tracking-normal text-ivory placeholder:text-ivory/25" required autocomplete="tel"></label>
                    <input type="hidden" name="message" value="Booking availability request submitted from the website.">
                </div>
                @if ($errors->any())<p class="mt-3 text-sm text-red-300">Please check your details and try again.</p>@endif
                <div class="mt-6 flex gap-3"><button type="button" @click="step = 2" class="btn btn-line flex-1 rounded-full">Back</button><button type="submit" class="btn btn-gold flex-1 rounded-full">Send Enquiry</button></div>
            </div>
        </form>
    </div>
</div>
