<?php

namespace App\Services;

use App\Mail\LoginCode;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Sends 6-digit codes by email (through Brevo) and keeps the sending limits in one place.
 */
class EmailLoginCode
{
    private const PER_EMAIL_HOURLY = 5;
    private const PER_EMAIL_DAILY = 10;

    /**
     * Returns a message when no more codes may be sent to this address, otherwise null.
     */
    public function blockedMessage(string $email): ?string
    {
        if (RateLimiter::tooManyAttempts('otp-email-hour:' . $email, self::PER_EMAIL_HOURLY)
            || RateLimiter::tooManyAttempts('otp-email-day:' . $email, self::PER_EMAIL_DAILY)) {
            return 'Too many codes were requested for this email. Please try again later or call us on 999 6210.';
        }

        $dailyCap = (int) config('services.otp_email.daily_cap', 250);

        if ($dailyCap > 0 && RateLimiter::tooManyAttempts($this->globalKey(), $dailyCap)) {
            Log::critical('EasyFix email code daily cap reached. Further email codes are blocked until tomorrow.', [
                'cap' => $dailyCap,
            ]);

            return 'We cannot send verification emails right now. Please use your phone number, or call us on 999 6210.';
        }

        return null;
    }

    public function send(string $email, string $code): bool
    {
        RateLimiter::hit('otp-email-hour:' . $email, 3600);
        RateLimiter::hit('otp-email-day:' . $email, 86400);
        RateLimiter::hit($this->globalKey(), 86400);

        // 1. Brevo web API (BREVO_API_KEY). Preferred: it uses the normal HTTPS port, which hosts never block.
        if ($apiKey = config('services.brevo.api_key')) {
            return $this->sendThroughBrevoApi((string) $apiKey, $email, $code);
        }

        // 2. Brevo SMTP (BREVO_SMTP_KEY), or a mailer named in OTP_EMAIL_MAILER.
        $mailer = config('services.otp_email.mailer')
            ?: (config('mail.mailers.brevo.password') ? 'brevo' : null);

        if (! $mailer) {
            // On a developer machine the default mailer (usually the log) is fine. On the live site,
            // never pretend a code was sent when Brevo has not been connected.
            if (! app()->environment('local', 'testing')) {
                Log::error('EasyFix email code not sent: add BREVO_API_KEY to .env.');

                return false;
            }

            $mailer = config('mail.default');
        }

        try {
            Mail::mailer($mailer)->to($email)->send(new LoginCode($code));

            return true;
        } catch (\Throwable $exception) {
            Log::error('EasyFix email code failed to send: ' . $exception->getMessage(), ['mailer' => $mailer]);

            return false;
        }
    }

    private function sendThroughBrevoApi(string $apiKey, string $email, string $code): bool
    {
        try {
            $response = Http::timeout(15)
                ->withHeaders(['api-key' => $apiKey])
                ->acceptJson()
                ->asJson()
                ->post('https://api.brevo.com/v3/smtp/email', [
                    'sender' => [
                        'name' => (string) config('services.otp_email.from_name', 'EasyFix'),
                        'email' => (string) config('services.otp_email.from_address'),
                    ],
                    'to' => [['email' => $email]],
                    'subject' => 'Your EasyFix verification code',
                    'htmlContent' => (new LoginCode($code))->render(),
                    'tags' => ['login-code'],
                ]);
        } catch (\Throwable $exception) {
            Log::error('EasyFix email code failed to send (Brevo API unreachable): ' . $exception->getMessage());

            return false;
        }

        if ($response->successful()) {
            return true;
        }

        // Brevo explains the refusal in "message" (for example an unverified sender or an unrecognised server IP).
        Log::error('EasyFix email code refused by Brevo.', [
            'status' => $response->status(),
            'reason' => $response->json('message') ?? $response->json('code'),
        ]);

        return false;
    }

    private function globalKey(): string
    {
        return 'otp-email-global-day:' . now()->toDateString();
    }
}
