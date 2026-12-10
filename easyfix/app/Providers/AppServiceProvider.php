<?php

namespace App\Providers;

use App\Listeners\SendTelegramNewUserNotification;
use App\Mail\BrevoApiTransport;
use Illuminate\Auth\Events\Registered;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('request-store', function (Request $request) {
            return Limit::perHour(10)->by($request->ip());
        });

        RateLimiter::for('auth-phone-start', function (Request $request) {
            return Limit::perMinute(3)->by($request->ip());
        });

        RateLimiter::for('auth-phone-verify', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        Event::listen(Registered::class, SendTelegramNewUserNotification::class);

        // Email through Brevo's web API whenever a Brevo API key is configured.
        Mail::extend('brevo-api', fn () => new BrevoApiTransport(
            (string) config('services.brevo.api_key'),
            (string) config('services.otp_email.from_address'),
            (string) config('services.otp_email.from_name', 'EasyFix'),
        ));

        if (config('services.brevo.api_key') && config('services.brevo.use_for_all_mail')) {
            config(['mail.default' => 'brevo-api']);
        }
    }
}
