<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Models\JobRequest;
use App\Models\SignupVerification;
use App\Models\User;
use App\Services\DhiraaguSmsClient;
use App\Services\EmailLoginCode;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Login and sign-up for the mobile app.
 *
 * It follows the website's rules exactly (same codes, same limits, admins never log in by code)
 * by reusing the website controller's helpers. The difference is the answer: the app gets JSON
 * and an access token, where the website gets a redirect and a session.
 */
class AuthController extends RegisteredUserController
{
    /**
     * Step 1: send a 6-digit code to a phone number (SMS) or an email address.
     */
    public function sendCode(Request $request, DhiraaguSmsClient $smsClient): JsonResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email'))) ?: null]);
        $request->validate([
            'phone' => ['required_without:email', 'nullable', 'string', 'max:30'],
            'email' => ['required_without:phone', 'nullable', 'string', 'email:rfc', 'max:255'],
        ], [
            'phone.required_without' => 'Enter your phone number or your email address.',
            'email.required_without' => 'Enter your phone number or your email address.',
        ]);

        return $request->filled('email')
            ? $this->sendEmailCodeForApp($request)
            : $this->sendPhoneCodeForApp($request, $smsClient);
    }

    /**
     * Step 2: check the code. Existing customers get their access token straight away.
     * New people are told to finish with their name (step 3).
     */
    public function verifyCode(Request $request): JsonResponse
    {
        $data = $request->validate([
            'verification_token' => ['required', 'string', 'max:64'],
            'code' => ['required', 'digits:6'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $verification = SignupVerification::query()->where('token', $data['verification_token'])->first();

        if (! $verification) {
            return $this->fail('That code has expired. Please request a new one.', 422, 'code');
        }

        if (! $verification->verified_at) {
            if (! $verification->otp_expires_at || now()->greaterThan($verification->otp_expires_at)) {
                return $this->fail('That code has expired. Please request a new one.', 422, 'code');
            }

            if ($verification->attempts >= 5) {
                return $this->fail('Too many incorrect attempts. Please request a new code.', 429, 'code');
            }

            if (! $verification->otpMatches($data['code'])) {
                $verification->increment('attempts');

                return $this->fail('That code does not look right. Please try again.', 422, 'code');
            }

            $verification->forceFill(['verified_at' => now()])->save();
        }

        $user = $this->accountFor($verification);

        if ($user && $user->isAdmin()) {
            // Admin accounts never sign in with a code alone, in the app or on the website.
            $verification->delete();

            return $this->fail('This account cannot be used in the app. Please log in on the website.', 403);
        }

        if (! $user) {
            return response()->json([
                'needs_profile' => true,
                'verification_token' => $verification->token,
                'channel' => $verification->signup_method,
            ]);
        }

        $viaEmail = $verification->signup_method === 'email';
        $user->forceFill($viaEmail ? [
            'email_verified_at' => $user->email_verified_at ?: now(),
            'email_confirmed_at' => $user->email_confirmed_at ?: now(),
        ] : [
            'phone_verified_at' => $user->phone_verified_at ?: now(),
            'email_verified_at' => $user->email_verified_at ?: now(),
        ])->save();

        $verification->delete();

        return $this->signedIn($user, $data['device_name'] ?? null);
    }

    /**
     * Step 3 (new people only): create the account. The app asks for a name and nothing else;
     * the address is asked when the first request is sent.
     */
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'verification_token' => ['required', 'string', 'max:64'],
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s-]{6,18}$/'],
            'terms' => ['accepted'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ], [
            'phone.regex' => 'Enter a valid phone number, for example 777 1234.',
            'terms.accepted' => 'Please accept the terms to create your account.',
        ]);

        $verification = SignupVerification::query()->where('token', $data['verification_token'])->first();

        if (! $verification || ! $verification->verified_at) {
            return $this->fail('Please verify your phone number or email first.', 422, 'verification_token');
        }

        if ($existing = $this->accountFor($verification)) {
            if ($existing->isAdmin()) {
                $verification->delete();

                return $this->fail('This account cannot be used in the app. Please log in on the website.', 403);
            }

            $verification->delete();

            return $this->signedIn($existing, $data['device_name'] ?? null);
        }

        $viaEmail = $verification->signup_method === 'email';
        $phone = $verification->phone;

        if ($viaEmail) {
            // Optional contact number for people who signed up by email. It is stored unverified.
            $phone = filled($data['phone'] ?? null) ? $this->normalizeContactPhone($data['phone']) : null;

            if ($phone && User::query()->where('phone', $phone)->exists()) {
                return $this->fail('This number already has an EasyFix account. Log in with that phone number instead.', 422, 'phone');
            }
        }

        $user = User::create([
            'name' => $data['name'],
            'username' => User::generateUniqueUsername($data['name']),
            'email' => $viaEmail ? $verification->email : null,
            'phone' => $phone,
            'signup_method' => $viaEmail ? 'email' : 'phone',
            // The app logs in by code, so nobody ever types this password.
            'password' => Hash::make(Str::random(40)),
            'role' => 'customer',
        ]);

        // Set explicitly: these are not mass-assignable. Only what the code proved is marked verified.
        $user->forceFill($viaEmail ? [
            'email_verified_at' => now(),
            'email_confirmed_at' => now(),
        ] : [
            'phone_verified_at' => now(),
            'email_verified_at' => now(),
        ])->save();

        if ($viaEmail) {
            JobRequest::whereNull('customer_id')->where('guest_email', $user->email)->update(['customer_id' => $user->id]);
        } else {
            $this->linkGuestJobsToUser($user);
        }

        event(new Registered($user));
        $verification->delete();

        return $this->signedIn($user, $data['device_name'] ?? null, 201);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['user' => $this->userData($request->user())]);
    }

    /**
     * Sign out of this device only.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Signed out.']);
    }

    protected function sendPhoneCodeForApp(Request $request, DhiraaguSmsClient $smsClient): JsonResponse
    {
        $rawPhone = $request->string('phone')->value();
        $localPhone = $this->normalizeLocalPhone($rawPhone, $smsClient);
        $destination = $smsClient->normalizeDestination($rawPhone);

        if (! $localPhone || ! $destination) {
            return $this->fail('Enter a valid Maldivian phone number.', 422, 'phone');
        }

        $rateLimitKey = 'auth-phone-start:' . $request->ip() . ':' . $localPhone;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return $this->fail("Please wait {$seconds} seconds before requesting another code.", 429, 'phone');
        }

        if ($this->isAdminPhone($localPhone)) {
            return $this->fail('This account cannot be used in the app. Please log in on the website.', 403);
        }

        if ($message = $this->otpSendingBlockedMessage($localPhone)) {
            return $this->fail($message, 429, 'phone');
        }

        RateLimiter::hit($rateLimitKey, 60);
        $this->recordOtpSend($localPhone);

        SignupVerification::query()->where('phone', $localPhone)->delete();

        $otp = (string) random_int(100000, 999999);
        $verification = SignupVerification::create([
            'token' => (string) Str::uuid(),
            'signup_method' => 'phone',
            'phone' => $localPhone,
            'otp_hash' => Hash::make($otp),
            'otp_sent_at' => now(),
            'otp_expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        $result = $smsClient->send([$destination], "Your EasyFix verification code is {$otp}. It expires in 10 minutes.", null, [
            'type' => 'auth_otp',
            'flow' => 'app',
            'phone' => $localPhone,
            'log_content' => 'Your EasyFix verification code is ******. It expires in 10 minutes.',
        ]);

        if (! $result['ok']) {
            $verification->delete();

            return $this->fail('We could not send the verification code just now. Please try again.', 503, 'phone');
        }

        return response()->json([
            'verification_token' => $verification->token,
            'channel' => 'phone',
            'expires_in' => 600,
            'message' => 'We sent a 6-digit code to your phone.',
        ]);
    }

    protected function sendEmailCodeForApp(Request $request): JsonResponse
    {
        $email = $request->string('email')->value();
        $rateLimitKey = 'auth-email-start:' . $request->ip() . ':' . $email;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return $this->fail("Please wait {$seconds} seconds before requesting another code.", 429, 'email');
        }

        if (User::query()->where('email', $email)->where('role', 'admin')->exists()) {
            return $this->fail('This account cannot be used in the app. Please log in on the website.', 403);
        }

        if ($message = app(EmailLoginCode::class)->blockedMessage($email)) {
            return $this->fail($message, 429, 'email');
        }

        RateLimiter::hit($rateLimitKey, 60);

        SignupVerification::query()->where('signup_method', 'email')->where('email', $email)->delete();

        $otp = (string) random_int(100000, 999999);
        $verification = SignupVerification::create([
            'token' => (string) Str::uuid(),
            'signup_method' => 'email',
            'email' => $email,
            'otp_hash' => Hash::make($otp),
            'otp_sent_at' => now(),
            'otp_expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        if (! $this->sendEmailCode($email, $otp)) {
            $verification->delete();

            return $this->fail('We could not send the verification email just now. Please try again or use your phone number.', 503, 'email');
        }

        return response()->json([
            'verification_token' => $verification->token,
            'channel' => 'email',
            'expires_in' => 600,
            'message' => 'We sent a 6-digit code to your email.',
        ]);
    }

    protected function signedIn(User $user, ?string $deviceName, int $status = 200): JsonResponse
    {
        $token = $user->createToken($deviceName ?: 'EasyFix app')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $this->userData($user),
        ], $status);
    }

    protected function userData(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'phone_verified' => $user->hasVerifiedPhone(),
            'email_verified' => $user->hasConfirmedEmail(),
            'has_address' => $user->addresses()->exists(),
        ];
    }

    /**
     * An error in the same shape Laravel uses for validation errors, so the app reads one format.
     */
    protected function fail(string $message, int $status, ?string $field = null): JsonResponse
    {
        return response()->json(array_filter([
            'message' => $message,
            'errors' => $field ? [$field => [$message]] : null,
        ]), $status);
    }
}
