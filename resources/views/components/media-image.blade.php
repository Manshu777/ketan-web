@props(['media', 'sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw', 'priority' => false, 'width' => null])

<img
    src="{{ $media->url($width ?? ($priority ? 1200 : 800)) }}"
    @if ($media->srcset()) srcset="{{ $media->srcset() }}" sizes="{{ $sizes }}" @endif
    alt="{{ $media->alt_text ?: $media->title }}"
    @if ($media->width && $media->height) width="{{ $media->width }}" height="{{ $media->height }}" @endif
    @if ($media->blur_data) style="background-image: url('{{ $media->blur_data }}'); background-size: cover;" @endif
    loading="{{ $priority ? 'eager' : 'lazy' }}"
    @if ($priority) fetchpriority="high" @endif
    decoding="async"
    {{ $attributes->merge(['class' => 'h-full w-full object-cover']) }}
>
