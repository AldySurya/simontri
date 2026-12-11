@props(['name'])

<svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('layout-dashboard')
            <rect x="3" y="3" width="8" height="8" rx="2" />
            <rect x="13" y="3" width="8" height="5" rx="2" />
            <rect x="13" y="10" width="8" height="11" rx="2" />
            <rect x="3" y="13" width="8" height="8" rx="2" />
            @break
        @case('landmark')
            <path d="m3 10 9-7 9 7" />
            <path d="M4 10h16M5 21h14M6 10v11m4-11v11m4-11v11m4-11v11" />
            @break
        @case('search')
            <circle cx="11" cy="11" r="7" />
            <path d="m20 20-4-4" />
            @break
        @case('plus')
            <path d="M12 5v14m-7-7h14" />
            @break
        @case('heart-pulse')
            <path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
            <path d="M3.5 12h4l2-3 3 6 2-3h5" />
            @break
        @case('file-text')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
            <path d="M14 2v6h6M8 13h8m-8 4h8" />
            @break
        @case('users')
            <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
            <circle cx="10" cy="7" r="4" />
            <path d="M20 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8" />
            @break
        @case('user-round')
            <circle cx="12" cy="8" r="5" />
            <path d="M20 21a8 8 0 0 0-16 0" />
            @break
        @case('settings')
            <path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z" />
            <path d="m19.4 15 .1.1a2 2 0 0 1-2.8 2.8l-.1-.1a2 2 0 0 0-3.4 1.4v.3a2 2 0 0 1-4 0v-.2a2 2 0 0 0-3.4-1.4l-.1.1a2 2 0 0 1-2.8-2.8l.1-.1A2 2 0 0 0 1.6 12h-.2a2 2 0 0 1 0-4h.2A2 2 0 0 0 3 4.6l-.1-.1a2 2 0 0 1 2.8-2.8l.1.1A2 2 0 0 0 9.2.4V.2a2 2 0 0 1 4 0v.2a2 2 0 0 0 3.4 1.4l.1-.1a2 2 0 0 1 2.8 2.8l-.1.1a2 2 0 0 0 1.4 3.4h.2a2 2 0 0 1 0 4h-.2a2 2 0 0 0-1.4 3.4Z" transform="translate(2 2) scale(.83)" />
            @break
        @case('globe')
            <circle cx="12" cy="12" r="10" />
            <path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10Z" />
            @break
        @case('graduation-cap')
            <path d="m2 10 10-5 10 5-10 5-10-5Z" />
            <path d="M6 12v5c3.5 3 8.5 3 12 0v-5m4-2v6" />
            @break
        @case('shield-check')
            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z" />
            <path d="m9 12 2 2 4-4" />
            @break
        @case('smartphone')
            <rect x="5" y="2" width="14" height="20" rx="2" />
            <path d="M12 18h.01" />
            @break
        @case('printer')
            <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
            <path d="M6 14h12v8H6zM18 12h.01" />
            @break
        @case('book-open')
            <path d="M12 7v14m0-14C9.5 5 6.5 5 3 6v13c3.5-1 6.5-1 9 1m0-13c2.5-2 5.5-2 9-1v13c-3.5-1-6.5-1-9 1" />
            @break
        @case('check')
            <path d="m5 12 4 4L19 6" />
            @break
        @case('circle-check')
            <circle cx="12" cy="12" r="10" />
            <path d="m8 12 2.5 2.5L16 9" />
            @break
        @case('circle-alert')
            <circle cx="12" cy="12" r="10" />
            <path d="M12 8v4m0 4h.01" />
            @break
        @case('chart')
            <path d="M3 3v18h18M8 16V9m5 7V5m5 11v-4" />
            @break
        @case('trophy')
            <path d="M8 21h8m-4-4v4M7 4h10v5a5 5 0 0 1-10 0V4Z" />
            <path d="M7 7H4v2a4 4 0 0 0 4 4m9-6h3v2a4 4 0 0 1-4 4" />
            @break
        @case('calendar')
            <rect x="3" y="4" width="18" height="17" rx="2" />
            <path d="M16 2v4M8 2v4M3 10h18" />
            @break
        @case('save')
            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z" />
            <path d="M17 21v-8H7v8M7 3v5h8" />
            @break
        @case('pencil')
            <path d="m16 4 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 15l-.8 5Z" />
            @break
        @case('trash')
            <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6" />
            @break
        @case('eye')
            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
            <circle cx="12" cy="12" r="3" />
            @break
        @case('inbox')
            <path d="M4 4h16l2 11v4a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-4L4 4Z" />
            <path d="M2 15h6l2 3h4l2-3h6" />
            @break
        @case('calculator')
            <rect x="4" y="2" width="16" height="20" rx="2" />
            <path d="M8 6h8v4H8zm0 8h.01M12 14h.01M16 14h.01M8 18h.01M12 18h.01M16 18h.01" />
            @break
        @case('menu')
            <path d="M4 6h16M4 12h16M4 18h16" />
            @break
        @case('arrow-right')
            <path d="M5 12h14m-7-7 7 7-7 7" />
            @break
        @case('arrow-left')
            <path d="M19 12H5m7 7-7-7 7-7" />
            @break
        @case('arrow-up')
            <path d="M12 19V5m-7 7 7-7 7 7" />
            @break
        @case('chevron-down')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('lock')
            <rect x="4" y="10" width="16" height="11" rx="2" />
            <path d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2" />
            @break
        @case('circle-x')
            <circle cx="12" cy="12" r="10" />
            <path d="m15 9-6 6m0-6 6 6" />
            @break
        @default
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5m0-8h.01" />
    @endswitch
</svg>
