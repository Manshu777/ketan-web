<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') — {{ $site->name() }}</title>
    <link rel="icon" href="{{ $site->favicon() }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:500,600|manrope:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ivory text-ink" x-data="{ sidebar: false }">
    <div class="min-h-screen lg:grid lg:grid-cols-[260px_1fr]">
        <aside class="fixed inset-y-0 left-0 z-40 w-[260px] overflow-y-auto bg-ink text-ivory transition lg:static" :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">
            <a href="{{ route('admin.dashboard') }}" class="block px-6 py-7">
                <img src="{{ $site->logo('light') }}" alt="{{ $site->name() }}" class="h-10 w-auto">
            </a>
            <nav class="space-y-1 px-3 pb-10 text-sm">
                @foreach ([
                    ['admin.dashboard', 'Dashboard', 'layout-dashboard'],
                    ['admin.categories.index', 'Categories', 'image'],
                    ['admin.media.index', 'Photographs', 'camera'],
                    ['admin.videos.index', 'Videos', 'film'],
                    ['admin.hero-slides.index', 'Hero', 'image'],
                    ['admin.homepage.edit', 'Homepage', 'layout-dashboard'],
                    ['admin.about.edit', 'About', 'users'],
                    ['admin.enquiries.index', 'Enquiries', 'message-square'],
                    ['admin.testimonials.index', 'Testimonials', 'star'],
                    ['admin.team.index', 'Team', 'users'],
                    ['admin.services.index', 'Services', 'camera'],
                ] as [$route, $label, $icon])
                    <a href="{{ route($route) }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs(str_replace('.index', '.*', str_replace('.edit', '.*', $route))) || request()->routeIs($route) ? 'bg-white/10 text-gold' : 'text-ivory/75 hover:text-ivory' }}">
                        <x-icon :name="$icon" class="h-4 w-4" />
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.settings.edit') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.settings.*') ? 'bg-white/10 text-gold' : 'text-ivory/75' }}"><x-icon name="settings" class="h-4 w-4" /> Settings</a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3 py-2.5 {{ request()->routeIs('admin.users.*') ? 'bg-white/10 text-gold' : 'text-ivory/75' }}"><x-icon name="users" class="h-4 w-4" /> Accounts</a>
                    <a href="{{ route('admin.activity.index') }}" class="flex items-center gap-3 px-3 py-2.5 text-ivory/75"><x-icon name="clock" class="h-4 w-4" /> Activity</a>
                @endif
            </nav>
        </aside>
        <div class="min-w-0">
            <header class="flex items-center justify-between border-b border-beige bg-ivory/90 px-4 py-4 sm:px-8">
                <button type="button" class="lg:hidden" @click="sidebar = !sidebar" aria-label="Open admin menu"><x-icon name="menu" class="h-5 w-5" /></button>
                <p class="font-serif text-2xl">@yield('title', 'Admin')</p>
                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('home') }}" class="hidden text-muted hover:text-ink sm:inline" target="_blank">View site</a>
                    <a href="{{ route('admin.profile.edit') }}">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="text-muted" type="submit">Sign out</button></form>
                </div>
            </header>
            <main class="px-4 py-6 sm:px-8 sm:py-8">
                @if (session('status'))
                    <p class="mb-6 border border-gold/40 bg-beige px-4 py-3 text-sm" role="status">{{ session('status') }}</p>
                @endif
                @if ($errors->any())
                    <div class="mb-6 border border-red-200 bg-white px-4 py-3 text-sm text-red-800">
                        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    <div class="fixed inset-0 z-30 bg-ink/40 lg:hidden" x-show="sidebar" @click="sidebar = false" style="display: none;"></div>
</body>
</html>
