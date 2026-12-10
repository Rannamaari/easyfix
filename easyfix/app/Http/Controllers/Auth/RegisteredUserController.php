<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\LoginCode;
use App\Models\JobRequest;
use App\Models\SignupVerification;
use App\Models\User;
use App\Services\DhiraaguSmsClient;
use App\Services\EmailLoginCode;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Str;

class RegisteredUserController extends Controller
{
    /** Text stored in the SMS log in place of the real code. */
    private const OTP_LOG_TEXT = 'Your EasyFix verification code is ******. It expires in 10 minutes.';

    /** Codes one phone number may request, whatever IP address asks. */
    private const OTP_PER_PHONE_HOURLY = 5;
    private const OTP_PER_PHONE_DAILY = 10;

    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        // People sign up to book something, so take them straight to the request screen afterwards,
        // with the service they tapped (if any) already chosen.
        $service = preg_replace('/[^a-z0-9-]/', '', Str::lower((string) $request->query('service', '')));
        $request->session()->put('url.intended', route('jobs.create', array_filter(['category' => $service])));

        return view('auth.phone-entry', [
            'mode' => 'register',
        ]);
    }

    /**
     * Start a phone-first registration or login flow.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request, DhiraaguSmsClient $smsClient): RedirectResponse
    {
        $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'mode' => ['required', 'in:register,login'],
        ]);

        $localPhone = $this->normalizeLocalPhone($request->string('phone')->value(), $smsClient);
        $destination = $smsClient->normalizeDestination($request->string('phone')->value());

        if (! $localPhone || ! $destination) {
            return back()->withErrors([
                'phone' => 'Enter a valid Maldivian phone number.',
            ])->withInput();
        }

        $mode = $request->string('mode')->value();
        $rateLimitKey = 'auth-phone-start:' . $request->ip() . ':' . $localPhone;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()->withErrors([
                'phone' => "Please wait {$seconds} seconds before requesting another code.",
            ])->withInput();
        }

        if ($this->isAdminPhone($localPhone)) {
            return redirect()->route('login.password')->withErrors([
                'login' => 'This account logs in with a password. Please enter it below.',
            ]);
        }

        if ($message = $this->otpSendingBlockedMessage($localPhone)) {
            return back()->withErrors(['phone' => $message])->withInput();
        }

        RateLimiter::hit($rateLimitKey, 60);
        $this->recordOtpSend($localPhone);

        SignupVerification::query()
            ->where('phone', $localPhone)
            ->delete();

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

        $result = $smsClient->send([
            $destination,
        ], "Your EasyFix verification code is {$otp}. It expires in 10 minutes.", null, [
            'type' => 'auth_otp',
            'flow' => $mode,
            'phone' => $localPhone,
            'log_content' => self::OTP_LOG_TEXT,
        ]);

        if (! $result['ok']) {
            $verification->delete();

            return back()->withErrors([
                'phone' => 'We could not send the verification code just now. Please try again.',
            ])->withInput();
        }

        return redirect()->route('register.verify', [
            'signupVerification' => $verification,
            'mode' => $mode,
        ])->with('status', 'We sent a 6-digit code to your phone.');
    }

    /**
     * Start a sign-up or login with a code sent by email (through Brevo) in place of SMS.
     */
    public function startEmail(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);
        $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'mode' => ['required', 'in:register,login'],
        ]);

        $email = $request->string('email')->value();
        $mode = $request->string('mode')->value();
        $rateLimitKey = 'auth-email-start:' . $request->ip() . ':' . $email;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 3)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()->withErrors([
                'email' => "Please wait {$seconds} seconds before requesting another code.",
            ])->withInput();
        }

        if (User::query()->where('email', $email)->where('role', 'admin')->exists()) {
            return redirect()->route('login.password')->withErrors([
                'login' => 'This account logs in with a password. Please enter it below.',
            ]);
        }

        // An email already on an account can only be used to log in after its owner has verified it.
        $existing = User::query()->where('email', $email)->first();

        if ($existing && ! $existing->hasConfirmedEmail()) {
            return back()->withErrors([
                'email' => 'This email is not verified yet. Log in with your phone number, then verify your email under Profile to use it here.',
            ])->withInput();
        }

        if ($message = app(EmailLoginCode::class)->blockedMessage($email)) {
            return back()->withErrors(['email' => $message])->withInput();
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

            return back()->withErrors([
                'email' => 'We could not send the verification email just now. Please try again or use your phone number.',
            ])->withInput();
        }

        return redirect()->route('register.verify', [
            'signupVerification' => $verification,
            'mode' => $mode,
        ])->with('status', 'We sent a 6-digit code to your email.');
    }

    public function showVerification(SignupVerification $signupVerification, Request $request): View
    {
        return view('auth.verify-phone-otp', [
            'signupVerification' => $signupVerification,
            'mode' => $request->query('mode', 'register'),
        ]);
    }

    public function verifyOtp(SignupVerification $signupVerification, Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
            'mode' => ['required', 'in:register,login'],
        ]);

        if ($signupVerification->verified_at) {
            return $this->handleVerifiedPhone($signupVerification, $request);
        }

        if (! $signupVerification->otp_expires_at || now()->greaterThan($signupVerification->otp_expires_at)) {
            return back()->withErrors([
                'otp' => 'That code has expired. Please request a new one.',
            ]);
        }

        if ($signupVerification->attempts >= 5) {
            return back()->withErrors([
                'otp' => 'Too many incorrect attempts. Please request a new code.',
            ]);
        }

        if (! $signupVerification->otpMatches($request->string('otp')->value())) {
            $signupVerification->increment('attempts');

            return back()->withErrors([
                'otp' => 'That code does not look right. Please try again.',
            ]);
        }

        $signupVerification->forceFill([
            'verified_at' => now(),
        ])->save();

        return $this->handleVerifiedPhone($signupVerification, $request);
    }

    public function resendOtp(SignupVerification $signupVerification, Request $request, DhiraaguSmsClient $smsClient): RedirectResponse
    {
        if ($signupVerification->signup_method === 'email') {
            return $this->resendEmailOtp($signupVerification, $request);
        }

        $destination = $smsClient->normalizeDestination($signupVerification->phone);
        $rateLimitKey = 'auth-phone-resend:' . $request->ip() . ':' . $signupVerification->phone;

        if (! $destination) {
            return back()->withErrors([
                'otp' => 'This phone number is no longer valid for SMS delivery.',
            ]);
        }

        if (RateLimiter::tooManyAttempts($rateLimitKey, 2)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()->withErrors([
                'otp' => "Please wait {$seconds} seconds before asking for a new code.",
            ]);
        }

        if ($message = $this->otpSendingBlockedMessage($signupVerification->phone)) {
            return back()->withErrors(['otp' => $message]);
        }

        RateLimiter::hit($rateLimitKey, 60);
        $this->recordOtpSend($signupVerification->phone);

        $otp = (string) random_int(100000, 999999);
        $signupVerification->markOtp($otp);

        $result = $smsClient->send([
            $destination,
        ], "Your EasyFix verification code is {$otp}. It expires in 10 minutes.", null, [
            'type' => 'auth_otp_resend',
            'flow' => $request->query('mode', 'register'),
            'phone' => $signupVerification->phone,
            'log_content' => self::OTP_LOG_TEXT,
        ]);

        if (! $result['ok']) {
            return back()->withErrors([
                'otp' => 'We could not resend the verification code right now.',
            ]);
        }

        return back()->with('status', 'A fresh verification code is on its way.');
    }

    public function showComplete(SignupVerification $signupVerification, Request $request): RedirectResponse|View
    {
        if (! $signupVerification->verified_at) {
            return redirect()->route('register.verify', $signupVerification);
        }

        if ($this->accountFor($signupVerification)) {
            return $this->handleVerifiedPhone($signupVerification, $request);
        }

        return view('auth.register', [
            'signupVerification' => $signupVerification,
        ]);
    }

    public function complete(SignupVerification $signupVerification, Request $request): RedirectResponse
    {
        if (! $signupVerification->verified_at) {
            return redirect()->route('register.verify', $signupVerification);
        }

        if ($this->accountFor($signupVerification)) {
            return $this->handleVerifiedPhone($signupVerification, $request);
        }

        if ($signupVerification->signup_method === 'email') {
            return $this->completeEmailSignup($signupVerification, $request);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_]+$/', 'unique:' . User::class . ',username'],
            'email' => ['nullable', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class . ',email'],
            'address_type' => ['required', 'string', 'in:home,work,other'],
            'address_line1' => ['required', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ]);

        $signupVerification->forceFill([
            'name' => $request->string('name')->value(),
            'username' => $request->string('username')->lower()->value(),
            'email' => $request->filled('email') ? $request->string('email')->lower()->value() : null,
            'address_type' => $request->string('address_type')->value(),
            'address_line1' => $request->string('address_line1')->value(),
            'address_line2' => $request->string('address_line2')->value() ?: null,
            'password' => Hash::make($request->string('password')->value()),
        ])->save();

        $user = User::create([
            'name' => $signupVerification->name,
            'username' => $signupVerification->username,
            'email' => $signupVerification->email,
            'phone' => $signupVerification->phone,
            'phone_verified_at' => now(),
            'signup_method' => 'phone',
            'address_type' => $signupVerification->address_type,
            'address_line1' => $signupVerification->address_line1,
            'address_line2' => $signupVerification->address_line2,
            'password' => $signupVerification->password,
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);

        $address = $signupVerification->address_line1;
        if ($signupVerification->address_line2) {
            $address .= ', ' . $signupVerification->address_line2;
        }

        $user->addresses()->create([
            'label' => $signupVerification->address_type,
            'address' => $address,
            'is_default' => true,
        ]);

        $this->linkGuestJobsToUser($user);

        event(new Registered($user));

        Auth::login($user, remember: true);
        $request->session()->regenerate();
        $signupVerification->delete();

        return redirect()->intended(route('dashboard', absolute: false))->with('track_event', 'sign_up');
    }

    protected function handleVerifiedPhone(SignupVerification $signupVerification, Request $request): RedirectResponse
    {
        $viaEmail = $signupVerification->signup_method === 'email';
        $user = $this->accountFor($signupVerification);

        if ($user && $viaEmail && ! $user->hasConfirmedEmail()) {
            $signupVerification->delete();

            return redirect()->route('login')->withErrors([
                'email' => 'This email is not verified yet. Log in with your phone number, then verify your email under Profile.',
            ]);
        }

        if ($user && $user->isAdmin()) {
            // Admin accounts never sign in with an SMS code alone.
            $signupVerification->delete();

            return redirect()->route('login.password')->withErrors([
                'login' => 'This account logs in with a password. Please enter it below.',
            ]);
        }

        if ($user) {
            $user->forceFill($viaEmail ? [
                'email_verified_at' => $user->email_verified_at ?: now(),
            ] : [
                'phone_verified_at' => $user->phone_verified_at ?: now(),
                'email_verified_at' => $user->email_verified_at ?: now(),
            ])->save();

            Auth::login($user, remember: true);
            $request->session()->regenerate();
            $signupVerification->delete();

            return redirect()->intended(route('dashboard', absolute: false));
        }

        return redirect()->route('register.complete', $signupVerification);
    }

    protected function isAdminPhone(string $localPhone): bool
    {
        return User::query()
            ->where('phone', $localPhone)
            ->where('role', 'admin')
            ->exists();
    }

    /**
     * Returns a message when no more codes may be sent, otherwise null.
     * Caps are per phone number and site-wide, so changing IP address does not help.
     */
    protected function otpSendingBlockedMessage(string $identifier, string $channel = 'phone'): ?string
    {
        if (RateLimiter::tooManyAttempts("otp-{$channel}-hour:" . $identifier, self::OTP_PER_PHONE_HOURLY)
            || RateLimiter::tooManyAttempts("otp-{$channel}-day:" . $identifier, self::OTP_PER_PHONE_DAILY)) {
            return $channel === 'email'
                ? 'Too many codes were requested for this email. Please try again later or call us on 999 6210.'
                : 'Too many codes were requested for this number. Please try again later or call us on 999 6210.';
        }

        $dailyCap = $channel === 'email'
            ? (int) config('services.otp_email.daily_cap', 250)
            : (int) config('services.dhiraagu_sms.otp_daily_cap', 500);

        if ($dailyCap > 0 && RateLimiter::tooManyAttempts($this->globalOtpKey($channel), $dailyCap)) {
            Log::critical("EasyFix {$channel} OTP daily cap reached. Further login codes are blocked until tomorrow.", [
                'cap' => $dailyCap,
            ]);

            return $channel === 'email'
                ? 'We cannot send verification emails right now. Please use your phone number, or call us on 999 6210.'
                : 'We cannot send verification codes right now. Please call or WhatsApp us on 999 6210.';
        }

        return null;
    }

    protected function recordOtpSend(string $identifier, string $channel = 'phone'): void
    {
        RateLimiter::hit("otp-{$channel}-hour:" . $identifier, 3600);
        RateLimiter::hit("otp-{$channel}-day:" . $identifier, 86400);
        RateLimiter::hit($this->globalOtpKey($channel), 86400);
    }

    protected function globalOtpKey(string $channel): string
    {
        return ($channel === 'email' ? 'otp-email-global-day:' : 'otp-global-day:') . now()->toDateString();
    }

    /**
     * The account this verified phone number or email address belongs to, if any.
     */
    protected function accountFor(SignupVerification $signupVerification): ?User
    {
        if ($signupVerification->signup_method === 'email') {
            return User::query()->where('email', $signupVerification->email)->first();
        }

        return User::query()->phoneIdentity($signupVerification->phone)->first();
    }

    protected function sendEmailCode(string $email, string $otp): bool
    {
        return app(EmailLoginCode::class)->send($email, $otp);
    }

    protected function resendEmailOtp(SignupVerification $signupVerification, Request $request): RedirectResponse
    {
        $email = (string) $signupVerification->email;
        $rateLimitKey = 'auth-email-resend:' . $request->ip() . ':' . $email;

        if (RateLimiter::tooManyAttempts($rateLimitKey, 2)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            return back()->withErrors([
                'otp' => "Please wait {$seconds} seconds before asking for a new code.",
            ]);
        }

        if ($message = app(EmailLoginCode::class)->blockedMessage($email)) {
            return back()->withErrors(['otp' => $message]);
        }

        RateLimiter::hit($rateLimitKey, 60);

        $otp = (string) random_int(100000, 999999);
        $signupVerification->markOtp($otp);

        if (! $this->sendEmailCode($email, $otp)) {
            return back()->withErrors([
                'otp' => 'We could not resend the verification email right now.',
            ]);
        }

        return back()->with('status', 'A fresh verification code is on its way.');
    }

    /**
     * Finish a sign-up that was verified by email. The phone number is kept as a contact number only.
     */
    protected function completeEmailSignup(SignupVerification $signupVerification, Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9_]+$/', 'unique:' . User::class . ',username'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s-]{6,18}$/'],
            'address_type' => ['required', 'string', 'in:home,work,other'],
            'address_line1' => ['required', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ], [
            'phone.required' => 'Please add a phone number so our team can call you about your request.',
            'phone.regex' => 'Enter a valid phone number, for example 777 1234.',
        ]);

        $phone = $this->normalizeContactPhone($request->string('phone')->value());

        if (User::query()->where('phone', $phone)->exists()) {
            return back()->withErrors([
                'phone' => 'This number already has an EasyFix account. Log in with that phone number instead.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        $user = User::create([
            'name' => $request->string('name')->value(),
            'username' => $request->string('username')->lower()->value(),
            'email' => $signupVerification->email,
            'phone' => $phone,
            'signup_method' => 'email',
            'address_type' => $request->string('address_type')->value(),
            'address_line1' => $request->string('address_line1')->value(),
            'address_line2' => $request->string('address_line2')->value() ?: null,
            'password' => Hash::make($request->string('password')->value()),
            'role' => 'customer',
            'email_verified_at' => now(),
        ]);
        // These two are not mass-assignable, so they are set explicitly: the email was just proved by code.
        $user->forceFill(['email_verified_at' => now(), 'email_confirmed_at' => now()])->save();

        $address = $user->address_line1 . ($user->address_line2 ? ', ' . $user->address_line2 : '');

        $user->addresses()->create([
            'label' => $user->address_type,
            'address' => $address,
            'is_default' => true,
        ]);

        // Only the email is proven here, so earlier guest requests are matched by email alone.
        JobRequest::whereNull('customer_id')->where('guest_email', $user->email)->update(['customer_id' => $user->id]);

        event(new Registered($user));

        Auth::login($user, remember: true);
        $request->session()->regenerate();
        $signupVerification->delete();

        return redirect()->intended(route('dashboard', absolute: false))->with('track_event', 'sign_up');
    }

    protected function normalizeContactPhone(string $phone): string
    {
        $destination = app(DhiraaguSmsClient::class)->normalizeDestination($phone);

        if ($destination) {
            return substr($destination, -7);
        }

        return (str_starts_with(trim($phone), '+') ? '+' : '') . preg_replace('/\D+/', '', $phone);
    }

    protected function normalizeLocalPhone(string $phone, DhiraaguSmsClient $smsClient): ?string
    {
        $destination = $smsClient->normalizeDestination($phone);

        if (! $destination) {
            return null;
        }

        return substr($destination, -7);
    }

    /**
     * Link guest job requests to the newly registered user.
     */
    protected function linkGuestJobsToUser(User $user): void
    {
        // Find guest jobs by email or phone that don't have a customer_id yet
        JobRequest::whereNull('customer_id')
            ->where(function ($query) use ($user) {
                if ($user->email) {
                    $query->where('guest_email', $user->email)
                        ->orWhere('guest_phone', $user->phone);
                } else {
                    $query->where('guest_phone', $user->phone);
                }
            })
            ->update(['customer_id' => $user->id]);
    }
}
