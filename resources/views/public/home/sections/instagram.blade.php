<section class="bg-ivory py-20">
    <div class="mx-auto max-w-[1600px] px-5 sm:px-8 lg:px-12">
        <div class="flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-end" data-reveal>
            <div>
                <p class="eyebrow">{{ $section->eyebrow ?: 'Instagram' }}</p>
                <h2 class="title mt-4">{{ $section->heading ?: 'Follow Ketan Grover' }}</h2>
            </div>
            @php($instagram = $socialLinks->firstWhere('platform', 'instagram'))
            @if ($instagram)
                <a href="{{ $instagram->url }}" class="btn btn-line-dark" target="_blank" rel="noopener">Follow Us</a>
            @endif
        </div>
        <div class="mt-10 grid grid-cols-2 gap-2 sm:grid-cols-4 lg:gap-3">
            @forelse ($instagramPosts as $post)
                <a href="{{ $post['permalink'] ?? ($instagram->url ?? '#') }}" class="block overflow-hidden bg-beige" target="_blank" rel="noopener">
                    <img src="{{ $post['thumbnail_url'] ?? $post['media_url'] }}" alt="{{ \Illuminate\Support\Str::limit($post['caption'] ?? 'Instagram photograph', 120) }}" class="aspect-square w-full object-cover" loading="lazy">
                </a>
            @empty
                @foreach ($instagramMedia as $photo)
                    <a href="{{ $instagram->url ?? route('photos.index') }}" class="block overflow-hidden bg-beige">
                        <x-media-image :media="$photo" sizes="(min-width: 1024px) 25vw, 50vw" class="aspect-square w-full object-cover transition duration-700 hover:scale-105" />
                    </a>
                @endforeach
            @endforelse
        </div>
    </div>
</section>
