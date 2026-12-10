<x-public-layout :wide="true">
    <x-slot name="title">
        {{ $mode === 'login' ? 'Log In' : 'Create Account' }} - EasyFix
    </x-slot>

    @php
        $isLogin = $mode === 'login';
    @endphp

    <section class="py-4 sm:py-10" data-track-view="{{ $mode === 'login' ? 'login_start' : 'signup_start' }}">
        <div class="grid items-center gap-10 md:grid-cols-[1.05fr_0.95fr] md:gap-12 lg:gap-16">
            <div class="hidden max-w-2xl md:block">
                <p class="text-sm font-semibold uppercase tracking-[0.28em] text-blue-600 dark:text-blue-300">
                    {{ $isLogin ? 'Welcome back' : 'EasyFix Maldives' }}
                </p>

                <h1 class="mt-4 text-4xl font-bold leading-tight text-gray-900 dark:text-white sm:text-5xl lg:text-6xl">
                    {{ $isLogin ? 'Good to see you again.' : 'Get home repairs done faster.' }}
                </h1>

                <p class="mt-5 max-w-xl text-base leading-8 text-gray-600 dark:text-slate-300 sm:text-lg">
                    {{ $isLogin
                        ? 'Log in with your phone number or email to follow your requests, review quotes and book again.'
                        : 'Book AC repair, electrical, plumbing, appliance repair and more across Greater Malé.' }}
                </p>

                <div class="mt-8 space-y-4">
                    <div class="flex items-center gap-3 text-sm font-medium text-gray-700 dark:text-slate-200 sm:text-base">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">✓</span>
                        <span>Quick booking</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm font-medium text-gray-700 dark:text-slate-200 sm:text-base">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">✓</span>
                        <span>Live request updates</span>
                    </div>
                    <div class="flex items-center gap-3 text-sm font-medium text-gray-700 dark:text-slate-200 sm:text-base">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">✓</span>
                        <span>Trusted technicians</span>
                    </div>
                </div>
            </div>

            <div class="w-full max-w-xl md:justify-self-end">
                <div x-data="{ method: '{{ (old('email') || $errors->has('email')) ? 'email' : 'phone' }}' }" class="rounded-[2rem] border border-gray-200 bg-white p-6 shadow-xl shadow-slate-200/60 dark:border-slate-800 dark:bg-slate-900 dark:shadow-black/20 sm:p-8">
                    <h2 class="text-2xl font-semibold text-gray-900 dark:text-white sm:text-3xl">
                        {{ $isLogin ? 'Log in to EasyFix' : 'Create your EasyFix account' }}
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-gray-600 dark:text-slate-300 sm:text-base">
                        <span x-show="method === 'phone'">Enter your phone number and we will text you a 6-digit code.{{ $isLogin ? '' : ' No password needed to start.' }}</span>
                        <span x-show="method === 'email'" x-cloak>Enter your email address and we will send you a 6-digit code.</span>
                    </p>

                    <x-auth-session-status class="mt-4" :status="session('status')" />

                    <form x-show="method === 'phone'" method="POST" action="{{ route('auth.phone.start') }}" class="mt-6 space-y-5">
                        @csrf
                        <input type="hidden" name="mode" value="{{ $mode }}">

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-slate-200">
                                Phone number
                            </label>

                            <div class="mt-2 flex h-14 overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-500/10 dark:border-slate-700 dark:bg-slate-950">
                                <div class="flex items-center border-r border-gray-200 px-4 text-base font-semibold text-gray-500 dark:border-slate-700 dark:text-slate-300">
                                    +960
                                </div>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    inputmode="numeric"
                                    autocomplete="tel"
                                    value="{{ old('phone') }}"
                                    required
                                    autofocus
                                    placeholder="7 digits, e.g. 7771234"
                                    class="w-full border-0 bg-transparent px-4 text-base text-gray-900 placeholder:text-gray-400 focus:outline-none focus:ring-0 dark:text-white dark:placeholder:text-slate-500"
                                >
                            </div>

                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-6 py-4 text-sm font-semibold uppercase tracking-[0.22em] text-white transition hover:bg-slate-800 dark:bg-blue-600 dark:hover:bg-blue-500"
                        >
                            Send code
                        </button>
                    </form>

                    <form x-show="method === 'email'" x-cloak method="POST" action="{{ route('auth.email.start') }}" class="mt-6 space-y-5">
                        @csrf
                        <input type="hidden" name="mode" value="{{ $mode }}">

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-slate-200">Email address</label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                inputmode="email"
                                autocomplete="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="you@example.com"
                                class="mt-2 block h-14 w-full rounded-2xl border border-gray-200 bg-white px-4 text-base text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:placeholder:text-slate-500 dark:focus:ring-blue-500/20"
                            >
                            <p class="mt-2 text-xs text-gray-500 dark:text-slate-400">The code arrives within a minute. Check your spam folder if you do not see it.</p>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-6 py-4 text-sm font-semibold uppercase tracking-[0.22em] text-white transition hover:bg-slate-800 dark:bg-blue-600 dark:hover:bg-blue-500">
                            Send code
                        </button>
                    </form>

                    <div class="mt-5 flex items-center gap-3 text-xs uppercase tracking-widest text-gray-400">
                        <span class="h-px flex-1 bg-gray-200 dark:bg-slate-700"></span>or<span class="h-px flex-1 bg-gray-200 dark:bg-slate-700"></span>
                    </div>
                    <button type="button" x-show="method === 'phone'" @click="method = 'email'; $nextTick(() => document.getElementById('email').focus())"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-gray-300 px-6 py-3.5 text-sm font-semibold text-gray-800 transition hover:bg-gray-50 dark:border-slate-600 dark:text-slate-100 dark:hover:bg-slate-800">
                        <x-heroicon-o-envelope class="h-5 w-5" />
                        Use email instead
                    </button>
                    <button type="button" x-show="method === 'email'" x-cloak @click="method = 'phone'; $nextTick(() => document.getElementById('phone').focus())"
                        class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-2xl border border-gray-300 px-6 py-3.5 text-sm font-semibold text-gray-800 transition hover:bg-gray-50 dark:border-slate-600 dark:text-slate-100 dark:hover:bg-slate-800">
                        <x-heroicon-o-device-phone-mobile class="h-5 w-5" />
                        Use phone number instead
                    </button>

                    <div class="mt-6 space-y-2 text-center text-sm text-gray-600 dark:text-slate-300">
                        @if($isLogin)
                            <p>New to EasyFix? <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline dark:text-blue-400">Create an account</a></p>
                            <p>Have a password? <a href="{{ route('login.password') }}" class="font-semibold text-blue-600 hover:underline dark:text-blue-400">Log in with your password</a></p>
                        @else
                            <p>Already have an account? <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline dark:text-blue-400">Log in</a></p>
                        @endif
                    </div>

                    <p class="mt-4 text-center text-xs leading-5 text-gray-500 dark:text-slate-400">
                        By continuing you agree to our
                        <a href="{{ route('terms') }}" class="font-medium text-blue-600 hover:underline dark:text-blue-400">Terms &amp; Conditions</a>
                        and
                        <a href="{{ route('privacy') }}" class="font-medium text-blue-600 hover:underline dark:text-blue-400">Privacy Policy</a>.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
