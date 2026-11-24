<svg xmlns="http://www.w3.org/2000/svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($icon)
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
        @case('x') <path d="m18 6-12 12M6 6l12 12"/> @break
        @case('left') <path d="m15 18-6-6 6-6"/> @break
        @case('right') <path d="m9 18 6-6-6-6"/> @break
        @case('up') <path d="m18 15-6-6-6 6"/> @break
        @case('down') <path d="m6 9 6 6 6-6"/> @break
        @case('facebook') <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/> @break
        @case('instagram') <rect width="20" height="20" x="2" y="2" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37zM17.5 6.5h.01"/> @break
    @endswitch
</svg>
