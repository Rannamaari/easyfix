@props(['name' => null])

{{-- Illustrated service icons. Each one carries its own tinted tile, so it reads the same in light and dark mode. --}}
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

<svg {{ $attributes->merge(['class' => 'h-14 w-14']) }} viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" stroke-linecap="round" stroke-linejoin="round">
@switch($icon)
    @case('ac-repair')
        <rect width="64" height="64" rx="16" fill="#E0F2FE"/>
        <rect x="9" y="14" width="46" height="20" rx="6" fill="#fff" stroke="#0369A1" stroke-width="2.5"/>
        <path d="M15 27.5h34" stroke="#0369A1" stroke-width="2.5"/>
        <circle cx="47.5" cy="20.5" r="1.8" fill="#22C55E"/>
        <path d="M15 20.5h14" stroke="#7DD3FC" stroke-width="2.5"/>
        <path d="M20 40c0 3-3 3-3 6s3 3 3 6M32 40c0 3-3 3-3 6s3 3 3 6M44 40c0 3-3 3-3 6s3 3 3 6" stroke="#0EA5E9" stroke-width="2.5"/>
        @break

    @case('appliance-repair')
        <rect width="64" height="64" rx="16" fill="#E0E7FF"/>
        <rect x="19" y="8" width="26" height="46" rx="5" fill="#fff" stroke="#4338CA" stroke-width="2.5"/>
        <path d="M19 25h26" stroke="#4338CA" stroke-width="2.5"/>
        <path d="M25 14v6M25 31v9" stroke="#818CF8" stroke-width="3"/>
        <path d="M24 54v3M40 54v3" stroke="#4338CA" stroke-width="2.5"/>
        <path d="M35 36l-3 5h4l-3 5" stroke="#F59E0B" stroke-width="2.2"/>
        @break

    @case('washing-machine-repair')
        <rect width="64" height="64" rx="16" fill="#CFFAFE"/>
        <rect x="13" y="8" width="38" height="48" rx="6" fill="#fff" stroke="#0E7490" stroke-width="2.5"/>
        <path d="M13 19h38" stroke="#0E7490" stroke-width="2.5"/>
        <circle cx="20" cy="13.5" r="1.7" fill="#0E7490"/>
        <circle cx="26" cy="13.5" r="1.7" fill="#22D3EE"/>
        <path d="M37 13.5h8" stroke="#0E7490" stroke-width="2.5"/>
        <circle cx="32" cy="37" r="12" fill="#ECFEFF" stroke="#0E7490" stroke-width="2.5"/>
        <path d="M23 39c3-3 6 3 9 0s6 3 9 0v1a9 9 0 0 1-18 0z" fill="#22D3EE"/>
        @break

    @case('oven-repair')
        <rect width="64" height="64" rx="16" fill="#FFEDD5"/>
        <rect x="11" y="9" width="42" height="46" rx="5" fill="#fff" stroke="#C2410C" stroke-width="2.5"/>
        <path d="M11 21h42" stroke="#C2410C" stroke-width="2.5"/>
        <circle cx="19" cy="15" r="1.8" fill="#C2410C"/>
        <circle cx="26" cy="15" r="1.8" fill="#C2410C"/>
        <circle cx="45" cy="15" r="1.8" fill="#FB923C"/>
        <rect x="17" y="29" width="30" height="20" rx="3" fill="#FED7AA" stroke="#C2410C" stroke-width="2.5"/>
        <path d="M21 25.5h22" stroke="#C2410C" stroke-width="2.5"/>
        <path d="M32 33c3 3 5 5 5 8a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 2 2 2 0-2 0-4 1-6z" fill="#EA580C"/>
        @break

    @case('electrical')
        <rect width="64" height="64" rx="16" fill="#FEF3C7"/>
        <path d="M32 8a15 15 0 0 0-8.5 27.4c1 .8 1.5 1.9 1.5 3.1V40h14v-1.5c0-1.2.5-2.3 1.5-3.1A15 15 0 0 0 32 8z" fill="#FDE68A" stroke="#B45309" stroke-width="2.5"/>
        <path d="M26 45h12M27.5 50h9M30 55h4" stroke="#B45309" stroke-width="2.5"/>
        <path d="M34 15l-7 10h5l-2 8 7-10.5h-5z" fill="#B45309"/>
        <path d="M9 22h4M51 22h4M13 9l3 3M51 9l-3 3" stroke="#F59E0B" stroke-width="2.5"/>
        @break

    @case('plumbing')
        <rect width="64" height="64" rx="16" fill="#DBEAFE"/>
        <rect x="23" y="9" width="18" height="5" rx="2.5" fill="#1D4ED8"/>
        <path d="M32 14v7" stroke="#1D4ED8" stroke-width="4"/>
        <path d="M10 21h28a12 12 0 0 1 12 12v5h-9v-4a3 3 0 0 0-3-3H10z" fill="#fff" stroke="#1D4ED8" stroke-width="2.5"/>
        <path d="M10 18v16" stroke="#1D4ED8" stroke-width="4"/>
        <path d="M45.5 43s-5 6-5 9.5a5 5 0 0 0 10 0c0-3.5-5-9.5-5-9.5z" fill="#3B82F6"/>
        @break

    @case('carpentry')
        <rect width="64" height="64" rx="16" fill="#FFEDD5"/>
        <rect x="8" y="45" width="48" height="10" rx="2.5" fill="#FDBA74" stroke="#9A3412" stroke-width="2.5"/>
        <path d="M16 50h8M32 50h14" stroke="#9A3412" stroke-width="2"/>
        <g transform="rotate(38 32 26)">
            <rect x="29" y="16" width="6" height="30" rx="3" fill="#B45309" stroke="#7C2D12" stroke-width="2"/>
            <path d="M19 8h22a3 3 0 0 1 3 3v6a3 3 0 0 1-3 3H25l-6-3z" fill="#64748B" stroke="#1E293B" stroke-width="2.5"/>
        </g>
        @break

    @case('door-lock-repair')
        <rect width="64" height="64" rx="16" fill="#D1FAE5"/>
        <path d="M12 56h40" stroke="#047857" stroke-width="2.5"/>
        <rect x="18" y="8" width="28" height="48" rx="3" fill="#fff" stroke="#047857" stroke-width="2.5"/>
        <rect x="23" y="13" width="18" height="14" rx="2" fill="#A7F3D0"/>
        <rect x="23" y="39" width="18" height="12" rx="2" fill="#A7F3D0"/>
        <circle cx="40" cy="33" r="3" fill="#F59E0B" stroke="#92400E" stroke-width="1.8"/>
        <path d="M34 33h-8" stroke="#047857" stroke-width="2.5"/>
        @break

    @case('cleaning')
        <rect width="64" height="64" rx="16" fill="#CCFBF1"/>
        <rect x="18" y="28" width="22" height="28" rx="5" fill="#fff" stroke="#0F766E" stroke-width="2.5"/>
        <path d="M18 38h22" stroke="#5EEAD4" stroke-width="6"/>
        <rect x="24" y="20" width="10" height="8" fill="#fff" stroke="#0F766E" stroke-width="2.5"/>
        <path d="M20 12h16a4 4 0 0 1 4 4v4H20z" fill="#14B8A6" stroke="#0F766E" stroke-width="2.5"/>
        <path d="M20 16h-5" stroke="#0F766E" stroke-width="3"/>
        <path d="M34 20l4 8" stroke="#0F766E" stroke-width="2.5"/>
        <path d="M8 10l2 2M7 16h3M8 22l2-2" stroke="#14B8A6" stroke-width="2.2"/>
        <path d="M50 30l1.8 4.7 4.7 1.8-4.7 1.8L50 43l-1.8-4.7-4.7-1.8 4.7-1.8z" fill="#F59E0B"/>
        <path d="M50 14l1 2.5 2.5 1-2.5 1-1 2.5-1-2.5-2.5-1 2.5-1z" fill="#F59E0B"/>
        @break

    @case('small-moving')
        <rect width="64" height="64" rx="16" fill="#EDE9FE"/>
        <rect x="6" y="17" width="31" height="26" rx="3" fill="#fff" stroke="#6D28D9" stroke-width="2.5"/>
        <rect x="12" y="24" width="10" height="10" rx="1.5" fill="#C4B5FD" stroke="#6D28D9" stroke-width="2"/>
        <rect x="24" y="28" width="8" height="6" rx="1.5" fill="#DDD6FE" stroke="#6D28D9" stroke-width="2"/>
        <path d="M37 25h11l9 9v9H37z" fill="#8B5CF6" stroke="#6D28D9" stroke-width="2.5"/>
        <path d="M42 30h5l4 4h-9z" fill="#EDE9FE"/>
        <circle cx="18" cy="45" r="5.5" fill="#1E293B" stroke="#EDE9FE" stroke-width="2"/>
        <circle cx="46" cy="45" r="5.5" fill="#1E293B" stroke="#EDE9FE" stroke-width="2"/>
        <circle cx="18" cy="45" r="1.8" fill="#fff"/>
        <circle cx="46" cy="45" r="1.8" fill="#fff"/>
        @break

    @case('moto-mechanic')
        <rect width="64" height="64" rx="16" fill="#FFE4E6"/>
        <circle cx="15" cy="43" r="9" fill="#fff" stroke="#1E293B" stroke-width="3"/>
        <circle cx="49" cy="43" r="9" fill="#fff" stroke="#1E293B" stroke-width="3"/>
        <circle cx="15" cy="43" r="2.2" fill="#BE123C"/>
        <circle cx="49" cy="43" r="2.2" fill="#BE123C"/>
        <path d="M49 43L41 21" stroke="#1E293B" stroke-width="3"/>
        <path d="M35 19l8 2 4-1" stroke="#1E293B" stroke-width="3"/>
        <path d="M15 43l8-12h17l-6 12z" fill="#F43F5E" stroke="#BE123C" stroke-width="2.5"/>
        <rect x="16" y="25" width="19" height="6" rx="3" fill="#1E293B"/>
        <path d="M34 43h-8" stroke="#BE123C" stroke-width="2.5"/>
        @break

    @case('all')
        <rect width="64" height="64" rx="16" fill="#DBEAFE"/>
        <rect x="14" y="14" width="15" height="15" rx="4" fill="#2563EB"/>
        <rect x="35" y="14" width="15" height="15" rx="4" fill="#93C5FD"/>
        <rect x="14" y="35" width="15" height="15" rx="4" fill="#93C5FD"/>
        <rect x="35" y="35" width="15" height="15" rx="4" fill="#2563EB"/>
        @break

    @default
        <rect width="64" height="64" rx="16" fill="#DBEAFE"/>
        <g transform="rotate(45 32 32)">
            <rect x="29" y="24" width="6" height="30" rx="3" fill="#2563EB"/>
            <path d="M24 10a9 9 0 0 0 4 16h8a9 9 0 0 0 4-16v8l-3 3h-10l-3-3z" fill="#1D4ED8"/>
        </g>
@endswitch
</svg>
