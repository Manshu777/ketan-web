@php
    $site = $site ?? app(\App\Support\Site::class);
    $navigation = $navigation ?? $site->navigation();
    $socialLinks = $socialLinks ?? $site->socialLinks();
    $business = [
        '@context' => 'https://schema.org',
        '@type' => 'LocalBusiness',
        'name' => $site->name(),
        'description' => $site->get('seo_description'),
        'url' => route('home'),
        'image' => $site->logo('light'),
        'email' => $site->get('email'),
        'telephone' => $site->get('phone'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $site->get('address'),
            'addressLocality' => $site->get('city'),
            'addressCountry' => 'IN',
        ],
        'sameAs' => $socialLinks->pluck('url')->filter()->values(),
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ $site->favicon() }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600,700|manrope:400,500,600,700|great-vibes:400&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-ink: {{ $site->color('color_ink', '#101010') }};
            --brand-ink-soft: {{ $site->color('color_ink_soft', '#1C1C1C') }};
            --brand-gold: {{ $site->color('color_gold', '#C9A66B') }};
            --brand-ivory: {{ $site->color('color_ivory', '#F8F5EF') }};
            --brand-beige: {{ $site->color('color_beige', '#E8DFD2') }};
            --brand-muted: {{ $site->color('color_muted', '#929292') }};
        }
    </style>
    @stack('head')
    @hasSection('meta')
        @yield('meta')
    @else
        <x-seo />
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if ($site->analyticsId())
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $site->analyticsId() }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', @json($site->analyticsId()));
        </script>
    @endif
    <script type="application/ld+json">{!! json_encode($business, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
</head>
<body data-smooth="true" class="bg-ivory text-ink antialiased" x-data="{ menu: false, photos: false, scrolled: false }" @scroll.window="scrolled = window.scrollY > 24" :class="menu ? 'overflow-hidden' : ''" @keydown.escape.window="menu = false">
    <a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-[80] focus:bg-ivory focus:px-4 focus:py-2">Skip to content</a>
    @include('public.partials.nav')
    <main id="content">
        @yield('content')
    </main>
    @include('public.partials.footer')
    @include('public.partials.video-modal')
    @include('public.partials.booking-modal')
    <button type="button" data-back-to-top class="fixed bottom-5 right-5 z-40 flex h-11 w-11 items-center justify-center border border-ivory/30 bg-ink text-ivory opacity-0 pointer-events-none transition" aria-label="Back to top">
        <x-icon name="arrow-up" class="h-4 w-4" />
    </button>
</body>
</html>
