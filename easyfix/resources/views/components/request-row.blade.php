@props(['job'])

{{-- One request in a list: icon, what it is, where it stands. --}}
@php
    $stage = $job->status->customerStage();
    $tone = match (true) {
        $stage === 0 => 'bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-200',
        $stage === 4 => 'bg-green-100 text-green-700 dark:bg-green-500/20 dark:text-green-200',
        $job->status === \App\Enums\JobStatus::Quoted, $job->status === \App\Enums\JobStatus::VisitChargeRequired => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-200',
        default => 'bg-blue-100 text-blue-800 dark:bg-blue-500/20 dark:text-blue-200',
    };
@endphp

<a href="{{ route('jobs.show', $job) }}" class="flex items-center gap-3 p-4 hover:bg-gray-50 dark:hover:bg-slate-800/60 sm:px-6">
    <x-service-icon :name="$job->category?->illustrationName() ?? 'default'" class="h-11 w-11 flex-shrink-0" />
    <div class="min-w-0 flex-1">
        <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-sm font-semibold text-gray-900 dark:text-white">
            <span>{{ $job->category?->name ?? 'Service request' }}</span>
            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $tone }}">{{ $job->status->label() }}</span>
            @if($job->hasUnreadCustomerUpdate())
                <span class="rounded-full bg-red-500 px-2 py-0.5 text-xs font-semibold text-white">New update</span>
            @endif
        </p>
        <p class="mt-0.5 truncate text-sm text-gray-500 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($job->description, 70) }}</p>
        <p class="mt-0.5 text-xs text-gray-400 dark:text-slate-500">
            #{{ $job->id }} · {{ $job->created_at->diffForHumans() }}
            @if($job->latestQuote)
                · Quote MVR {{ number_format((float) ($job->latestQuote->total ?? $job->latestQuote->amount), 2) }}
            @endif
        </p>
    </div>
    <x-heroicon-o-chevron-right class="h-5 w-5 flex-shrink-0 text-gray-400" />
</a>
