@props(['status'])

{{-- Four simple stages every customer can follow: Received, Confirmed, Technician, Done. --}}
@php
    $stage = $status->customerStage();
    $stages = ['Received', 'Confirmed', 'Technician', 'Done'];
@endphp

@if($stage === 0)
    <p class="text-sm font-medium text-red-600 dark:text-red-400">Cancelled</p>
@else
    <ol class="grid grid-cols-4 gap-1.5" aria-label="Progress: {{ $stages[$stage - 1] }}">
        @foreach($stages as $index => $name)
            @php $reached = $index + 1 <= $stage; $current = $index + 1 === $stage; @endphp
            <li>
                <span class="block h-1.5 rounded-full {{ $reached ? ($stage === 4 ? 'bg-green-500' : 'bg-blue-600') : 'bg-gray-200 dark:bg-slate-700' }}"></span>
                <span class="mt-1.5 block text-[11px] font-medium {{ $current ? ($stage === 4 ? 'text-green-600 dark:text-green-400' : 'text-blue-600 dark:text-blue-400') : ($reached ? 'text-gray-600 dark:text-slate-300' : 'text-gray-400 dark:text-slate-500') }}">{{ $name }}</span>
            </li>
        @endforeach
    </ol>
@endif
