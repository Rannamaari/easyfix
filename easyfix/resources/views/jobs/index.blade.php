<x-app-layout>
    <div class="py-5 sm:py-10">
        <div class="mx-auto max-w-3xl px-4 sm:px-6">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">My Requests</h1>
                <a href="{{ route('jobs.create') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-blue-600 px-4 text-sm font-semibold text-white hover:bg-blue-700">
                    <x-heroicon-o-plus class="h-5 w-5" />
                    New Request
                </a>
            </div>

            @if(session('success'))
                <div class="mb-4 rounded-2xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-800 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-200">{{ session('success') }}</div>
            @endif

            @php
                $open = $jobs->filter(fn ($job) => $job->status->isOpen());
                $closed = $jobs->reject(fn ($job) => $job->status->isOpen());
            @endphp

            @if($jobs->isEmpty())
                <div class="rounded-2xl border border-gray-200 bg-white p-10 text-center dark:border-slate-800 dark:bg-slate-900">
                    <p class="text-gray-600 dark:text-slate-300">You have not made any requests yet.</p>
                    <a href="{{ route('jobs.create') }}" class="mt-4 inline-flex min-h-12 items-center gap-2 rounded-xl bg-blue-600 px-5 font-semibold text-white hover:bg-blue-700">Request a Service</a>
                </div>
            @else
                @foreach(['In progress' => $open, 'Finished' => $closed] as $title => $group)
                    @if($group->isNotEmpty())
                        <h2 class="mb-2 mt-5 text-sm font-semibold uppercase tracking-wide text-gray-500 dark:text-slate-400">{{ $title }}</h2>
                        <div class="divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:divide-slate-800 dark:border-slate-800 dark:bg-slate-900">
                            @foreach($group as $job)
                                <x-request-row :job="$job" />
                            @endforeach
                        </div>
                    @endif
                @endforeach

                <div class="mt-5">{{ $jobs->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
