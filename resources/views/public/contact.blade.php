@extends('layouts.site')

@section('meta')
    <x-seo title="Contact" description="Enquire with Ketan Grover Photography about weddings, portraits, films and commercial work." />
@endsection

@section('content')
    <section class="bg-ink px-5 pb-16 pt-36 text-ivory sm:px-8 lg:px-12">
        <p class="eyebrow">Contact</p>
        <h1 class="display mt-4 max-w-3xl text-ivory">Tell us about the day.</h1>
    </section>
    <section class="bg-ivory">
        <div class="mx-auto grid max-w-[1400px] gap-16 px-5 py-16 sm:px-8 lg:grid-cols-12 lg:px-12">
            <div class="space-y-6 lg:col-span-4">
                <p class="font-serif text-4xl">{{ $site->name() }}</p>
                <p class="text-muted">{{ $site->get('owner_name') }} · {{ $site->get('owner_role') }}</p>
                <div class="space-y-3 text-sm leading-7">
                    @if ($site->phoneHref())<p><a href="{{ $site->phoneHref() }}">{{ $site->get('phone') }}</a></p>@endif
                    <p><a href="mailto:{{ $site->get('email') }}">{{ $site->get('email') }}</a></p>
                    <p>{{ $site->get('address') }}<br>{{ $site->get('city') }}</p>
                    <p>{{ $site->get('hours') }}</p>
                </div>
                <div class="flex gap-4">
                    @foreach ($socialLinks as $link)
                        <a href="{{ $link->url }}" aria-label="{{ $link->label }}" target="_blank" rel="noopener"><x-icon :name="$link->platform" class="h-5 w-5" /></a>
                    @endforeach
                </div>
            </div>
            <div class="lg:col-span-8" id="enquiry">
                @if (session('status'))
                    <p class="mb-8 border border-gold/40 bg-beige px-4 py-3 text-sm" role="status">{{ session('status') }}</p>
                @endif
                <form method="POST" action="{{ route('contact.store') }}" class="grid gap-6 sm:grid-cols-2" novalidate>
                    @csrf
                    <input type="hidden" name="started_at" value="{{ old('started_at', $startedAt) }}">
                    <div class="absolute -left-[9999px]" aria-hidden="true">
                        <label>Company<input type="text" name="company" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <label class="block">Full name
                        <input class="field" name="name" value="{{ old('name') }}" required autocomplete="name">
                        @error('name')<span class="admin-error">{{ $message }}</span>@enderror
                    </label>
                    <label class="block">Email
                        <input class="field" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')<span class="admin-error">{{ $message }}</span>@enderror
                    </label>
                    <label class="block">Phone
                        <input class="field" name="phone" value="{{ old('phone') }}" required autocomplete="tel">
                        @error('phone')<span class="admin-error">{{ $message }}</span>@enderror
                    </label>
                    <label class="block">Photography service
                        <select class="field" name="service">
                            <option value="">Select a service</option>
                            @foreach ($services as $service)
                                <option value="{{ $service->title }}" @selected(old('service') === $service->title)>{{ $service->title }}</option>
                            @endforeach
                        </select>
                        @error('service')<span class="admin-error">{{ $message }}</span>@enderror
                    </label>
                    <label class="block">Event date
                        <input class="field" type="date" name="event_date" value="{{ old('event_date') }}">
                        @error('event_date')<span class="admin-error">{{ $message }}</span>@enderror
                    </label>
                    <label class="block">Event location
                        <input class="field" name="event_location" value="{{ old('event_location') }}">
                    </label>
                    <label class="block sm:col-span-2">Estimated budget <span class="text-muted">(optional)</span>
                        <input class="field" name="budget" value="{{ old('budget') }}">
                    </label>
                    <label class="block sm:col-span-2">Message
                        <textarea class="field min-h-36" name="message" required>{{ old('message') }}</textarea>
                        @error('message')<span class="admin-error">{{ $message }}</span>@enderror
                    </label>
                    <div class="flex flex-col gap-3 sm:col-span-2 sm:flex-row">
                        <button class="btn btn-gold" type="submit">Send Enquiry</button>
                        <a class="btn btn-line-dark" target="_blank" rel="noopener" href="{{ $site->whatsappUrl('Hello, I would like to enquire about a photography booking.') }}">Enquire on WhatsApp</a>
                    </div>
                </form>
            </div>
        </div>
        @if ($site->mapEmbedUrl())
            <div class="aspect-[16/7] w-full">
                <iframe title="Location map" src="{{ $site->mapEmbedUrl() }}" class="h-full w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        @endif
    </section>
@endsection
