<!DOCTYPE html>
<html lang="en-MV" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <x-adsense-verification />
    <x-local-business-schema />

    <title>Subcontractor &amp; Project Support in Maldives | EasyFix.mv</title>
    <meta name="description" content="Need a subcontractor in Maldives or project support in Maldives? EasyFix provides trusted local technicians and project coordination for AC, electrical, plumbing, maintenance, hotel support, handyman works, and installation jobs across Maldives.">
    <meta name="keywords" content="subcontractor in Maldives, project support Maldives, project management in Maldives, maintenance contractor Maldives, AC contractor Maldives, electrical and plumbing works Maldives, hotel maintenance Maldives, handyman services Maldives">

    <x-seo-meta
        title="Subcontractor & Project Support in Maldives | EasyFix.mv"
        description="Need a subcontractor in Maldives or project support in Maldives? EasyFix provides trusted local technicians and project coordination for AC, electrical, plumbing, maintenance, hotel support, handyman works, and installation jobs across Maldives."
        :image="url('/og-image.png')"
        :url="route('subcontractor')"
        type="website"
    />
    <meta property="og:locale" content="en_MV">

    <link rel="canonical" href="{{ route('subcontractor') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="shortcut icon" href="/favicon-32x32.png" type="image/png">
    <x-pwa-head />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark' || (! saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
    </style>
</head>
@php
    $projectEmail = 'munaad@micronet.mv';
    $emailSubject = rawurlencode('Project Support Inquiry - EasyFix');
    $emailBody = rawurlencode("Hello EasyFix,\r\n\r\nI would like to request project/subcontracting support.\r\n\r\nProject Location:\r\nType of Work:\r\nExpected Start Date:\r\nProject Details:\r\n\r\nThank you.");
    $emailLink = "mailto:{$projectEmail}?subject={$emailSubject}";
    $emailLinkWithBody = "mailto:{$projectEmail}?subject={$emailSubject}&body={$emailBody}";
@endphp
<body class="antialiased bg-white text-gray-900 dark:bg-slate-950 dark:text-slate-100">
    <x-navbar />

    <main>
        <section class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-slate-900">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(59,130,246,0.18),transparent_36%),radial-gradient(circle_at_bottom_right,rgba(16,185,129,0.12),transparent_32%)]"></div>
            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24">
                <div class="grid gap-8 lg:grid-cols-[minmax(0,1.2fr)_21rem] lg:items-start">
                    <div class="max-w-4xl">
                        <div class="inline-flex items-center gap-2 rounded-full border border-blue-300/20 bg-blue-500/10 px-3 py-1.5 text-sm font-medium text-blue-100">
                            <x-heroicon-s-building-office-2 class="w-4 h-4" />
                            Subcontractor in Maldives
                        </div>

                        <h1 class="mt-6 text-4xl font-bold leading-[1.15] text-white sm:text-5xl lg:text-[3.35rem]">
                            Need Local Project Support in Maldives?
                        </h1>

                        <p class="mt-7 max-w-3xl text-lg text-slate-200 sm:text-xl">
                            EasyFix helps contractors, hotels, offices, shops, and property owners get reliable technicians for subcontracting, project management, maintenance, installation, and repair works across Maldives.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-2 text-sm font-medium text-slate-100">
                            <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1.5">AC</span>
                            <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1.5">Electrical</span>
                            <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1.5">Plumbing</span>
                            <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1.5">Maintenance</span>
                            <span class="rounded-full border border-white/15 bg-white/5 px-3 py-1.5">IT & Networking</span>
                        </div>

                        <div class="mt-10 flex flex-col gap-4 sm:flex-row">
                            <a href="{{ $emailLink }}" class="inline-flex items-center justify-center gap-2 rounded-xl border border-blue-400/70 bg-blue-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-blue-950/30 transition hover:bg-blue-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-300 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950">
                                <x-heroicon-o-envelope class="w-5 h-5" />
                                Email
                            </a>
                            <a href="https://wa.me/9609996210" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-300/70 bg-emerald-50 px-6 py-3.5 font-semibold text-emerald-950 shadow-lg shadow-emerald-950/10 transition hover:bg-emerald-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-200 focus-visible:ring-offset-2 focus-visible:ring-offset-slate-950">
                                <x-heroicon-o-phone class="w-5 h-5" />
                                Call Us
                            </a>
                        </div>
                    </div>

                    <aside class="rounded-[2rem] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/30 backdrop-blur-md lg:mt-[8.75rem]">
                        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-blue-200">Why teams choose EasyFix</p>
                        <ul class="mt-5 space-y-4 text-sm text-slate-200">
                            <li class="flex items-start gap-3">
                                <x-heroicon-s-check-circle class="mt-0.5 h-5 w-5 flex-shrink-0 text-emerald-300" />
                                <span>Reliable local technicians for planned and urgent project work.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <x-heroicon-s-check-circle class="mt-0.5 h-5 w-5 flex-shrink-0 text-emerald-300" />
                                <span>Project coordination and maintenance support across Maldives.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <x-heroicon-s-check-circle class="mt-0.5 h-5 w-5 flex-shrink-0 text-emerald-300" />
                                <span>Clear communication for contractors, hotels, offices, and property owners.</span>
                            </li>
                        </ul>
                    </aside>
                </div>
            </div>
        </section>

        <section class="bg-white py-16 dark:bg-slate-950">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">
                        Project &amp; Subcontracting Services We Support
                    </h2>
                    <p class="mt-4 text-lg text-gray-600 dark:text-slate-400">
                        EasyFix supports subcontracting, maintenance contractor Maldives work, installations, repairs, and project support across islands, resorts, offices, and commercial sites.
                    </p>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ([
                        'AC installation and servicing',
                        'Electrical works',
                        'Plumbing works',
                        'Appliance installation',
                        'CCTV, IT and networking',
                        'General handyman works',
                        'Small renovation support',
                        'Hotel, guest house and office maintenance',
                        'Emergency repair and maintenance jobs',
                    ] as $service)
                        <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5 dark:border-slate-800 dark:bg-slate-900">
                            <div class="flex items-start gap-3">
                                <div class="mt-1 rounded-xl bg-blue-100 p-2 text-blue-600 dark:bg-blue-900/30 dark:text-blue-300">
                                    <x-heroicon-o-wrench-screwdriver class="h-5 w-5" />
                                </div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $service }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-10 rounded-2xl border border-gray-200 bg-blue-50/70 px-6 py-5 dark:border-slate-800 dark:bg-slate-900/70">
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-blue-700 dark:text-blue-300">Where We Support Projects</p>
                    <p class="mt-3 text-base leading-7 text-gray-700 dark:text-slate-300">
                        EasyFix supports subcontracting, maintenance, and project support in <strong>Malé City</strong>, <strong>Hulhumalé</strong>, nearby islands, guest houses, offices, and selected <strong>resort island</strong> work where local technical support is needed.
                    </p>
                </div>
            </div>
        </section>

        <section class="bg-gray-50 py-16 dark:bg-slate-900">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
                    <div>
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">
                            Need Technicians in Maldives?
                        </h2>
                        <p class="mt-4 text-lg text-gray-600 dark:text-slate-400">
                            We provide trusted local manpower, technical support, and project management support for work across Maldives.
                        </p>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3 lg:self-center">
                        @foreach ([
                            ['label' => 'Hotels & Resorts', 'icon' => 'building-office-2'],
                            ['label' => 'Construction Teams', 'icon' => 'wrench-screwdriver'],
                            ['label' => 'HVAC & Maintenance', 'icon' => 'sun'],
                            ['label' => 'Foreign Contractors', 'icon' => 'globe-alt'],
                            ['label' => 'Offices & Retail', 'icon' => 'building-storefront'],
                            ['label' => 'Property Managers', 'icon' => 'home-modern'],
                        ] as $group)
                            <div class="rounded-xl border border-gray-300 bg-white px-4 py-3 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md dark:border-slate-700 dark:bg-slate-950 dark:hover:border-blue-700">
                                <div class="flex items-center gap-3">
                                    <div class="rounded-lg bg-emerald-100 p-2 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                        <x-dynamic-component :component="'heroicon-o-' . $group['icon']" class="h-4 w-4" />
                                    </div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $group['label'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-white py-16 dark:bg-slate-950">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">
                        Frequently Asked Questions
                    </h2>
                    <p class="mt-4 text-lg text-gray-600 dark:text-slate-400">
                        A few quick answers for companies looking for subcontractor or project support in Maldives.
                    </p>
                </div>

                <div class="mt-10 space-y-4">
                    @foreach ([
                        [
                            'question' => 'Do you support projects only in Malé and Hulhumalé?',
                            'answer' => 'No. We support work in Malé, Hulhumalé, nearby islands, and selected resort or remote project locations depending on scope.',
                        ],
                        [
                            'question' => 'Can EasyFix help with project management in Maldives?',
                            'answer' => 'Yes. If needed, EasyFix can support local coordination, technician management, site follow-up, and project execution support.',
                        ],
                        [
                            'question' => 'Who usually works with EasyFix?',
                            'answer' => 'Construction teams, hotels, offices, retail spaces, guest houses, foreign contractors, and property managers use EasyFix for technical and maintenance support.',
                        ],
                    ] as $faq)
                        <details class="rounded-2xl border border-gray-200 bg-gray-50 p-5 dark:border-slate-800 dark:bg-slate-900">
                            <summary class="cursor-pointer list-none font-semibold text-gray-900 dark:text-white">
                                {{ $faq['question'] }}
                            </summary>
                            <p class="mt-3 text-sm leading-7 text-gray-600 dark:text-slate-400">
                                {{ $faq['answer'] }}
                            </p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="bg-blue-600 py-16 dark:bg-blue-700">
            <div class="max-w-4xl mx-auto px-4 text-center sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-white sm:text-4xl">
                    Your Local Project Partner in Maldives
                </h2>
                <p class="mt-4 text-lg text-blue-100">
                    Email your project location, scope of work, expected start date, and any photos or drawings to:
                </p>
                <p class="mt-6 text-2xl font-bold text-white">
                    <a href="mailto:{{ $projectEmail }}" class="hover:underline">{{ $projectEmail }}</a>
                </p>
            </div>
        </section>
    </main>

    <footer class="bg-gray-900 text-gray-400 dark:bg-slate-950">
        <div class="max-w-6xl mx-auto px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid gap-8 md:grid-cols-3">
                <div>
                    <p class="text-lg font-semibold text-white">Easy Fix by Micronet</p>
                    <p class="mt-3 text-sm text-gray-400 dark:text-slate-400">
                        Local subcontracting, project support, and project management support across Maldives.
                    </p>
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-gray-300">Contact</p>
                    <div class="mt-3 space-y-2 text-sm">
                        <p><a href="mailto:{{ $projectEmail }}" class="hover:text-white">{{ $projectEmail }}</a></p>
                        <p><a href="tel:+9609996210" class="hover:text-white">+960 999 6210</a></p>
                        <p><a href="https://wa.me/9609996210" target="_blank" rel="noopener" class="hover:text-white">WhatsApp EasyFix</a></p>
                    </div>
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.18em] text-gray-300">Keywords</p>
                    <p class="mt-3 text-sm text-gray-400 dark:text-slate-400">
                        Subcontractor in Maldives, project support Maldives, project management in Maldives, hotel maintenance Maldives.
                    </p>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-800 pt-6 text-sm text-gray-500 dark:text-slate-500">
                &copy; {{ date('Y') }} Easy Fix by Micronet. All rights reserved.
            </div>
        </div>
    </footer>
<x-mobile-tabbar />
</body>
</html>
