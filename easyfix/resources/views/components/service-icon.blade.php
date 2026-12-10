@props(['name' => null])

{{-- Service icons: one clean outline style in the brand blue, on a soft tile. Works in light and dark mode. --}}
@php
    $aliases = [
        'appliances-repair' => 'appliance-repair',
        'appliance' => 'appliance-repair',
        'washing-machine' => 'washing-machine-repair',
        'oven' => 'oven-repair',
        'electrical-repair' => 'electrical',
        'door-lock' => 'door-lock-repair',
        'moving' => 'small-moving',
        'ac' => 'ac-repair',
    ];
    $icon = $aliases[$name] ?? $name;
@endphp

<svg {{ $attributes->merge(['class' => 'h-14 w-14 text-blue-600 dark:text-blue-400']) }} viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <rect width="64" height="64" rx="16" class="fill-blue-50 dark:fill-slate-800"/>
    <g transform="translate(13 13) scale(1.1875)" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
@switch($icon)
    @case('ac-repair')
        <rect x="2" y="5" width="28" height="12" rx="3"/>
        <path d="M6.5 13h19"/>
        <path d="M24 9h2"/>
        <path d="M9 21.5v2.5a2.5 2.5 0 0 1-2.5 2.5M16 21.5V28M23 21.5v2.5a2.5 2.5 0 0 0 2.5 2.5"/>
        @break

    @case('appliance-repair')
        <rect x="8" y="2.5" width="16" height="27" rx="3"/>
        <path d="M8 12h16"/>
        <path d="M12 6.5v2.5M12 16v4.5"/>
        @break

    @case('washing-machine-repair')
        <rect x="5" y="2.5" width="22" height="27" rx="3"/>
        <path d="M5 9h22"/>
        <path d="M9 5.8h.01M12.5 5.8h.01M20 5.8h3"/>
        <circle cx="16" cy="19" r="6"/>
        <path d="M12.5 19.5c1.2-1 2.3 1 3.5 0s2.3 1 3.5 0"/>
        @break

    @case('oven-repair')
        <rect x="4" y="3.5" width="24" height="25" rx="3"/>
        <path d="M4 10h24"/>
        <path d="M8.5 6.8h.01M12.5 6.8h.01M23.5 6.8h.01"/>
        <rect x="8.5" y="14" width="15" height="10" rx="1.5"/>
        @break

    @case('electrical')
        <path d="M18 2.5 6 18h9l-1.5 11.5L26 14h-9z"/>
        @break

    @case('plumbing')
        <path d="M11 4h10M16 4v5"/>
        <path d="M3 9h16.5a7.5 7.5 0 0 1 7.5 7.5V18h-5.5v-1.5a2 2 0 0 0-2-2H3z"/>
        <path d="M24.3 21.5c1.5 2.1 2.5 3.6 2.5 5a2.5 2.5 0 0 1-5 0c0-1.4 1-2.9 2.5-5z"/>
        @break

    @case('carpentry')
        <g transform="rotate(45 16 16)">
            <rect x="14" y="10.5" width="4" height="19" rx="2"/>
            <path d="M8 3.5h13a3 3 0 0 1 3 3v1a3 3 0 0 1-3 3H8z"/>
        </g>
        @break

    @case('door-lock-repair')
        <path d="M4 29h24"/>
        <path d="M8.5 29V5.5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2V29"/>
        <path d="M19.5 15.5v3"/>
        @break

    @case('cleaning')
        <path d="M9.5 14.5h10a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-10a2 2 0 0 1-2-2v-11a2 2 0 0 1 2-2z"/>
        <path d="M11.5 14.5v-4h6v4"/>
        <path d="M9.5 6.5h9a2 2 0 0 1 2 2v2h-11z"/>
        <path d="M9.5 8.5H6"/>
        <path d="M25.5 4.5h.01M28 8h.01M25.5 11.5h.01"/>
        @break

    @case('small-moving')
        <path d="M2.5 8.5h15v14h-15z"/>
        <path d="M17.5 12.5h6l5.5 5.5v4.5H17.5"/>
        <circle cx="8.5" cy="24.5" r="2.8" class="fill-blue-50 dark:fill-slate-800"/>
        <circle cx="22.5" cy="24.5" r="2.8" class="fill-blue-50 dark:fill-slate-800"/>
        @break

    @case('moto-mechanic')
        <circle cx="6.5" cy="22" r="4.5"/>
        <circle cx="25.5" cy="22" r="4.5"/>
        <path d="M6.5 22l5-8.5h8.5l5.5 8.5"/>
        <path d="M11.5 13.5 16 22h9.5"/>
        <path d="M17.5 8.5h4l1.5 5"/>
        <path d="M9 13.5h5"/>
        @break

    @case('networking')
        <path d="M9 9.5a10 10 0 0 1 14 0"/>
        <path d="M12.5 13a5 5 0 0 1 7 0"/>
        <path d="M16 16.5h.01"/>
        <rect x="4" y="20" width="24" height="7.5" rx="2.5"/>
        <path d="M8.5 23.8h.01M12 23.8h.01M19 23.8h4.5"/>
        @break

    @case('all')
        <rect x="4" y="4" width="10" height="10" rx="2.5"/>
        <rect x="18" y="4" width="10" height="10" rx="2.5"/>
        <rect x="4" y="18" width="10" height="10" rx="2.5"/>
        <rect x="18" y="18" width="10" height="10" rx="2.5"/>
        @break

    @default
        <path d="M21 3.5a6.5 6.5 0 0 0-6 9L4.5 23a2.5 2.5 0 1 0 3.5 3.5L18.5 16a6.5 6.5 0 0 0 9-6l-4 4-3.5-1-1-3.5z"/>
@endswitch
    </g>
</svg>
