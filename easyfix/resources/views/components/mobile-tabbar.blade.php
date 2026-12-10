{{-- App-style bottom bar, phones only. --}}
@php
    $bookHref = auth()->check() ? route('jobs.create') : route('register');
    $tabClass = 'flex flex-1 flex-col items-center justify-center gap-0.5 py-2 text-[11px] font-medium';
    $idle = 'text-gray-500 dark:text-slate-400';
    $active = 'text-blue-600 dark:text-blue-400';
    $onHome = request()->is('/') || request()->routeIs('dashboard');
    $homeHref = auth()->check() ? route('dashboard') : url('/');
    $onServices = request()->routeIs('services.*');
    $onJobs = request()->routeIs('jobs.index', 'jobs.show');
    $onLogin = request()->routeIs('login', 'login.password', 'register', 'register.*');
@endphp
@if(empty($hideTabbar))
<div class="h-20 md:hidden" aria-hidden="true"></div>
<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white/95 backdrop-blur md:hidden dark:border-slate-800 dark:bg-slate-950/95"
     style="padding-bottom: env(safe-area-inset-bottom)" aria-label="App navigation">
    <div class="mx-auto flex max-w-md items-stretch px-1">
        <a href="{{ $homeHref }}" class="{{ $tabClass }} {{ $onHome ? $active : $idle }}" @if($onHome) aria-current="page" @endif>
            <x-dynamic-component :component="$onHome ? 'heroicon-s-home' : 'heroicon-o-home'" class="h-6 w-6" />
            Home
        </a>
        <a href="{{ route('services.index') }}" class="{{ $tabClass }} {{ $onServices ? $active : $idle }}" @if($onServices) aria-current="page" @endif>
            <x-dynamic-component :component="$onServices ? 'heroicon-s-squares-2x2' : 'heroicon-o-squares-2x2'" class="h-6 w-6" />
            Services
        </a>
        <a href="{{ $bookHref }}" class="flex flex-1 flex-col items-center justify-end gap-0.5 pb-2 text-[11px] font-semibold text-blue-600 dark:text-blue-400">
            <span class="-mt-5 flex h-14 w-14 items-center justify-center rounded-full bg-blue-600 text-white shadow-lg shadow-blue-600/30 ring-4 ring-white dark:ring-slate-950">
                <x-heroicon-o-wrench-screwdriver class="h-6 w-6" />
            </span>
            Book
        </a>
        @auth
            <a href="{{ route('jobs.index') }}" class="{{ $tabClass }} {{ $onJobs ? $active : $idle }}" @if($onJobs) aria-current="page" @endif>
                <x-dynamic-component :component="$onJobs ? 'heroicon-s-clipboard-document-list' : 'heroicon-o-clipboard-document-list'" class="h-6 w-6" />
                Requests
            </a>
        @else
            <a href="{{ route('login') }}" class="{{ $tabClass }} {{ $onLogin ? $active : $idle }}" @if($onLogin) aria-current="page" @endif>
                <x-dynamic-component :component="$onLogin ? 'heroicon-s-user-circle' : 'heroicon-o-user-circle'" class="h-6 w-6" />
                Login
            </a>
        @endauth
        <a href="tel:+9609996210" class="{{ $tabClass }} text-emerald-600 dark:text-emerald-400">
            <x-heroicon-o-phone class="h-6 w-6" />
            Call
        </a>
    </div>
</nav>
@endif
