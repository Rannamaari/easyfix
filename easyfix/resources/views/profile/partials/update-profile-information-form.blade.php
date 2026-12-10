<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-white">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-slate-300">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" autocomplete="email" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user->hasConfirmedEmail())
                <p class="mt-2 flex items-center gap-1.5 text-sm text-green-600 dark:text-green-400">
                    <x-heroicon-s-check-badge class="h-4 w-4 flex-shrink-0" />
                    Verified. You can log in with this email.
                </p>
            @elseif ($user->email)
                <p class="mt-2 text-sm text-amber-700 dark:text-amber-300">Not verified yet. Verify it below to log in with this email.</p>
            @else
                <p class="mt-2 text-xs text-gray-500 dark:text-slate-400">Optional. Add an email, save, then verify it to log in with email as well as your phone.</p>
            @endif
        </div>

        <div>
            <x-input-label for="phone_display" :value="__('Phone Number')" />
            <div class="mt-1 rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                <div class="flex items-center justify-between gap-3">
                    <span class="font-medium">
                        {{ $user->phone ? (str_starts_with($user->phone, '+') ? $user->phone : '+960 ' . $user->phone) : 'No phone number added' }}
                    </span>

                    @if ($user->hasVerifiedPhone())
                        <span class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-1 text-xs font-semibold text-green-700 dark:bg-green-900/40 dark:text-green-300">
                            Verified
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">
                            Not verified
                        </span>
                    @endif
                </div>
            </div>
            <p class="mt-2 text-xs text-gray-500 dark:text-slate-400">
                This is the phone number currently linked to your EasyFix account.
            </p>
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600 dark:text-slate-300"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>

    @if ($user->email && ! $user->hasConfirmedEmail())
        <div id="verify-email" class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 dark:border-amber-500/30 dark:bg-amber-500/10">
            <h3 class="font-semibold text-gray-900 dark:text-white">Verify your email</h3>
            <p class="mt-1 text-sm text-gray-700 dark:text-slate-300">
                We will send a 6-digit code to <span class="break-all font-semibold">{{ $user->email }}</span>. After that you can log in with your email too.
            </p>

            @if (session('status') === 'email-code-sent')
                <p class="mt-3 text-sm font-medium text-green-700 dark:text-green-300">Code sent. Check your inbox (and spam folder).</p>
                <form method="post" action="{{ route('profile.email.confirm') }}" class="mt-3 flex flex-wrap items-start gap-3">
                    @csrf
                    <div>
                        <label for="email_code" class="sr-only">Verification code</label>
                        <input id="email_code" name="email_code" type="text" inputmode="numeric" maxlength="6" autocomplete="one-time-code" placeholder="123456" required autofocus
                            class="block h-11 w-40 rounded-lg border-gray-300 text-center text-lg tracking-[0.3em] shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-slate-700 dark:bg-slate-950 dark:text-white">
                    </div>
                    <x-primary-button class="h-11">Verify</x-primary-button>
                </form>
            @endif

            <x-input-error class="mt-2" :messages="$errors->get('email_code')" />

            <form method="post" action="{{ route('profile.email.code') }}" class="mt-3">
                @csrf
                <button type="submit" class="text-sm font-semibold text-blue-600 hover:underline dark:text-blue-400">
                    {{ session('status') === 'email-code-sent' ? 'Send a new code' : 'Send verification code' }}
                </button>
            </form>
        </div>
    @elseif (session('status') === 'email-confirmed')
        <p class="mt-4 text-sm font-medium text-green-700 dark:text-green-300">Email verified. You can now log in with it.</p>
    @endif
</section>
