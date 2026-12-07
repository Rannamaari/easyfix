<x-app-layout>
    @php
        $user = Auth::user();
        $firstName = \Illuminate\Support\Str::of($user->name)->before(' ');
        $jobUpdateCount = $user->isCustomer() ? $user->unreadJobUpdateCount() : 0;
    @endphp

    <div class="py-5 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-4 px-4 sm:px-6">

            @if($user->isProvider())
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hi {{ $firstName }}</h1>
                    <p class="mt-1 text-gray-600 dark:text-slate-300">See the jobs assigned to you and update their status.</p>
                    <a href="{{ route('provider.index') }}" class="mt-5 inline-flex min-h-12 items-center gap-2 rounded-xl bg-blue-600 px-5 font-semibold text-white hover:bg-blue-700">
                        <x-heroicon-o-clipboard-document-list class="h-5 w-5" />
                        View My Jobs
                    </a>
                </div>
            @elseif($user->isAdmin())
                <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hi {{ $firstName }}</h1>
                    <p class="mt-1 text-gray-600 dark:text-slate-300">Manage requests, quotes and customers in the admin panel.</p>
                    <a href="{{ url('/admin') }}" class="mt-5 inline-flex min-h-12 items-center gap-2 rounded-xl bg-blue-600 px-5 font-semibold text-white hover:bg-blue-700">
                        <x-heroicon-o-cog-6-tooth class="h-5 w-5" />
                        Go to Admin Panel
                    </a>
                </div>
            @else
                {{-- Pick a service: one tap opens the request form with it already chosen --}}
                <section class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 sm:p-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hi {{ $firstName }}, what do you need fixed?</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">Tap a service to start your request.</p>

                    <div class="mt-5 grid grid-cols-3 gap-x-2 gap-y-4 sm:grid-cols-4">
                        @foreach($categories as $category)
                            <a href="{{ route('jobs.create', ['category' => $category->slug]) }}" class="group flex flex-col items-center rounded-2xl p-1 text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400">
                                <x-service-icon :name="$category->illustrationName()" class="h-16 w-16 transition group-hover:scale-105 group-active:scale-95" />
                                <span class="mt-1.5 text-xs font-semibold leading-tight text-gray-900 dark:text-white sm:text-sm">{{ $category->name }}</span>
                            </a>
                        @endforeach
                    </div>

                    <a href="{{ route('jobs.create') }}" class="mt-6 flex min-h-[3.25rem] w-full items-center justify-center gap-2 rounded-2xl bg-blue-600 px-6 font-semibold text-white shadow-lg shadow-blue-600/20 hover:bg-blue-700">
                        <x-heroicon-o-wrench-screwdriver class="h-5 w-5" />
                        Request a Service
                    </a>
                </section>

                {{-- Recent requests --}}
                <section class="rounded-2xl border border-gray-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                    <div class="flex items-center justify-between p-4 sm:px-6">
                        <h2 class="flex items-center gap-2 text-lg font-semibold text-gray-900 dark:text-white">
                            My requests
                            @if($jobUpdateCount > 0)
                                <span class="inline-flex min-w-6 items-center justify-center rounded-full bg-red-500 px-2 py-0.5 text-xs font-semibold text-white">{{ $jobUpdateCount }}</span>
                            @endif
                        </h2>
                        @if($recentJobs->isNotEmpty())
                            <a href="{{ route('jobs.index') }}" class="text-sm font-semibold text-blue-600 dark:text-blue-400">View all</a>
                        @endif
                    </div>

                    @forelse($recentJobs as $job)
                        <a href="{{ route('jobs.show', $job) }}" class="flex items-center gap-3 border-t border-gray-100 p-4 hover:bg-gray-50 dark:border-slate-800 dark:hover:bg-slate-800/60 sm:px-6">
                            <x-service-icon :name="$job->category?->illustrationName() ?? 'default'" class="h-11 w-11 flex-shrink-0" />
                            <div class="min-w-0 flex-1">
                                <p class="flex flex-wrap items-center gap-2 text-sm font-semibold text-gray-900 dark:text-white">
                                    #{{ $job->id }} {{ $job->category?->name }}
                                    <span class="rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800 dark:bg-blue-500/20 dark:text-blue-200">{{ $job->status->label() }}</span>
                                    @if($job->hasUnreadCustomerUpdate())
                                        <span class="rounded-full bg-red-500 px-2 py-0.5 text-xs font-semibold text-white">New update</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 truncate text-sm text-gray-500 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($job->description, 70) }}</p>
                            </div>
                            <x-heroicon-o-chevron-right class="h-5 w-5 flex-shrink-0 text-gray-400" />
                        </a>
                    @empty
                        <p class="border-t border-gray-100 p-4 text-sm text-gray-500 dark:border-slate-800 dark:text-slate-400 sm:px-6">
                            No requests yet. Tap a service above to send your first one.
                        </p>
                    @endforelse
                </section>

                <div class="grid grid-cols-2 gap-3">
                    <a href="tel:+9609996210" class="flex min-h-12 items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white font-semibold text-gray-900 hover:bg-gray-50 dark:border-slate-700 dark:bg-slate-900 dark:text-white">
                        <x-heroicon-o-phone class="h-5 w-5 text-blue-600" />
                        Call 999 6210
                    </a>
                    <a href="https://wa.me/9609996210" target="_blank" rel="noopener" class="flex min-h-12 items-center justify-center gap-2 rounded-xl bg-green-600 font-semibold text-white hover:bg-green-700">
                        WhatsApp
                    </a>
                </div>
            @endif

            <p class="pt-2 text-center text-xs text-gray-500 dark:text-slate-400">
                EasyFix by Micronet · Janavaree Hingun, near Dharubaarige, Malé · hello@micronet.mv
            </p>
        </div>
    </div>
</x-app-layout>
