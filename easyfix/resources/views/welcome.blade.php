<!DOCTYPE html>
<html lang="en-MV" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- SEO Optimized Title --}}
    <title>EasyFix.mv - Book Home &amp; Repair Services Online</title>

    {{-- SEO Meta Description --}}
    <meta name="description" content="Book AC repair, electrical, plumbing, appliance repair, door lock repair, and more in Greater Malé.">

    {{-- SEO Keywords --}}
    <meta name="keywords" content="AC repair Malé, plumbing Malé, electrical Malé, handyman Maldives, appliances repair Malé, washing machine repair Maldives, appliance repair Hulhumalé, carpentry Maldives, plumbing Hulhumalé, home repair Maldives">

    {{-- Geo Tags for Local SEO --}}
    <meta name="geo.region" content="MV-MLE">
    <meta name="geo.placename" content="Malé City, Maldives">
    <meta name="geo.position" content="4.1755;73.5093">
    <meta name="ICBM" content="4.1755, 73.5093">

    <x-seo-meta
        title="EasyFix.mv - Book Home & Repair Services Online"
        description="Book AC repair, electrical, plumbing, appliance repair, door lock repair, and more in Greater Malé."
        :image="url('/og-image.png')"
        :url="url('/')"
        type="website"
    />
    <meta property="og:locale" content="en_MV">

    {{-- Favicons --}}
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="shortcut icon" href="/favicon-32x32.png" type="image/png">
    <x-pwa-head />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Theme Script --}}
    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
    </style>

    <x-local-business-schema />

    @php
        $faqItems = [
            [
                'question' => 'Do you provide plumbing services in Hulhumalé?',
                'answer' => 'Yes, we provide plumbing, electrical, AC repair, appliance repair, and handyman services in Hulhumalé Phase 1 and Phase 2, as well as Malé City and Villingili. A minimum MVR 350 site visit / service charge applies before arranging a technician visit. If the issue is small and can be fixed quickly without extra parts or major work, it may be completed within this charge.',
            ],
            [
                'question' => 'What is the cost of AC repair in Malé?',
                'answer' => 'AC repair costs depend on the issue. We can provide a basic estimate by phone or WhatsApp, but an accurate price may require a technician to inspect the AC. A minimum MVR 350 site visit / diagnosis charge applies. After inspection, we will provide a clear quotation before starting any additional repair work. Extra parts, gas refill, major repairs, or additional labour will be quoted separately.',
            ],
            [
                'question' => 'Do you work on Fridays and weekends?',
                'answer' => 'For the time being, we are closed on Fridays. On Saturdays, we are available from 8 AM to 10 PM. On other working days, we are available from 8 AM to 10 PM. For urgent requests, please contact us on WhatsApp. Urgent visits may be charged MVR 500, plus any additional repair, parts, or service charges if required.',
            ],
            [
                'question' => 'Can I book a handyman for small jobs?',
                'answer' => 'Yes. We handle small and quick fixes such as door handles, leaky taps, electrical switches, wall mounting, furniture assembly, and other handyman work. A minimum MVR 350 site visit / service charge applies. If the job is small and does not require extra parts or major work, we may complete it within this charge.',
            ],
            [
                'question' => 'Is the MVR 350 a diagnosis fee or service charge?',
                'answer' => 'The MVR 350 is our minimum site visit / service charge. It covers the technician’s visit and diagnosis. If the issue is small and can be fixed quickly without extra parts or major work, we may complete it within this charge.',
            ],
            [
                'question' => 'Do I have to pay before the technician comes?',
                'answer' => 'Yes. The minimum site visit / service charge must be paid before we arrange the technician visit. After payment, please share the payment slip via WhatsApp so we can confirm and schedule the visit.',
            ],
            [
                'question' => 'Will I be charged more than MVR 350?',
                'answer' => 'Only if the job requires extra parts, materials, additional labour, transport, or more time. We will explain the cost and get your approval before starting additional work.',
            ],
            [
                'question' => 'What if spare parts or materials are needed?',
                'answer' => 'Spare parts, materials, fittings, accessories, or replacement items are charged separately. We will inform you of the cost before proceeding.',
            ],
        ];
        $featuredFaqItems = array_slice($faqItems, 0, 4);
    @endphp

    {{-- FAQ Schema --}}
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($featuredFaqItems)->map(fn ($item) => [
            '@type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['answer'],
            ],
        ])->values()->all(),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>
</head>
<body class="antialiased bg-white text-gray-900 dark:bg-slate-950 dark:text-slate-100">

    {{-- Navigation --}}
    <x-navbar />

    <main>
        {{-- HERO SECTION --}}
        @php
            $heroBanners = [
                [
                    'image' => asset('hero/easyfix-ac-repair-male-maldives.webp'),
                    'image_mobile' => asset('hero/easyfix-ac-repair-male-maldives-mobile.webp'),
                    'alt' => 'EasyFix AC repair service banner in Greater Male Area',
                    'guest_badge' => 'AC Repair Across Greater Malé',
                    'guest_heading' => 'Fast AC Repair When Cooling Stops',
                    'guest_copy' => '<strong>Same-day AC repair</strong> for leaking units, weak cooling, error codes, and urgent breakdowns in <strong>Malé City, Hulhumalé</strong> and <strong>Villingili</strong>.',
                    'auth_heading' => 'Need your AC fixed today?',
                    'auth_copy' => 'Book a technician for <strong>AC repair, maintenance, or troubleshooting</strong> and we will help you get cool again fast.',
                ],
                [
                    'image' => asset('hero/easyfix-electrical-repair-male-maldives.webp'),
                    'image_mobile' => asset('hero/easyfix-electrical-repair-male-maldives-mobile.webp'),
                    'alt' => 'EasyFix electrical repair service banner in Male Maldives',
                    'guest_badge' => 'Electrical Help On Call',
                    'guest_heading' => 'Electrical Repairs for Switches, Lights and Sockets',
                    'guest_copy' => '<strong>Reliable electrical fixes</strong> for faulty switches, loose sockets, lighting issues, and minor wiring checks for homes and offices across Greater Malé.',
                    'auth_heading' => 'Electrical issue slowing things down?',
                    'auth_copy' => 'Send your request for <strong>lights, sockets, switches, and small electrical repairs</strong> and we will route it to the right team.',
                ],
                [
                    'image' => asset('hero/easyfix-handyman-services-greater-male-area.webp'),
                    'image_mobile' => asset('hero/easyfix-handyman-services-greater-male-area-mobile.webp'),
                    'alt' => 'EasyFix handyman services banner in Greater Male Area',
                    'guest_badge' => 'Trusted Handyman Support',
                    'guest_heading' => 'Handyman Services in Greater Malé Area',
                    'guest_copy' => '<strong>Same-day repairs</strong> for your home and office. AC repair, appliances repair, washing machine repair, plumbing, electrical and more in <strong>Malé City, Hulhumalé</strong> and <strong>Villingili</strong>.',
                    'auth_heading' => 'Let’s get that repair sorted today',
                    'auth_copy' => 'Need something fixed? We handle <strong>home repairs, appliance issues, and on-site service calls</strong> across the Greater Malé area.',
                ],
                [
                    'image' => asset('hero/easyfix-home-service-banner-maldives.webp'),
                    'image_mobile' => asset('hero/easyfix-home-service-banner-maldives-mobile.webp'),
                    'alt' => 'EasyFix home service banner in Maldives',
                    'guest_badge' => 'Home Services Made Easy',
                    'guest_heading' => 'Book Home Repair Services Without the Hassle',
                    'guest_copy' => 'From <strong>plumbing and appliance repair</strong> to urgent home fixes, EasyFix helps you book quickly and get updates without chasing providers.',
                    'auth_heading' => 'Your next service request is a few clicks away',
                    'auth_copy' => 'Use your dashboard to request <strong>repairs, follow updates, and manage jobs</strong> with one clean workflow.',
                ],
                [
                    'image' => asset('hero/easyfix-carpentry-services-maldives.webp'),
                    'image_mobile' => asset('hero/easyfix-carpentry-services-maldives-mobile.webp'),
                    'alt' => 'EasyFix carpentry services banner in Greater Male Area',
                    'guest_badge' => 'New: Carpentry Support',
                    'guest_heading' => 'Carpentry Help for Doors, Shelves and Small Fixes',
                    'guest_copy' => 'Need help with <strong>doors, locks, cabinets, shelves, fittings or small woodwork fixes</strong>? EasyFix is now taking carpentry requests across <strong>Malé City, Hulhumalé</strong> and <strong>Villingili</strong>.',
                    'auth_heading' => 'Need a carpenter for a small fix?',
                    'auth_copy' => 'Book <strong>carpentry support for doors, cabinets, shelves and interior touch-ups</strong> and we will try to assign the earliest available slot.',
                ],
            ];
            $selectedHeroBanner = $heroBanners[0];
            $bookHref = auth()->check() ? route('jobs.create') : route('register');
            $whatsappIcon = 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z';
        @endphp
        <section id="hero" class="relative isolate overflow-hidden bg-slate-950" aria-labelledby="hero-heading" aria-roledescription="carousel">
            {{-- Background photos: all stacked in the same place and cross-faded, so nothing moves when the banner changes --}}
            @foreach($heroBanners as $index => $banner)
                <picture class="hero-bg absolute inset-0 -z-10 transition-opacity duration-700 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}" data-slide="{{ $index }}">
                    @if($index === 0)
                        <source media="(max-width: 767px)" srcset="{{ $banner['image_mobile'] }}">
                        <img src="{{ $banner['image'] }}" alt="{{ $banner['alt'] }}" width="1600" height="800" fetchpriority="high" class="h-full w-full object-cover object-center">
                    @else
                        {{-- Loaded after the page is ready, so the first view stays fast --}}
                        <source media="(max-width: 767px)" data-srcset="{{ $banner['image_mobile'] }}">
                        <img data-src="{{ $banner['image'] }}" alt="" width="1600" height="800" class="h-full w-full object-cover object-center">
                    @endif
                </picture>
            @endforeach
            {{-- Darkening layers keep the text readable over the photo --}}
            <div class="absolute inset-0 -z-10 bg-gradient-to-b from-slate-950/85 via-slate-950/80 to-slate-950/95 md:bg-none"></div>
            <div class="absolute inset-0 -z-10 hidden md:block bg-[linear-gradient(90deg,rgba(2,6,23,0.88)_0%,rgba(2,6,23,0.66)_42%,rgba(2,6,23,0.2)_72%,rgba(2,6,23,0.45)_100%)]"></div>

            <div class="relative mx-auto max-w-6xl px-4 pb-24 pt-10 sm:px-6 sm:pb-28 sm:pt-20 lg:px-8">
                <div class="max-w-2xl">
                    @auth
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-emerald-300/30 bg-emerald-500/15 px-3 py-1.5 text-xs font-medium text-emerald-50 sm:mb-6 sm:text-sm">
                            <x-heroicon-s-hand-raised class="h-4 w-4" />
                            <span>Welcome back, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}</span>
                        </div>
                    @endauth

                    {{-- Every banner's text sits in the same grid cell, so the hero is always as tall as the longest one and never jumps --}}
                    <div class="grid">
                        @foreach($heroBanners as $index => $banner)
                            <div class="hero-slide col-start-1 row-start-1 transition-opacity duration-500 ease-in-out {{ $index === 0 ? 'opacity-100' : 'invisible opacity-0' }}" data-slide="{{ $index }}" @if($index !== 0) aria-hidden="true" @endif>
                                @guest
                                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-blue-300/30 bg-blue-500/15 px-3 py-1.5 text-xs font-medium text-blue-50 sm:mb-6 sm:text-sm">
                                        <x-heroicon-s-map-pin class="h-4 w-4" />
                                        <span>{{ $banner['guest_badge'] }}</span>
                                    </div>
                                @endguest

                                <{{ $index === 0 ? 'h1' : 'p' }} @if($index === 0) id="hero-heading" @endif class="text-[2rem] font-bold leading-[1.15] text-white sm:text-5xl lg:text-6xl">
                                    {{ auth()->check() ? $banner['auth_heading'] : $banner['guest_heading'] }}
                                </{{ $index === 0 ? 'h1' : 'p' }}>

                                <p class="mt-4 max-w-xl text-base text-slate-100 sm:mt-6 sm:text-xl">
                                    {!! auth()->check() ? $banner['auth_copy'] : $banner['guest_copy'] !!}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3 sm:mt-8 sm:flex sm:flex-wrap">
                        <a href="{{ $bookHref }}" class="col-span-2 inline-flex min-h-[3.25rem] items-center justify-center gap-2 rounded-2xl bg-blue-600 px-6 py-3.5 text-base font-semibold text-white shadow-lg shadow-blue-950/40 transition hover:bg-blue-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950">
                            <x-heroicon-o-wrench-screwdriver class="h-5 w-5" />
                            Request a Service
                        </a>
                        @auth
                            <a href="{{ route('jobs.index') }}" class="inline-flex min-h-[3.25rem] items-center justify-center gap-2 rounded-2xl bg-white px-5 py-3.5 text-sm font-semibold text-slate-900 shadow-lg shadow-slate-950/20 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:text-base">
                                <x-heroicon-o-clipboard-document-list class="h-5 w-5" />
                                My Requests
                            </a>
                        @else
                            <a href="https://wa.me/9609996210?text=Hi,%20I%20need%20a%20repair%20service" target="_blank" rel="noopener" class="inline-flex min-h-[3.25rem] items-center justify-center gap-2 rounded-2xl bg-green-600 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-950/20 transition hover:bg-green-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-green-300 sm:text-base">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $whatsappIcon }}"/></svg>
                                WhatsApp
                            </a>
                        @endauth
                        <a href="tel:+9609996210" class="inline-flex min-h-[3.25rem] items-center justify-center gap-2 rounded-2xl bg-white px-5 py-3.5 text-sm font-semibold text-slate-900 shadow-lg shadow-slate-950/20 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:text-base">
                            <x-heroicon-o-phone class="h-5 w-5 text-blue-600" />
                            <span class="sm:hidden">Call</span><span class="hidden sm:inline">Call 999 6210</span>
                        </a>
                    </div>

                    <ul class="mt-5 flex flex-wrap gap-x-4 gap-y-2 text-sm text-slate-100 sm:mt-6">
                        @foreach(['Same-day service', 'No hidden charges', 'Trained team'] as $point)
                            <li class="inline-flex items-center gap-1.5">
                                <x-heroicon-s-check-circle class="h-4 w-4 text-emerald-400" />
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="absolute bottom-4 left-1/2 z-20 flex -translate-x-1/2 items-center gap-1 rounded-full border border-white/15 bg-slate-950/75 px-1.5 py-1 shadow-lg backdrop-blur-md sm:bottom-6 sm:gap-2 sm:px-2 sm:py-2" role="group" aria-label="Hero banner controls">
                <button type="button" id="hero-previous" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:h-10 sm:w-10" aria-label="Show previous service banner">
                    <x-heroicon-o-chevron-left class="h-5 w-5" />
                </button>
                <div id="hero-dots" class="flex items-center" role="group" aria-label="Choose a service banner">
                    @foreach($heroBanners as $index => $banner)
                        <button type="button" class="hero-dot inline-flex h-9 w-7 items-center justify-center rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:h-10 sm:w-9" data-slide="{{ $index }}" aria-label="Show banner {{ $index + 1 }}: {{ $banner['guest_badge'] }}" aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"><span class="block h-2.5 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-7 bg-white' : 'w-2.5 bg-white/45' }}"></span></button>
                    @endforeach
                </div>
                <button type="button" id="hero-next" class="inline-flex h-9 w-9 items-center justify-center rounded-full text-white transition hover:bg-white/15 focus:outline-none focus-visible:ring-2 focus-visible:ring-white sm:h-10 sm:w-10" aria-label="Show next service banner">
                    <x-heroicon-o-chevron-right class="h-5 w-5" />
                </button>
            </div>
        </section>

        {{-- QUICK FACTS --}}
        <section class="border-b border-gray-200 bg-white dark:border-slate-800 dark:bg-slate-950" aria-label="Key information">
            <div class="mx-auto grid max-w-6xl grid-cols-3 divide-x divide-gray-200 px-2 py-4 text-center dark:divide-slate-800 sm:px-6 sm:py-5 lg:px-8">
                <div class="px-2">
                    <p class="text-sm font-bold text-gray-900 dark:text-white sm:text-lg">From MVR 350</p>
                    <p class="mt-0.5 text-[11px] leading-tight text-gray-500 dark:text-slate-400 sm:text-sm">Site visit &amp; diagnosis</p>
                </div>
                <div class="px-2">
                    <p class="text-sm font-bold text-gray-900 dark:text-white sm:text-lg">Sat – Thu</p>
                    <p class="mt-0.5 text-[11px] leading-tight text-gray-500 dark:text-slate-400 sm:text-sm">Open until 10 PM, closed Fridays</p>
                </div>
                <div class="px-2">
                    <p class="text-sm font-bold text-gray-900 dark:text-white sm:text-lg">Greater Malé</p>
                    <p class="mt-0.5 text-[11px] leading-tight text-gray-500 dark:text-slate-400 sm:text-sm">Malé, Hulhumalé, Villingili</p>
                </div>
            </div>
        </section>

        {{-- SERVICES SECTION --}}
        <section id="services" class="bg-white py-10 dark:bg-slate-950 sm:py-20" aria-labelledby="services-heading">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mb-6 sm:mb-12 sm:text-center">
                    <h2 id="services-heading" class="text-2xl font-bold text-gray-900 dark:text-white sm:text-4xl">
                        What do you need fixed?
                    </h2>
                    <p class="mt-2 max-w-xl text-sm text-gray-600 dark:text-slate-400 sm:mx-auto sm:mt-3 sm:text-base">
                        Home repair services in Malé City, Hulhumalé Phase 1 &amp; 2, and Villingili.
                    </p>
                </div>

                @php
                    $services = [
                        ['name' => 'AC Repair', 'slug' => 'ac-repair', 'desc' => 'Not cooling, leaking, error codes.'],
                        ['name' => 'Plumbing', 'slug' => 'plumbing', 'desc' => 'Leaks, taps, blocked drains.'],
                        ['name' => 'Electrical', 'slug' => 'electrical', 'desc' => 'Switches, sockets, lights, wiring checks.'],
                        ['name' => 'Washing Machine', 'slug' => 'washing-machine-repair', 'desc' => 'Not spinning, not draining, error codes.'],
                        ['name' => 'Appliances', 'slug' => 'appliance-repair', 'desc' => 'Fridges, microwaves and small appliances.'],
                        ['name' => 'Oven Repair', 'slug' => 'oven-repair', 'desc' => 'Ovens and cookers that will not heat or light.'],
                        ['name' => 'Carpentry', 'slug' => 'carpentry', 'desc' => 'Shelves, cabinets, fittings, light woodwork.', 'is_new' => true],
                        ['name' => 'Door & Lock', 'slug' => 'door-lock-repair', 'desc' => 'Locks, handles, hinges, alignment.'],
                        ['name' => 'Cleaning', 'slug' => 'cleaning', 'desc' => 'Deep clean, move-out, kitchen and bathroom.'],
                        ['name' => 'Small Moving', 'slug' => 'small-moving', 'desc' => 'Furniture and appliances within Greater Malé.'],
                        ['name' => 'Moto Mechanic', 'slug' => 'moto-mechanic', 'desc' => 'On-site tyres, batteries, brakes, basic service.'],
                    ];
                @endphp

                <div class="grid grid-cols-3 gap-x-2 gap-y-5 sm:grid-cols-4 sm:gap-4 lg:grid-cols-6">
                    @foreach($services as $service)
                        <a href="{{ auth()->check() ? route('jobs.create', ['category' => $service['slug']]) : route('services.show', $service['slug']) }}" class="group relative flex flex-col items-center rounded-2xl text-center transition sm:border sm:border-gray-100 sm:bg-gray-50 sm:p-5 sm:hover:-translate-y-1 sm:hover:border-blue-200 sm:hover:shadow-md dark:sm:border-slate-800 dark:sm:bg-slate-900 dark:sm:hover:border-slate-700">
                            @if(!empty($service['is_new']))
                                <span class="absolute -top-1.5 right-1 z-10 rounded-full bg-blue-600 px-1.5 py-0.5 text-[10px] font-bold text-white sm:right-2 sm:top-2">NEW</span>
                            @endif
                            <x-service-icon :name="$service['slug']" class="h-16 w-16 transition group-active:scale-95 sm:h-20 sm:w-20" />
                            <h3 class="mt-2 text-xs font-semibold leading-tight text-gray-900 dark:text-white sm:mt-3 sm:text-sm">{{ $service['name'] }}</h3>
                            <p class="mt-1 hidden text-xs text-gray-500 dark:text-slate-400 sm:block">{{ $service['desc'] }}</p>
                        </a>
                    @endforeach
                    <a href="{{ route('services.index') }}" class="group relative flex flex-col items-center rounded-2xl text-center transition sm:border sm:border-gray-100 sm:bg-gray-50 sm:p-5 sm:hover:-translate-y-1 sm:hover:border-blue-200 sm:hover:shadow-md dark:sm:border-slate-800 dark:sm:bg-slate-900 dark:sm:hover:border-slate-700">
                        <x-service-icon name="all" class="h-16 w-16 transition group-active:scale-95 sm:h-20 sm:w-20" />
                        <h3 class="mt-2 text-xs font-semibold leading-tight text-blue-600 dark:text-blue-400 sm:mt-3 sm:text-sm">All Services</h3>
                        <p class="mt-1 hidden text-xs text-gray-500 dark:text-slate-400 sm:block">See everything we do.</p>
                    </a>
                </div>

                <p class="mt-8 text-sm text-gray-600 dark:text-slate-400 sm:text-center">
                    Also: cabinet and hinge repairs, furniture assembly, wall mounting (TV, shelves), curtain installation, and other small handyman tasks.
                </p>
            </div>
        </section>

        {{-- HOW IT WORKS --}}
        <section id="how-it-works" class="bg-gray-50 py-10 dark:bg-slate-900 sm:py-20" aria-labelledby="how-heading">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mb-6 sm:mb-12 sm:text-center">
                    <h2 id="how-heading" class="text-2xl font-bold text-gray-900 dark:text-white sm:text-4xl">How it works</h2>
                    <p class="mt-2 text-sm text-gray-600 dark:text-slate-400 sm:mt-3 sm:text-base">Three steps from problem to fixed.</p>
                </div>

                @php
                    $steps = [
                        ['icon' => 'chat-bubble-left-right', 'title' => 'Tell us what is wrong', 'text' => 'Send a request online in about a minute, or call or WhatsApp 999 6210.'],
                        ['icon' => 'calendar-days', 'title' => 'We confirm your visit', 'text' => 'We contact you to agree a time. The MVR 350 minimum visit charge is paid before the technician comes.'],
                        ['icon' => 'check-badge', 'title' => 'Fixed, with a clear quote', 'text' => 'Extra parts or work are quoted first and done only after you approve.'],
                    ];
                @endphp
                <ol class="grid gap-3 sm:grid-cols-3 sm:gap-6">
                    @foreach($steps as $index => $step)
                        <li class="flex gap-4 rounded-2xl border border-gray-200 bg-white p-4 dark:border-slate-700 dark:bg-slate-800 sm:flex-col sm:p-6">
                            <div class="relative flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-blue-600 text-white">
                                <x-dynamic-component :component="'heroicon-o-' . $step['icon']" class="h-6 w-6" />
                                <span class="absolute -right-1.5 -top-1.5 flex h-5 w-5 items-center justify-center rounded-full bg-white text-[11px] font-bold text-blue-700 ring-2 ring-blue-600">{{ $index + 1 }}</span>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ $step['title'] }}</h3>
                                <p class="mt-1 text-sm text-gray-600 dark:text-slate-400">{{ $step['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-6 grid grid-cols-2 gap-3 sm:mt-10 sm:flex sm:justify-center">
                    <a href="{{ $bookHref }}" class="col-span-2 inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                        <x-heroicon-o-wrench-screwdriver class="h-5 w-5" />
                        Request a Service
                    </a>
                    <a href="tel:+9609996210" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-5 py-3 font-semibold text-gray-900 transition hover:bg-gray-50 dark:border-slate-600 dark:bg-slate-800 dark:text-white dark:hover:bg-slate-700">
                        <x-heroicon-o-phone class="h-5 w-5" />
                        999 6210
                    </a>
                    <a href="https://wa.me/9609996210" target="_blank" rel="noopener" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-green-600 px-5 py-3 font-semibold text-white transition hover:bg-green-700">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $whatsappIcon }}"/></svg>
                        WhatsApp
                    </a>
                </div>

                {{-- Get the app: shown only when the phone can install it --}}
                <div data-install-app class="mt-6 hidden rounded-2xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-500/30 dark:bg-blue-500/10 sm:mx-auto sm:max-w-2xl">
                    <div class="flex items-center gap-4">
                        <img src="/android-chrome-192x192.png" alt="" width="48" height="48" class="h-12 w-12 flex-shrink-0 rounded-xl">
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-gray-900 dark:text-white">Get the EasyFix app</p>
                            <p class="text-sm text-gray-600 dark:text-slate-300">Add it to your home screen for one-tap booking.</p>
                        </div>
                        <button type="button" class="flex-shrink-0 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Install</button>
                    </div>
                </div>
                <div data-install-ios-hint class="mt-6 hidden rounded-2xl border border-blue-200 bg-blue-50 p-4 dark:border-blue-500/30 dark:bg-blue-500/10 sm:mx-auto sm:max-w-2xl">
                    <div class="flex items-center gap-4">
                        <img src="/apple-touch-icon.png" alt="" width="48" height="48" class="h-12 w-12 flex-shrink-0 rounded-xl">
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-gray-900 dark:text-white">Get the EasyFix app</p>
                            <p class="text-sm text-gray-600 dark:text-slate-300">In Safari, tap Share, then “Add to Home Screen”.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- WHY CHOOSE US --}}
        <section id="pricing" class="bg-white py-10 dark:bg-slate-950 sm:py-20" aria-labelledby="why-heading">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mb-6 sm:mb-12 sm:text-center">
                    <h2 id="why-heading" class="text-2xl font-bold text-gray-900 dark:text-white sm:text-4xl">Why residents choose EasyFix</h2>
                    <p class="mt-2 text-sm text-gray-600 dark:text-slate-400 sm:mt-3 sm:text-base">Trusted by homes and offices across Malé City, Hulhumalé &amp; Villingili.</p>
                </div>

                @php
                    $reasons = [
                        ['icon' => 'user-group', 'tone' => 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400', 'title' => 'Trained Team', 'text' => 'Our own in-house technicians. People we trust and train.'],
                        ['icon' => 'clock', 'tone' => 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400', 'title' => 'Same-Day Service', 'text' => 'Most jobs done the same day. Urgent AC or plumbing issue? We come fast.'],
                        ['icon' => 'banknotes', 'tone' => 'bg-amber-100 text-amber-600 dark:bg-amber-900/30 dark:text-amber-400', 'title' => 'Clear Pricing', 'text' => 'We tell you the cost before starting. No surprise charges at the end.'],
                        ['icon' => 'map-pin', 'tone' => 'bg-purple-100 text-purple-600 dark:bg-purple-900/30 dark:text-purple-400', 'title' => 'All of Greater Malé', 'text' => 'Malé City, Hulhumalé Phase 1 & 2, and Villingili. We know the area.'],
                    ];
                @endphp
                <div class="grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-4">
                    @foreach($reasons as $reason)
                        <div class="rounded-2xl border border-gray-100 bg-gray-50 p-4 dark:border-slate-800 dark:bg-slate-900 sm:p-6">
                            <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl {{ $reason['tone'] }} sm:mb-4">
                                <x-dynamic-component :component="'heroicon-o-' . $reason['icon']" class="h-6 w-6" />
                            </div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white sm:text-base">{{ $reason['title'] }}</h3>
                            <p class="mt-1 text-xs text-gray-600 dark:text-slate-400 sm:mt-2 sm:text-sm">{{ $reason['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="py-10 sm:py-20 bg-gray-50 dark:bg-slate-900" aria-labelledby="projects-heading">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-[2rem] border border-gray-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-950">
                    <div class="grid gap-8 px-6 py-10 sm:px-10 lg:grid-cols-[minmax(0,1.15fr)_auto] lg:items-center lg:gap-10 lg:px-12 lg:py-12">
                        <div>
                            <div class="inline-flex items-center gap-2 rounded-full bg-blue-100 px-3 py-1.5 text-sm font-medium text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                                <x-heroicon-s-building-office-2 class="w-4 h-4" />
                                B2B Project Support
                            </div>
                            <h2 id="projects-heading" class="mt-5 text-2xl font-bold text-gray-900 dark:text-white sm:text-4xl">
                                Have a project in Maldives?
                            </h2>
                            <p class="mt-4 max-w-3xl text-lg text-gray-600 dark:text-slate-400">
                                Need reliable local technicians or subcontractors for your project? EasyFix supports contractors, hotels, guest houses, offices, and property owners with AC, electrical, plumbing, maintenance, appliance installation, IT/networking, and handyman works.
                            </p>
                        </div>
                        <div class="flex flex-col gap-4 sm:flex-row lg:flex-col">
                            <a href="{{ route('subcontractor') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-blue-950/20 transition hover:bg-blue-700">
                                <x-heroicon-o-building-office-2 class="w-5 h-5" />
                                Hire EasyFix as a Subcontractor
                            </a>
                            <a href="mailto:munaad@micronet.mv?subject=Project%20Support%20Inquiry%20-%20EasyFix" class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-6 py-3.5 font-semibold text-gray-900 transition hover:bg-gray-50 dark:border-slate-700 dark:bg-slate-900 dark:text-white dark:hover:bg-slate-800">
                                <x-heroicon-o-envelope class="w-5 h-5" />
                                Email Project Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- LATEST FROM THE BLOG --}}
        @if($latestPosts->count())
        <section class="py-10 sm:py-20 bg-gray-50 dark:bg-slate-900">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h2 class="text-2xl sm:text-4xl font-bold text-gray-900 dark:text-white">Latest from the Blog</h2>
                        <p class="mt-3 text-gray-600 dark:text-slate-400">Tips, guides, and updates for your home.</p>
                    </div>
                    <a href="{{ route('blog.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition-colors">
                        View all articles
                        <x-heroicon-o-arrow-right class="w-4 h-4" />
                    </a>
                </div>

                @php $latest = $latestPosts->first(); @endphp
                <a href="{{ route('blog.show', $latest->slug) }}"
                   class="group grid md:grid-cols-2 bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 overflow-hidden hover:shadow-xl hover:border-blue-200 dark:hover:border-slate-600 transition-all duration-300 md:h-[400px]">
                    {{-- Image --}}
                    <div class="overflow-hidden bg-gray-100 dark:bg-slate-700 aspect-[16/9] md:aspect-auto md:h-full">
                        @if($latest->featured_image_url)
                            <img src="{{ $latest->featured_image_url }}" loading="lazy" decoding="async"
                                 alt="{{ $latest->title }}"
                                 class="w-full h-full object-contain md:object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-blue-50 via-blue-100 to-indigo-100 dark:from-slate-700 dark:via-slate-600 dark:to-slate-700 flex items-center justify-center">
                                <x-heroicon-o-newspaper class="w-16 h-16 text-blue-200 dark:text-slate-500" />
                            </div>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="flex flex-col justify-center px-8 py-8 lg:px-10">
                        <time datetime="{{ $latest->published_at->toDateString() }}"
                              class="text-xs font-medium text-gray-400 dark:text-slate-500 uppercase tracking-wide">
                            {{ $latest->published_at->format('F d, Y') }}
                        </time>
                        <h3 class="mt-3 text-2xl lg:text-3xl font-bold text-gray-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors leading-tight line-clamp-3">
                            {{ $latest->title }}
                        </h3>
                        @if($latest->excerpt)
                            <p class="mt-4 text-gray-600 dark:text-slate-400 leading-relaxed line-clamp-3">
                                {{ $latest->excerpt }}
                            </p>
                        @endif
                        <span class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400 group-hover:gap-3 transition-all">
                            Read more
                            <x-heroicon-o-arrow-right class="w-4 h-4" />
                        </span>
                    </div>
                </a>
            </div>
        </section>
        @endif

        {{-- FAQ SECTION --}}
        <section id="faq" class="py-10 sm:py-20 bg-gray-50 dark:bg-slate-900" aria-labelledby="faq-heading">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 id="faq-heading" class="text-2xl sm:text-4xl font-bold text-gray-900 dark:text-white">
                        Frequently Asked Questions
                    </h2>
                    <p class="mt-3 text-gray-600 dark:text-slate-400">
                        A few key answers before you book. Visit the full FAQ page for everything else.
                    </p>
                </div>

                <div class="space-y-4">
                    @foreach($featuredFaqItems as $item)
                        <details class="bg-white dark:bg-slate-800 rounded-xl border border-gray-200 dark:border-slate-700 p-4">
                            <summary class="font-semibold text-gray-900 dark:text-white cursor-pointer">
                                {{ $item['question'] }}
                            </summary>
                            <p class="mt-3 text-gray-600 dark:text-slate-400 text-sm">
                                {{ $item['answer'] }}
                            </p>
                        </details>
                    @endforeach
                </div>

                <div class="mt-8 text-center">
                    <a href="{{ route('faq') }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-900 shadow-sm hover:bg-gray-50 dark:border-slate-700 dark:bg-slate-800 dark:text-white dark:hover:bg-slate-700">
                        <x-heroicon-o-question-mark-circle class="w-5 h-5" />
                        View all FAQs
                    </a>
                </div>
            </div>
        </section>

        {{-- CTA SECTION --}}
        <section class="bg-blue-600 py-12 dark:bg-blue-700 sm:py-20" aria-labelledby="cta-heading">
            <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                <h2 id="cta-heading" class="mb-3 text-2xl font-bold text-white sm:mb-4 sm:text-4xl">Need a repair or fix?</h2>
                <p class="mx-auto mb-6 max-w-xl text-blue-100 sm:mb-8 sm:text-lg">
                    Don't let small problems become big headaches. Book EasyFix for same-day repairs across the Greater Malé Area.
                </p>
                <div class="grid grid-cols-2 gap-3 sm:flex sm:justify-center sm:gap-4">
                    <a href="{{ $bookHref }}" class="col-span-2 inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-white px-8 py-3.5 font-semibold text-blue-700 transition hover:bg-blue-50">
                        <x-heroicon-o-wrench-screwdriver class="h-5 w-5" />
                        Request a Service
                    </a>
                    <a href="tel:+9609996210" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-blue-400 bg-blue-700 px-6 py-3.5 font-semibold text-white transition hover:bg-blue-800 dark:bg-blue-800">
                        <x-heroicon-o-phone class="h-5 w-5" />
                        <span class="sm:hidden">Call</span><span class="hidden sm:inline">Call 999 6210</span>
                    </a>
                    <a href="https://wa.me/9609996210?text=Hi,%20I%20need%20a%20repair%20service" target="_blank" rel="noopener" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-green-600 px-6 py-3.5 font-semibold text-white transition hover:bg-green-700">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $whatsappIcon }}"/></svg>
                        WhatsApp
                    </a>
                </div>
            </div>
        </section>
    </main>

    {{-- FOOTER --}}
    <footer id="contact" class="bg-gray-900 dark:bg-slate-950 text-gray-400">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Company Info --}}
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <x-heroicon-o-wrench-screwdriver class="w-4 h-4 text-white" />
                        </div>
                        <span class="text-lg font-bold text-white">EasyFix</span>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-slate-400 mb-4">
                        Your trusted handyman service in Greater Malé Area, Maldives. Same-day home repairs.
                    </p>
                    <p class="text-sm text-gray-500 dark:text-slate-400">
                        A service by Micronet
                    </p>
                </div>

                {{-- Services --}}
                <div>
                    <h4 class="text-white font-semibold mb-4">Our Services</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('services.show', 'ac-repair') }}" class="hover:text-white">AC Repair</a></li>
                        <li><a href="{{ route('services.show', 'appliance-repair') }}" class="hover:text-white">Appliances Repair</a></li>
                        <li><a href="{{ route('services.show', 'washing-machine-repair') }}" class="hover:text-white">Washing Machine Repair</a></li>
                        <li><a href="{{ route('services.show', 'electrical') }}" class="hover:text-white">Electrical</a></li>
                        <li><a href="{{ route('services.show', 'plumbing') }}" class="hover:text-white">Plumbing</a></li>
                        <li><a href="{{ route('services.show', 'carpentry') }}" class="hover:text-white">Carpentry</a></li>
                        <li><a href="{{ route('services.show', 'door-lock-repair') }}" class="hover:text-white">Door & Lock Repair</a></li>
                        <li><a href="{{ route('services.show', 'cleaning') }}" class="hover:text-white">Cleaning</a></li>
                        <li><a href="{{ route('services.show', 'small-moving') }}" class="hover:text-white">Small Moving</a></li>
                        <li><a href="{{ route('services.show', 'moto-mechanic') }}" class="hover:text-white">Moto Mechanic</a></li>
                    </ul>
                </div>

                {{-- Areas Served --}}
                <div>
                    <h4 class="text-white font-semibold mb-4">Areas We Serve</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Malé City</li>
                        <li>Hulhumalé Phase 1</li>
                        <li>Hulhumalé Phase 2</li>
                        <li>Villingili</li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="text-white font-semibold mb-4">Contact Us</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-2">
                        <x-heroicon-o-phone class="w-4 h-4 text-gray-500 dark:text-slate-400" />
                            <a href="tel:+9609996210" class="hover:text-white">+960 999 6210</a>
                        </li>
                        <li class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-500 dark:text-slate-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            <a href="https://wa.me/9609996210" target="_blank" class="hover:text-white">WhatsApp</a>
                        </li>
                        <li class="flex items-center gap-2">
                        <x-heroicon-o-envelope class="w-4 h-4 text-gray-500 dark:text-slate-400" />
                            <a href="mailto:hello@micronet.mv" class="hover:text-white">hello@micronet.mv</a>
                        </li>
                        <li class="flex items-start gap-2">
                        <x-heroicon-o-map-pin class="w-4 h-4 text-gray-500 dark:text-slate-400 mt-0.5" />
                            <span>Greater Malé Area, Maldives</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div class="pt-8 mt-8 border-t border-gray-800 dark:border-slate-700 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-gray-500 dark:text-slate-400">
                <p>&copy; {{ date('Y') }} EasyFix by Micronet. All rights reserved.</p>
                <p>Handyman Services in Greater Malé Area, Maldives</p>
            </div>
        </div>
    </footer>

    <x-mobile-tabbar />

    <script>
    (function() {
        const hero = document.getElementById('hero');
        if (!hero) return;

        const backgrounds = Array.from(hero.querySelectorAll('.hero-bg'));
        const slides = Array.from(hero.querySelectorAll('.hero-slide'));
        const dots = Array.from(hero.querySelectorAll('.hero-dot'));
        const total = slides.length;
        const isPhone = () => window.matchMedia('(max-width: 767px)').matches;
        let activeSlide = 0;
        let rotationTimer;

        // Fetch a banner photo the first time it is needed (the first one loads with the page).
        function loadBackground(index) {
            const picture = backgrounds[index];
            if (!picture) return;
            const source = picture.querySelector('source[data-srcset]');
            const image = picture.querySelector('img[data-src]');
            if (source) { source.srcset = source.dataset.srcset; source.removeAttribute('data-srcset'); }
            if (image) { image.src = image.dataset.src; image.removeAttribute('data-src'); }
        }

        function showSlide(index) {
            activeSlide = (index + total) % total;
            loadBackground(activeSlide);
            loadBackground((activeSlide + 1) % total);

            backgrounds.forEach((picture, i) => {
                picture.classList.toggle('opacity-100', i === activeSlide);
                picture.classList.toggle('opacity-0', i !== activeSlide);
            });
            slides.forEach((slide, i) => {
                const on = i === activeSlide;
                slide.classList.toggle('opacity-100', on);
                slide.classList.toggle('opacity-0', !on);
                slide.classList.toggle('invisible', !on);
                if (on) slide.removeAttribute('aria-hidden'); else slide.setAttribute('aria-hidden', 'true');
            });
            dots.forEach((dot, i) => {
                const selected = i === activeSlide;
                const indicator = dot.querySelector('span');
                indicator.classList.toggle('w-7', selected);
                indicator.classList.toggle('bg-white', selected);
                indicator.classList.toggle('w-2.5', !selected);
                indicator.classList.toggle('bg-white/45', !selected);
                dot.setAttribute('aria-pressed', selected ? 'true' : 'false');
            });
        }

        function stopRotation() {
            window.clearInterval(rotationTimer);
            rotationTimer = undefined;
        }

        function startDesktopRotation() {
            stopRotation();
            if (!isPhone() && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                rotationTimer = window.setInterval(() => showSlide(activeSlide + 1), 6500);
            }
        }

        document.getElementById('hero-previous')?.addEventListener('click', () => showSlide(activeSlide - 1));
        document.getElementById('hero-next')?.addEventListener('click', () => showSlide(activeSlide + 1));
        dots.forEach((dot) => dot.addEventListener('click', () => showSlide(Number(dot.dataset.slide))));
        hero.addEventListener('mouseenter', stopRotation);
        hero.addEventListener('mouseleave', startDesktopRotation);
        hero.addEventListener('focusin', stopRotation);
        hero.addEventListener('focusout', startDesktopRotation);
        window.addEventListener('resize', startDesktopRotation, { passive: true });

        let touchStartX = null;
        hero.addEventListener('touchstart', (event) => {
            touchStartX = event.changedTouches[0]?.clientX ?? null;
        }, { passive: true });
        hero.addEventListener('touchend', (event) => {
            if (touchStartX === null) return;
            const swipeDistance = event.changedTouches[0].clientX - touchStartX;
            if (Math.abs(swipeDistance) > 50) showSlide(activeSlide + (swipeDistance < 0 ? 1 : -1));
            touchStartX = null;
        }, { passive: true });

        // Get the second photo ready once the page has finished loading, then start rotating.
        window.addEventListener('load', () => loadBackground(1));
        startDesktopRotation();
    })();
    </script>
</body>
</html>
