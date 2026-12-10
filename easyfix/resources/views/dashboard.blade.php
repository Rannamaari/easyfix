<x-app-layout>
    @php
        $user = Auth::user();
        $firstName = \Illuminate\Support\Str::of($user->name)->before(' ');
        $card = 'rounded-2xl border border-gray-200 bg-white dark:border-slate-800 dark:bg-slate-900';
    @endphp

    <div class="py-5 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-4 px-4 sm:px-6">

            @if(session('success'))
                <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-200" role="status">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-800 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200" role="alert">{{ session('error') }}</div>
            @endif

            @if($user->isProvider())
                <div class="{{ $card }} p-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hi {{ $firstName }}</h1>
                    <p class="mt-1 text-gray-600 dark:text-slate-300">See the jobs assigned to you and update their status.</p>
                    <a href="{{ route('provider.index') }}" class="mt-5 inline-flex min-h-12 items-center gap-2 rounded-xl bg-blue-600 px-5 font-semibold text-white hover:bg-blue-700">
                        <x-heroicon-o-clipboard-document-list class="h-5 w-5" />
                        View My Jobs
                    </a>
                </div>
            @elseif($user->isAdmin())
                <div class="{{ $card }} p-6">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hi {{ $firstName }}</h1>
                    <p class="mt-1 text-gray-600 dark:text-slate-300">Manage requests, quotes and customers in the admin panel.</p>
                    <a href="{{ url('/admin') }}" class="mt-5 inline-flex min-h-12 items-center gap-2 rounded-xl bg-blue-600 px-5 font-semibold text-white hover:bg-blue-700">
                        <x-heroicon-o-cog-6-tooth class="h-5 w-5" />
                        Go to Admin Panel
                    </a>
                </div>
            @else
                <div class="flex items-center justify-between gap-3">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Hi {{ $firstName }}</h1>
                    <a href="{{ route('jobs.create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700">
                        <x-heroicon-o-plus class="h-5 w-5" />
                        New Request
                    </a>
                </div>

                {{-- The request that is in progress right now --}}
                @if($activeJob)
                    @php
                        $status = $activeJob->status;
                        $openUpdate = $activeJob->updateRequests->firstWhere('status', 'open');
                        $needsAction = in_array($status, [\App\Enums\JobStatus::Quoted, \App\Enums\JobStatus::VisitChargeRequired], true);
                    @endphp
                    <section class="{{ $card }} overflow-hidden" aria-labelledby="active-request-heading">
                        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3 dark:border-slate-800 sm:px-6">
                            <h2 id="active-request-heading" class="text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">Your current request</h2>
                            @if($activeJob->hasUnreadCustomerUpdate())
                                <span class="rounded-full bg-red-500 px-2.5 py-0.5 text-xs font-semibold text-white">New update</span>
                            @endif
                        </div>

                        <div class="p-4 sm:p-6">
                            <div class="flex items-start gap-3">
                                <x-service-icon :name="$activeJob->category?->illustrationName() ?? 'default'" class="h-14 w-14 flex-shrink-0" />
                                <div class="min-w-0 flex-1">
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $activeJob->category?->name ?? 'Service request' }}</p>
                                    <p class="truncate text-sm text-gray-500 dark:text-slate-400">#{{ $activeJob->id }} · {{ \Illuminate\Support\Str::limit($activeJob->description, 60) }}</p>
                                </div>
                            </div>

                            <div class="mt-5">
                                <x-request-progress :status="$status" />
                            </div>

                            <div class="mt-4 flex items-start gap-3 rounded-xl p-3 {{ $needsAction ? 'bg-amber-50 dark:bg-amber-500/10' : 'bg-blue-50 dark:bg-blue-500/10' }}">
                                <x-dynamic-component :component="$status->icon()" class="mt-0.5 h-5 w-5 flex-shrink-0 {{ $needsAction ? 'text-amber-600 dark:text-amber-300' : 'text-blue-600 dark:text-blue-300' }}" />
                                <div class="text-sm">
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $status->label() }}</p>
                                    <p class="text-gray-700 dark:text-slate-300">{{ $status->customerMessage() }}</p>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">Updated {{ $activeJob->updated_at->diffForHumans() }}</p>
                                </div>
                            </div>

                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                <a href="{{ route('jobs.show', $activeJob) }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 font-semibold text-white hover:bg-blue-700">
                                    @if($status === \App\Enums\JobStatus::Quoted)
                                        <x-heroicon-o-document-text class="h-5 w-5" />
                                        Review Quote
                                    @else
                                        <x-heroicon-o-eye class="h-5 w-5" />
                                        View Details
                                    @endif
                                </a>

                                @if($openUpdate)
                                    <span class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-5 text-sm font-medium text-gray-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                        <x-heroicon-o-clock class="h-5 w-5" />
                                        Update asked {{ $openUpdate->created_at->diffForHumans() }}
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('jobs.update-requests.store', $activeJob) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-5 font-semibold text-gray-900 hover:bg-gray-50 dark:border-slate-600 dark:bg-slate-900 dark:text-white dark:hover:bg-slate-800">
                                            <x-heroicon-o-bell-alert class="h-5 w-5 text-blue-600 dark:text-blue-400" />
                                            Ask for an Update
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </section>
                @endif

                {{-- Start a new request --}}
                <section class="{{ $card }} p-4 sm:p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $activeJob ? 'Need something else?' : 'What do you need fixed?' }}</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">Tap a service to start a request.</p>

                    <div class="mt-4 grid grid-cols-3 gap-x-2 gap-y-4 sm:grid-cols-6">
                        @foreach($categories as $category)
                            <a href="{{ route('jobs.create', ['category' => $category->slug]) }}" class="group flex flex-col items-center rounded-2xl p-1 text-center focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-400">
                                <x-service-icon :name="$category->illustrationName()" class="h-14 w-14 transition group-hover:scale-105 group-active:scale-95" />
                                <span class="mt-1.5 text-xs font-semibold leading-tight text-gray-900 dark:text-white">{{ $category->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>

                {{-- Other requests --}}
                <section class="{{ $card }} overflow-hidden">
                    <div class="flex items-center justify-between p-4 sm:px-6">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $activeJob ? 'Other requests' : 'My requests' }}</h2>
                        <a href="{{ route('jobs.index') }}" class="text-sm font-semibold text-blue-600 dark:text-blue-400">View all</a>
                    </div>
                    <div class="divide-y divide-gray-100 border-t border-gray-100 dark:divide-slate-800 dark:border-slate-800">
                        @forelse($otherJobs as $job)
                            <x-request-row :job="$job" />
                        @empty
                            <p class="p-4 text-sm text-gray-500 dark:text-slate-400 sm:px-6">
                                {{ $activeJob ? 'No other requests yet.' : 'No requests yet. Tap a service above to send your first one.' }}
                            </p>
                        @endforelse
                    </div>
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
