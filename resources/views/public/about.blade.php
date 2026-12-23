@extends('layouts.site')

@php
    $ownerName = $site->get('owner_name', 'Ketan Grover');
    $bannerPath = $page?->content('banner_path');
    $heroImage = filled($bannerPath) ? $site->asset($bannerPath) : asset('brand/ketan-grover-owner.png');
    $portraitImage = asset('brand/ketan-grover-owner-main.jpeg');
@endphp

@section('meta')
    <x-seo :title="$page?->meta_title ?: 'About'" :description="$page?->meta_description" :image="$heroImage" />
@endsection

@push('head')
    <link rel="preload" as="image" href="{{ $heroImage }}" fetchpriority="high">
@endpush

@section('content')
    <section class="relative isolate min-h-[720px] overflow-hidden bg-[#0c0a09] text-ivory lg:min-h-[780px]">
        <div class="absolute inset-0 lg:left-[42%]">
            <img src="{{ $heroImage }}" alt="{{ $ownerName }}, photographer and visual storyteller" class="h-full w-full object-cover object-center" fetchpriority="high">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0c0a09] via-[#0c0a09]/35 to-[#0c0a09]/15 lg:bg-gradient-to-r lg:from-[#0c0a09] lg:via-[#0c0a09]/65 lg:to-[#0c0a09]/5"></div>
        </div>

        <div class="relative mx-auto flex min-h-[720px] max-w-[1400px] items-end px-5 pb-14 pt-32 sm:px-8 sm:pb-20 lg:min-h-[780px] lg:items-center lg:px-12 lg:py-36">
            <div class="max-w-3xl lg:max-w-[48rem]">
                <p class="flex items-center gap-4 text-[0.68rem] font-semibold uppercase tracking-[0.32em] text-gold" data-hero-reveal>
                    <span class="h-px w-10 bg-gold"></span>
                    About {{ $ownerName }}
                </p>
                <h1 class="mt-6 max-w-2xl font-serif text-[clamp(3.25rem,7vw,7rem)] font-medium leading-[0.88] tracking-[-0.045em] text-ivory" data-hero-reveal>
                    {{ $page?->content('banner_title', 'Photography for days worth keeping.') }}
                </h1>
                <p class="mt-7 max-w-lg text-sm leading-7 text-ivory/75 sm:text-base" data-hero-reveal>
                    Honest moments, thoughtful portraits and cinematic stories made to feel as vivid years from now as they do today.
                </p>
                <a href="#story" class="mt-8 inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.2em] text-ivory transition hover:text-gold" data-hero-reveal>
                    Discover the story
                    <span class="flex h-10 w-10 items-center justify-center rounded-full border border-ivory/30">
                        <x-icon name="chevron-down" class="h-4 w-4" />
                    </span>
                </a>
            </div>
        </div>

        <p class="absolute bottom-16 right-8 hidden origin-bottom-right rotate-90 text-[0.6rem] uppercase tracking-[0.3em] text-ivory/45 lg:block">Photographer & Visual Storyteller</p>
    </section>

    <section id="story" class="overflow-hidden bg-ivory py-20 sm:py-24 lg:py-32">
        <div class="mx-auto grid max-w-[1400px] items-center gap-14 px-5 sm:px-8 lg:grid-cols-12 lg:gap-20 lg:px-12">
            <div class="relative lg:col-span-6" data-reveal>
                <div class="mr-8 overflow-hidden sm:mr-16">
                    <img src="{{ $portraitImage }}" alt="Portrait of {{ $ownerName }}" class="aspect-[4/5] w-full object-cover object-center">
                </div>
                <div class="absolute -bottom-8 right-0 flex aspect-square w-32 items-center justify-center bg-gold p-5 text-center sm:w-40">
                    <p class="font-serif text-xl leading-tight text-ink sm:text-2xl">Stories over poses.<br><span class="italic">Always.</span></p>
                </div>
                <p class="absolute -left-2 top-8 hidden origin-top-left -rotate-90 text-[0.6rem] uppercase tracking-[0.28em] text-muted sm:block">Behind the lens</p>
            </div>

            <div class="lg:col-span-6" data-reveal>
                <p class="eyebrow">Meet the photographer</p>
                <h2 class="mt-4 font-serif text-[clamp(2.8rem,5vw,5rem)] font-medium leading-[0.92] tracking-[-0.04em]">
                    Attention is where every <span class="italic text-gold">good photograph</span> begins.
                </h2>
                <div class="mt-8 max-w-xl whitespace-pre-line text-base leading-8 text-ink/70">{{ $page?->content('biography', 'Ketan Grover photographs weddings, families, fashion and commercial work with a cinematic, editorial eye. The work is unhurried: watch first, then frame what feels honest.') }}</div>

                @if ($site->statistics())
                    <dl class="mt-10 grid grid-cols-3 gap-4 border-y border-ink/10 py-7">
                        @foreach ($site->statistics() as $stat)
                            <div>
                                <dd class="font-serif text-3xl leading-none sm:text-4xl">{{ $stat['value'] }}</dd>
                                <dt class="mt-2 text-[0.6rem] uppercase tracking-[0.16em] text-muted">{{ $stat['label'] }}</dt>
                            </div>
                        @endforeach
                    </dl>
                @endif

                <div class="mt-9 flex items-end justify-between gap-6 border-t border-ink/10 pt-7">
                    <div>
                        <p class="signature text-5xl text-gold">{{ $ownerName }}</p>
                        <p class="mt-2 text-[0.65rem] uppercase tracking-[0.2em] text-muted">{{ $site->get('owner_role') }}</p>
                    </div>
                    <span class="hidden h-px flex-1 bg-ink/10 sm:block"></span>
                </div>
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden bg-ink py-20 text-ivory sm:py-24 lg:py-32">
        <div class="pointer-events-none absolute -right-10 top-0 font-serif text-[18rem] leading-none text-ivory/[0.025]">K</div>
        <div class="relative mx-auto grid max-w-[1400px] gap-14 px-5 sm:px-8 lg:grid-cols-2 lg:gap-24 lg:px-12">
            <article data-reveal>
                <p class="eyebrow">Our story</p>
                <h2 class="mt-5 font-serif text-4xl leading-tight tracking-[-0.03em] sm:text-5xl">Made for moments that deserve more than a hurried album.</h2>
                <div class="mt-7 whitespace-pre-line leading-8 text-ivory/65">{{ $page?->content('studio_story', 'Ketan Grover Photography was built for celebrations and portraits that deserve more than a hurried album.') }}</div>
            </article>
            <article class="border-t border-ivory/15 pt-10 lg:border-l lg:border-t-0 lg:pl-20 lg:pt-0" data-reveal>
                <p class="eyebrow">Philosophy</p>
                <blockquote class="mt-5 font-serif text-3xl italic leading-snug text-ivory sm:text-4xl">“Photography is not just about pictures. It is about preserving feelings.”</blockquote>
                <div class="mt-7 whitespace-pre-line leading-8 text-ivory/65">{{ $page?->content('philosophy', 'We stay close enough to notice a look across a room, and far enough to let the day unfold.') }}</div>
            </article>
        </div>
    </section>

    <section class="bg-beige py-20 sm:py-24 lg:py-28">
        <div class="mx-auto max-w-[1400px] px-5 sm:px-8 lg:px-12">
            <div class="max-w-2xl" data-reveal>
                <p class="eyebrow">What guides us</p>
                <h2 class="title mt-4">A considered way of seeing.</h2>
            </div>
            <div class="mt-12 grid gap-px overflow-hidden border border-ink/10 bg-ink/10 lg:grid-cols-3">
                @foreach (['mission' => ['01', 'Mission'], 'vision' => ['02', 'Vision'], 'journey' => ['03', 'Journey']] as $key => [$number, $label])
                    <article class="group bg-beige p-7 transition duration-300 hover:bg-ivory sm:p-10" data-reveal>
                        <div class="flex items-center justify-between">
                            <span class="text-[0.65rem] font-semibold tracking-[0.2em] text-gold">{{ $number }}</span>
                            <span class="h-2 w-2 rounded-full border border-gold transition group-hover:bg-gold"></span>
                        </div>
                        <h3 class="mt-14 font-serif text-4xl">{{ $label }}</h3>
                        <p class="mt-5 leading-8 text-ink/65">{{ $page?->content($key) }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if (filled($page?->content('approach')) || filled($page?->content('equipment')))
        <section class="bg-ivory py-20 sm:py-24">
            <div class="mx-auto grid max-w-[1400px] gap-12 px-5 sm:px-8 lg:grid-cols-12 lg:px-12">
                <div class="lg:col-span-4" data-reveal>
                    <p class="eyebrow">The process</p>
                    <h2 class="mt-4 font-serif text-5xl leading-[0.95] tracking-[-0.04em]">Planned with care.<br><span class="italic text-gold">Felt in the moment.</span></h2>
                </div>
                <div class="grid gap-10 lg:col-span-7 lg:col-start-6 lg:grid-cols-2">
                    @if (filled($page?->content('approach')))
                        <article class="border-t border-ink/15 pt-6" data-reveal>
                            <h3 class="font-serif text-3xl">Creative approach</h3>
                            <p class="mt-4 leading-8 text-ink/65">{{ $page->content('approach') }}</p>
                        </article>
                    @endif
                    @if (filled($page?->content('equipment')))
                        <article class="border-t border-ink/15 pt-6" data-reveal>
                            <h3 class="font-serif text-3xl">Equipment</h3>
                            <p class="mt-4 leading-8 text-ink/65">{{ $page->content('equipment') }}</p>
                        </article>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($behindTheScenes->isNotEmpty())
        <section class="bg-ivory pb-20 sm:pb-24 lg:pb-32">
            <div class="mx-auto max-w-[1600px] px-5 sm:px-8 lg:px-12">
                <div class="flex flex-col justify-between gap-5 border-t border-ink/10 pt-12 sm:flex-row sm:items-end" data-reveal>
                    <div>
                        <p class="eyebrow">Unscripted</p>
                        <h2 class="title mt-4">Behind the scenes.</h2>
                    </div>
                    <p class="max-w-sm text-sm leading-7 text-ink/60">The people, preparation and quiet work surrounding every finished frame.</p>
                </div>
                <div class="mt-10 columns-2 gap-3 md:columns-4">
                    @foreach ($behindTheScenes as $photo)
                        <div class="mb-3 break-inside-avoid overflow-hidden" data-reveal>
                            <x-media-image :media="$photo" class="w-full object-cover transition duration-700 hover:scale-[1.02]" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($team->isNotEmpty())
        <section class="bg-beige py-20 sm:py-24">
            <div class="mx-auto max-w-[1400px] px-5 sm:px-8 lg:px-12">
                <div class="max-w-2xl" data-reveal>
                    <p class="eyebrow">The people behind the pictures</p>
                    <h2 class="title mt-4">Meet the team.</h2>
                </div>
                <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($team as $member)
                        <article class="group" data-reveal>
                            <div class="overflow-hidden bg-ink/5">
                                <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}" class="aspect-[4/5] w-full object-cover transition duration-700 group-hover:scale-[1.025]">
                            </div>
                            <div class="border-b border-ink/15 py-5">
                                <h3 class="font-serif text-3xl">{{ $member->name }}</h3>
                                <p class="mt-1 text-[0.65rem] uppercase tracking-[0.18em] text-gold">{{ $member->role }}</p>
                                @if ($member->bio)
                                    <p class="mt-4 text-sm leading-7 text-ink/65">{{ $member->bio }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($featured->isNotEmpty())
        <section class="bg-ink py-20 text-ivory sm:py-24 lg:py-28">
            <div class="mx-auto max-w-[1600px] px-5 sm:px-8 lg:px-12">
                <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end" data-reveal>
                    <div>
                        <p class="eyebrow">Selected photographs</p>
                        <h2 class="title mt-4 text-ivory">A few stories, beautifully told.</h2>
                    </div>
                    <a href="{{ route('photos.index') }}" class="inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-ivory transition hover:text-gold">
                        Explore the portfolio
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
                <div class="mt-10 grid grid-cols-2 gap-3 md:grid-cols-3">
                    @foreach ($featured as $photo)
                        <div class="overflow-hidden" data-reveal>
                            <x-media-image :media="$photo" class="aspect-[4/5] w-full object-cover transition duration-700 hover:scale-[1.025]" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('public.partials.booking', ['image' => $featured->first()?->imageUrl()])
@endsection
