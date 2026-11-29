@props(['network'])
<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">
    @switch($network)
        @case('Facebook')
            <path d="M14 21v-8h3l.5-3H14V8.3c0-1 .3-1.8 1.8-1.8H18V3.8c-.8-.2-1.7-.3-2.6-.3-2.7 0-4.4 1.6-4.4 4.6V10H8v3h3v8z" />
            @break
        @case('Instagram')
            <rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="2" />
            <circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2" />
            <circle cx="17" cy="7" r="1.2" />
            @break
        @case('YouTube')
            <path fill-rule="evenodd" d="M22 8a3 3 0 0 0-2-2c-1.7-.5-14.3-.5-16 0a3 3 0 0 0-2 2c-.5 1.8-.5 6.2 0 8a3 3 0 0 0 2 2c1.7.5 14.3.5 16 0a3 3 0 0 0 2-2c.5-1.8.5-6.2 0-8zm-12 1v6l5-3z" />
            @break
    @endswitch
</svg>
