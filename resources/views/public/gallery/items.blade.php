@foreach ($media as $item)
    @if ($item->isVideo())
        <figure class="mb-4 break-inside-avoid">
            <button type="button" class="group relative block w-full overflow-hidden rounded-xl bg-beige text-left" data-video-open data-provider="{{ $item->video_provider }}" data-embed="{{ $item->video_embed_id }}" data-src="{{ $item->playbackSource() }}" aria-label="Play video">
                <img src="{{ $item->poster() }}" alt="{{ $item->alt_text ?: $item->title }}" class="w-full object-cover" loading="lazy" @if($item->width && $item->height) width="{{ $item->width }}" height="{{ $item->height }}" style="aspect-ratio: {{ $item->width }} / {{ $item->height }}" @endif>
                <span class="absolute inset-0 flex items-center justify-center bg-ink/20">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full border border-ivory text-ivory"><x-icon name="play" class="h-5 w-5" /></span>
                </span>
            </button>
        </figure>
    @else
        <figure class="mb-4 break-inside-avoid">
            <a href="{{ $item->url(1920) }}" class="lightbox group relative block overflow-hidden rounded-xl bg-beige" data-pswp-width="{{ $item->width ?: 1200 }}" data-pswp-height="{{ $item->height ?: 800 }}" @if($item->srcset()) data-pswp-srcset="{{ $item->srcset() }}" @endif>
                <x-media-image :media="$item" class="w-full object-cover transition duration-700 group-hover:scale-[1.04]" />
            </a>
        </figure>
    @endif
@endforeach
