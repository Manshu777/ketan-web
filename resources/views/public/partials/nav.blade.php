@php
    $navSocial = $socialLinks
        ->whereIn('platform', ['instagram', 'facebook', 'youtube', 'whatsapp'])
        ->map(fn ($link) => [
            'platform' => $link->platform,
            'label' => $link->label,
            'url' => $link->url,
        ])
        ->values();
    $navLink = 'text-[0.95rem] font-medium text-ivory/80 transition hover:text-ivory';
    $navActive = 'relative text-[0.95rem] font-medium text-gold after:absolute after:-bottom-2 after:left-0 after:h-[2px] after:w-full after:rounded-full after:bg-gold';
@endphp
<header class="fixed inset-x-0 top-0 z-50 transition-colors duration-300" :class="scrolled || menu ? 'bg-[#0c0a09]/92 backdrop-blur-md' : 'bg-transparent'">
    <div class="mx-auto grid h-[4.5rem] max-w-[1600px] grid-cols-[1fr_auto] items-center gap-4 px-4 sm:px-6 lg:h-[5.25rem] lg:grid-cols-[auto_1fr_auto] lg:px-10">
        <a href="{{ route('home') }}" class="relative z-50 block w-fit shrink-0" aria-label="{{ $site->name() }}">
            <img src="{{ asset('brand/ketan-grover-logo.png') }}" alt="{{ $site->name() }}" class="h-11 w-auto object-contain object-left mix-blend-screen sm:h-14 lg:h-16">
        </a>

        <nav class="hidden items-center justify-center gap-8 lg:flex xl:gap-10" aria-label="Primary">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? $navActive : $navLink }}">Home</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? $navActive : $navLink }}">About</a>
            <div class="relative" @mouseenter="photos = true" @mouseleave="photos = false" @keydown.escape="photos = false">
                <a href="{{ route('photos.index') }}" class="inline-flex items-center gap-1.5 {{ request()->routeIs('photos.*') ? $navActive : $navLink }}" @focus="photos = true">
                    Photos
                    <x-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform duration-200" ::class="photos ? 'rotate-180' : ''" />
                </a>
                <div x-show="photos" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-2 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-2 opacity-0" class="absolute left-1/2 top-full z-50 w-[min(960px,92vw)] -translate-x-1/2 pt-6">
                    <div class="overflow-hidden rounded-2xl border border-black/5 bg-ivory text-ink shadow-2xl shadow-black/25">
                        <div class="flex items-center justify-between border-b border-ink/10 px-8 py-5">
                            <div>
                                <p class="text-[0.65rem] font-semibold uppercase tracking-[0.24em] text-gold">Our portfolio</p>
                                <p class="mt-1 font-serif text-2xl leading-none">Explore our photography</p>
                            </div>
                            <a href="{{ route('photos.index') }}" class="group inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-ink/65 transition hover:text-gold">
                                View all photos
                                <x-icon name="arrow-up-right" class="h-4 w-4 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                            </a>
                        </div>
                        @php
                            $navigationColumns = [collect(), collect(), collect()];
                            $columnWeights = [0, 0, 0];
                            $weightedNavigation = $navigation->map(function ($category) {
                                $itemCount = $category->children->sum(fn ($child) => 1 + $child->children->count());

                                return ['category' => $category, 'weight' => 4 + $itemCount];
                            })->sortByDesc('weight');

                            foreach ($weightedNavigation as $item) {
                                $shortestColumn = array_search(min($columnWeights), $columnWeights, true);
                                $navigationColumns[$shortestColumn]->push($item['category']);
                                $columnWeights[$shortestColumn] += $item['weight'];
                            }
                        @endphp
                        <div class="portfolio-menu-scroll h-[min(58vh,500px)] touch-pan-y overflow-y-scroll overscroll-contain px-8 py-7 pr-5" @wheel.stop>
                            <div class="grid grid-cols-3 items-start gap-x-10 xl:gap-x-12">
                                @foreach ($navigationColumns as $column)
                                    <div class="space-y-7">
                                        @foreach ($column as $category)
                                            <div class="border-l border-gold/35 pl-4">
                                                <a href="{{ route('photos.show', $category) }}" class="font-serif text-[1.35rem] font-semibold leading-tight text-gold transition hover:text-ink">{{ $category->name }}</a>
                                                @if ($category->children->isNotEmpty())
                                                    <div class="mt-3 space-y-2">
                                                        @foreach ($category->children as $child)
                                                            <a href="{{ route('photos.show', $child) }}" class="block text-sm font-medium leading-5 text-ink/70 transition hover:translate-x-0.5 hover:text-gold">{{ $child->name }}</a>
                                                            @foreach ($child->children as $nested)
                                                                <a href="{{ route('photos.show', $nested) }}" class="block pl-3 text-xs leading-5 text-ink/50 transition hover:text-gold">{{ $nested->name }}</a>
                                                            @endforeach
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? $navActive : $navLink }}">Contact</a>
        </nav>

        <div class="relative z-50 flex items-center justify-end gap-2 sm:gap-3">
            <div class="hidden items-center gap-2 md:flex">
                @foreach ($navSocial as $link)
                    <a href="{{ $link['url'] }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-ivory/25 text-ivory/90 transition hover:border-gold hover:text-gold" aria-label="{{ $link['label'] }}" target="_blank" rel="noopener">
                        <x-icon :name="$link['platform']" class="h-4 w-4" />
                    </a>
                @endforeach
            </div>
            <button type="button" @click="$dispatch('booking-open')" class="hidden items-center gap-2 rounded-full bg-gold px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-[#ddc08a] sm:inline-flex">
                Book a Shoot
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </button>
            <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-ivory/20 bg-ivory/5 text-ivory transition hover:border-gold hover:text-gold lg:hidden" @click="menu = !menu" :aria-expanded="menu.toString()" :aria-label="menu ? 'Close menu' : 'Open menu'" aria-controls="mobile-navigation">
                <x-icon name="menu" class="h-6 w-6" x-show="!menu" />
                <x-icon name="x" class="h-6 w-6" x-show="menu" x-cloak />
            </button>
        </div>
    </div>

    <div id="mobile-navigation" x-show="menu" x-cloak x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100" x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0" class="fixed inset-0 z-40 h-dvh overflow-y-auto overscroll-contain bg-[#0c0a09] text-ivory lg:hidden">
        <div class="flex min-h-full flex-col px-5 pb-6 pt-24 sm:px-8 sm:pt-28">
            <div class="mb-5 flex items-center gap-3">
                <span class="h-px w-8 bg-gold"></span>
                <p class="text-[0.62rem] font-semibold uppercase tracking-[0.3em] text-gold">Menu</p>
            </div>

            <nav class="divide-y divide-ivory/10 border-y border-ivory/10" aria-label="Mobile navigation">
                <a href="{{ route('home') }}" class="group flex items-center gap-4 py-4" @click="menu = false">
                    <span class="w-5 text-[0.6rem] tracking-[0.16em] text-ivory/35">01</span>
                    <span class="font-serif text-[1.75rem] leading-none transition group-hover:text-gold {{ request()->routeIs('home') ? 'text-gold' : '' }}">Home</span>
                    @if (request()->routeIs('home'))
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-gold"></span>
                    @endif
                </a>
                <a href="{{ route('about') }}" class="group flex items-center gap-4 py-4" @click="menu = false">
                    <span class="w-5 text-[0.6rem] tracking-[0.16em] text-ivory/35">02</span>
                    <span class="font-serif text-[1.75rem] leading-none transition group-hover:text-gold {{ request()->routeIs('about') ? 'text-gold' : '' }}">About</span>
                    @if (request()->routeIs('about'))
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-gold"></span>
                    @endif
                </a>
                <div x-data="{ open: {{ request()->routeIs('photos.*') ? 'true' : 'false' }} }">
                    <button type="button" class="group flex w-full items-center gap-4 py-4 text-left" @click="open = !open" :aria-expanded="open.toString()">
                        <span class="w-5 text-[0.6rem] tracking-[0.16em] text-ivory/35">03</span>
                        <span class="font-serif text-[1.75rem] leading-none transition group-hover:text-gold {{ request()->routeIs('photos.*') ? 'text-gold' : '' }}">Photos</span>
                        <span class="ml-auto inline-flex h-8 w-8 items-center justify-center rounded-full border border-ivory/15 transition group-hover:border-gold">
                            <x-icon name="chevron-down" class="h-4 w-4 transition-transform duration-200" ::class="open ? 'rotate-180' : ''" />
                        </span>
                    </button>
                    <div x-show="open" x-collapse>
                        <div class="mb-4 ml-9 max-h-[38vh] space-y-1 overflow-y-auto border-l border-gold/30 pl-4 pr-1">
                            <a href="{{ route('photos.index') }}" class="flex items-center justify-between rounded-lg bg-ivory/5 px-3 py-2.5 text-xs font-semibold uppercase tracking-[0.15em] text-gold" @click="menu = false">
                                All photographs
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                            @foreach ($navigation as $category)
                                <div x-data="{ categoryOpen: false }" class="rounded-lg">
                                    <button type="button" class="flex w-full items-center justify-between px-3 py-2.5 text-left text-sm text-ivory/85 transition hover:bg-ivory/5 hover:text-gold" @click="categoryOpen = !categoryOpen">
                                        {{ $category->name }}
                                        <x-icon name="plus" class="h-3.5 w-3.5 transition-transform" ::class="categoryOpen ? 'rotate-45' : ''" />
                                    </button>
                                    <div x-show="categoryOpen" x-collapse class="space-y-1 pb-2 pl-3">
                                        <a href="{{ route('photos.show', $category) }}" class="block py-1.5 text-xs font-semibold uppercase tracking-[0.12em] text-gold" @click="menu = false">View collection</a>
                                        @foreach ($category->children as $child)
                                            <a href="{{ route('photos.show', $child) }}" class="block py-1.5 text-sm text-ivory/55 transition hover:text-ivory" @click="menu = false">{{ $child->name }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <a href="{{ route('contact') }}" class="group flex items-center gap-4 py-4" @click="menu = false">
                    <span class="w-5 text-[0.6rem] tracking-[0.16em] text-ivory/35">04</span>
                    <span class="font-serif text-[1.75rem] leading-none transition group-hover:text-gold {{ request()->routeIs('contact') ? 'text-gold' : '' }}">Contact</span>
                    @if (request()->routeIs('contact'))
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-gold"></span>
                    @endif
                </a>
            </nav>

            <div class="mt-auto pt-6">
                <button type="button" class="flex w-full items-center justify-between rounded-full bg-gold px-5 py-3.5 text-xs font-bold uppercase tracking-[0.18em] text-ink transition hover:bg-[#ddc08a]" @click="menu = false; $dispatch('booking-open')">
                    Book a Shoot
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-ink/10">
                        <x-icon name="arrow-up-right" class="h-4 w-4" />
                    </span>
                </button>
                <div class="mt-5 flex items-center justify-between">
                    <p class="text-[0.62rem] uppercase tracking-[0.2em] text-ivory/35">Follow us</p>
                    <div class="flex gap-2">
                        @foreach ($navSocial as $link)
                            <a href="{{ $link['url'] }}" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-ivory/15 text-ivory/70 transition hover:border-gold hover:text-gold" aria-label="{{ $link['label'] }}" target="_blank" rel="noopener">
                                <x-icon :name="$link['platform']" class="h-4 w-4" />
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
