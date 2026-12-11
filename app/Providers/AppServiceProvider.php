<?php

namespace App\Providers;

use App\Enums\AuditAction;
use App\Services\AuditLogger;
use App\Services\BackupManager;
use App\Services\PushNotifier;
use Throwable;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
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
        Paginator::defaultView('pagination.bootstrap');

        Blade::if('allows', function (string $module, string $action): bool {
            $user = auth()->user();

            return $user !== null && $user->allows($module, $action);
        });

        // Rate limits (per IP address) against abuse of the public API.
        // Mobile API limits (config/mobile.php). Many phones in Afghanistan
        // share one public IP address (carrier-grade NAT), so the limits are
        // per phone — the app's random X-Install-Id — with a high per-IP
        // ceiling that still stops floods. Without the header (old app,
        // browser, script) the IP address is used.
        RateLimiter::for('api', function (Request $request) {
            $device = self::installId($request);
            $rate = config('mobile.rate');

            return [
                Limit::perMinute((int) $rate['api_per_device_minute'])->by('api-dev:'.($device ?? $request->ip())),
                Limit::perMinute((int) $rate['api_per_ip_minute'])->by('api-ip:'.$request->ip()),
            ];
        });
        // Complaints, suggestions and participation from the mobile app.
        RateLimiter::for('submissions', function (Request $request) {
            $who = self::installId($request) ?? 'ip:'.$request->ip();
            $rate = config('mobile.rate');

            return [
                Limit::perMinute((int) $rate['submissions_per_device_minute'])->by('submit-min:'.$who),
                Limit::perDay((int) $rate['submissions_per_device_day'])->by('submit-day:'.$who),
                Limit::perHour((int) $rate['submissions_per_ip_hour'])->by('submit-ip:'.$request->ip()),
            ];
        });

        // Mobile app: push notification (with sound) when a record becomes
        // visible in the app — added as active, or switched from inactive to
        // active later — in any section the app shows (not during seeding /
        // artisan).
        if (! $this->app->runningInConsole()) {
            foreach (array_keys(PushNotifier::SECTIONS) as $model) {
                $model::created(fn ($record) => PushNotifier::recordCreated($record));
                $model::updated(fn ($record) => PushNotifier::recordUpdated($record));
            }
        }

        if (! app()->runningInConsole()) {
            app()->terminating(function () {
                try {
                    app(BackupManager::class)->createDaily();
                } catch (Throwable $exception) {
                    report($exception);
                }
            });
        }

        foreach (['created', 'updated', 'deleted', 'restored'] as $event) {
            Event::listen('eloquent.'.$event.': *', function (string $eventName, array $payload) use ($event) {
                AuditLogger::model($event, $payload[0] ?? null);
            });
        }

        Event::listen(function (Login $event) {
            AuditLogger::auth(AuditAction::Login, $event->user);
        });

        Event::listen(function (Logout $event) {
            AuditLogger::auth(AuditAction::Logout, $event->user);
        });

        Event::listen(function (Failed $event) {
            $login = $event->credentials['username']
                ?? $event->credentials['email']
                ?? $event->credentials['login']
                ?? null;

            AuditLogger::auth(AuditAction::LoginFailed, $event->user, [
                'login' => $login,
            ]);
        });
    }

    /** The app's random instance id (32 hex characters), or null. */
    private static function installId(Request $request): ?string
    {
        $id = strtolower((string) $request->header('X-Install-Id', ''));

        return preg_match('/^[0-9a-f]{32}$/', $id) === 1 ? $id : null;
    }
}
