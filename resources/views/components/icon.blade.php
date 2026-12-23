@props(['name', 'class' => 'h-5 w-5'])

<svg {{ $attributes->merge(['class' => $class]) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('instagram')
            <rect x="3" y="3" width="18" height="18" rx="5"></rect>
            <circle cx="12" cy="12" r="4"></circle>
            <circle cx="17.5" cy="6.5" r="0.8" fill="currentColor" stroke="none"></circle>
            @break
        @case('facebook')
            <path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h2.6l.4-3H13v-2c0-.6.4-1 1-1z"></path>
            @break
        @case('youtube')
            <rect x="2.5" y="6" width="19" height="12" rx="2"></rect>
            <path d="m10 9 6 3-6 3z" fill="currentColor" stroke="none"></path>
            @break
        @case('whatsapp')
            <path d="M5 19.2 6.2 16A8 8 0 1 1 8 18.2z"></path>
            <path d="M9 10.2c.2-.4.4-.4.7-.4h.6c.2 0 .4 0 .5.4.2.6.6 1.4.7 1.5.1.2 0 .4-.2.6l-.3.4c-.1.2-.1.3 0 .5.3.5.9 1.2 1.6 1.6.2.1.4.1.5-.1l.4-.5c.2-.2.3-.2.6-.1.2.1 1.2.6 1.4.7.2.1.3.2.3.4.1.5-.2 1.3-.7 1.6-.4.3-1 .4-1.7.2-.8-.2-1.8-.6-3.1-1.7-1.1-.9-2-2.2-2.3-2.8-.4-.8-.1-1.5.2-2.1z"></path>
            @break
        @default
            {!! \App\Support\LucideIcons::svg($name) !!}
    @endswitch
</svg>
