<?php

namespace App\Http\Controllers;

use App\Services\EmailLoginCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

/**
 * Lets a logged-in user prove their email address with a 6-digit code.
 * Once verified, the email can be used to log in.
 */
class ProfileEmailController extends Controller
{
    public function sendCode(Request $request, EmailLoginCode $emailCodes): RedirectResponse
    {
        $user = $request->user();

        if (! $user->email) {
            return back()->withErrors(['email_code' => 'Add an email address and save your profile first.']);
        }

        if ($user->hasConfirmedEmail()) {
            return back()->with('status', 'email-confirmed');
        }

        if ($message = $emailCodes->blockedMessage($user->email)) {
            return back()->withErrors(['email_code' => $message]);
        }

        $code = (string) random_int(100000, 999999);

        Cache::put($this->cacheKey($user->id), [
            'email' => $user->email,
            'hash' => Hash::make($code),
            'attempts' => 0,
        ], now()->addMinutes(10));

        if (! $emailCodes->send($user->email, $code)) {
            Cache::forget($this->cacheKey($user->id));

            return back()->withErrors(['email_code' => 'We could not send the verification email just now. Please try again.']);
        }

        return back()->with('status', 'email-code-sent');
    }

    public function confirm(Request $request): RedirectResponse
    {
        $request->validate([
            'email_code' => ['required', 'digits:6'],
        ], [
            'email_code.required' => 'Enter the 6-digit code from the email.',
            'email_code.digits' => 'The code has 6 digits.',
        ]);

        $user = $request->user();
        $pending = Cache::get($this->cacheKey($user->id));

        if (! $pending || $pending['email'] !== $user->email) {
            return back()->withErrors(['email_code' => 'That code has expired. Please send a new one.']);
        }

        if ($pending['attempts'] >= 5) {
            Cache::forget($this->cacheKey($user->id));

            return back()->withErrors(['email_code' => 'Too many incorrect attempts. Please send a new code.']);
        }

        if (! Hash::check($request->string('email_code')->value(), $pending['hash'])) {
            $pending['attempts']++;
            Cache::put($this->cacheKey($user->id), $pending, now()->addMinutes(10));

            return back()->withErrors(['email_code' => 'That code does not look right. Please try again.'])
                ->with('status', 'email-code-sent');
        }

        Cache::forget($this->cacheKey($user->id));

        $user->forceFill([
            'email_confirmed_at' => now(),
            'email_verified_at' => $user->email_verified_at ?: now(),
        ])->save();

        return back()->with('status', 'email-confirmed');
    }

    private function cacheKey(int $userId): string
    {
        return 'email-confirm:' . $userId;
    }
}
