<?php

namespace App\Services;

use App\Enums\Language;
use App\Enums\RecordStatus;
use App\Models\Announcement;
use App\Models\District;
use App\Models\HistoricalAttraction;
use App\Models\LicenseOnlineService;
use App\Models\MapLocation;
use App\Models\Project;
use App\Models\Rental;
use App\Models\Scholar;
use App\Models\UrbanService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Sends push notifications to the mobile app through Firebase Cloud
 * Messaging (FCM HTTP v1) whenever a new record is added in the admin
 * panel to a section the app shows (see SECTIONS).
 *
 * - No extra Composer package: the Google access token is made with PHP's
 *   built-in OpenSSL (RS256 JWT, "service account" flow).
 * - Phones subscribe to one topic per language: news_fa, news_ps, news_en.
 *   A record saved for "all languages" (and projects, which have no
 *   language) goes to all three topics.
 * - The phone plays its default notification sound (channel herat_news).
 * - Switched off until FCM_CREDENTIALS points to the service-account JSON
 *   file of the municipality's Firebase project (see .env.example).
 * - Never breaks saving in the admin panel: errors are only logged, and the
 *   request to Google runs after the page has been sent to the browser.
 */
class PushNotifier
{
    private const SCOPE = 'https://www.googleapis.com/auth/firebase.messaging';

    private const TOKEN_URL = 'https://oauth2.googleapis.com/token';

    private const LANGUAGES = ['fa', 'ps', 'en'];

    /**
     * Sections that send a notification: model => [type for the app, title in fa / ps / en].
     * The same list is in the app (NewContentWatcher.sections).
     */
    public const SECTIONS = [
        Announcement::class => ['announcement', ['fa' => 'اعلان جدید', 'ps' => 'نوی اعلان', 'en' => 'New announcement']],
        Project::class => ['project', ['fa' => 'پروژه جدید', 'ps' => 'نوې پروژه', 'en' => 'New project']],
        UrbanService::class => ['urban_service', ['fa' => 'خدمت شهری جدید', 'ps' => 'نوی ښاري خدمت', 'en' => 'New city service']],
        HistoricalAttraction::class => ['attraction', ['fa' => 'اثر تاریخی جدید', 'ps' => 'نوی تاریخي اثر', 'en' => 'New historic site']],
        Scholar::class => ['scholar', ['fa' => 'شخصیت علمی جدید', 'ps' => 'نوی علمي شخصیت', 'en' => 'New scholar']],
        District::class => ['district', ['fa' => 'ناحیه جدید', 'ps' => 'نوې ناحیه', 'en' => 'New district']],
        Rental::class => ['rental', ['fa' => 'کرایه جدید', 'ps' => 'نوې کرایه', 'en' => 'New rental']],
        MapLocation::class => ['map_location', ['fa' => 'مکان جدید روی نقشه', 'ps' => 'په نقشه کې نوی ځای', 'en' => 'New place on the map']],
        LicenseOnlineService::class => ['license', ['fa' => 'جواز یا فورم جدید', 'ps' => 'نوی جواز یا فورمه', 'en' => 'New license or form']],
    ];

    /** Called from AppServiceProvider for every model in SECTIONS. */
    public static function recordCreated(Model $record): void
    {
        self::announce($record);
    }

    /**
     * A record saved as inactive and switched to active later is new for
     * the app too. (The app ignores a second alert for the same record.)
     */
    public static function recordUpdated(Model $record): void
    {
        if ($record->wasChanged('status')) {
            self::announce($record);
        }
    }

    private static function announce(Model $record): void
    {
        $section = self::SECTIONS[$record::class] ?? null;
        if ($section === null || $record->getAttribute('status') !== RecordStatus::Active) {
            return; // not a mobile section, or not visible in the app
        }
        [$type, $titles] = $section;

        $lang = $record->getAttribute('lang');
        $lang = $lang instanceof Language ? $lang->value : (string) $lang;
        $name = (string) ($record->getAttribute('title') ?? $record->getAttribute('name') ?? '');

        self::later(self::topicsFor($lang), $titles, $name, ['type' => $type, 'id' => (string) $record->getKey()]);
    }

    /** @return list<string> */
    private static function topicsFor(string $lang): array
    {
        return in_array($lang, self::LANGUAGES, true) ? [$lang] : self::LANGUAGES;
    }

    /**
     * Sends after the response, so the admin does not wait for Google.
     * Notification title = section name in the topic's language,
     * body = the record's title / name.
     *
     * @param  list<string>  $languages
     * @param  array<string, string>  $titles
     * @param  array<string, string>  $data
     */
    private static function later(array $languages, array $titles, string $body, array $data): void
    {
        if (! self::credentials()) {
            return; // push not configured
        }

        app()->terminating(function () use ($languages, $titles, $body, $data) {
            foreach ($languages as $lang) {
                self::send('news_'.$lang, $titles[$lang] ?? $titles['fa'], $body, $data);
            }
        });
    }

    /** @param  array<string, string>  $data */
    public static function send(string $topic, string $title, string $body, array $data = []): bool
    {
        $credentials = self::credentials();
        if (! $credentials) {
            return false;
        }

        try {
            $token = self::accessToken($credentials);

            $response = Http::withToken($token)
                ->timeout(10)
                ->post('https://fcm.googleapis.com/v1/projects/'.$credentials['project_id'].'/messages:send', [
                    'message' => [
                        'topic' => $topic,
                        'notification' => [
                            'title' => Str::limit($title, 120),
                            'body' => Str::limit(strip_tags($body), 180),
                        ],
                        'data' => $data,
                        'android' => [
                            'priority' => 'high',
                            'ttl' => '86400s', // phone off: deliver within a day, then drop
                            'notification' => [
                                'channel_id' => 'herat_news', // same as the app (AppConfig)
                                'sound' => 'default',
                            ],
                        ],
                        'apns' => [
                            'headers' => ['apns-priority' => '10', 'apns-push-type' => 'alert'],
                            'payload' => ['aps' => ['sound' => 'default']],
                        ],
                    ],
                ]);

            if ($response->failed()) {
                Log::warning('Push notification failed', ['topic' => $topic, 'status' => $response->status(), 'body' => $response->body()]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::warning('Push notification error: '.$e->getMessage(), ['topic' => $topic]);

            return false;
        }
    }

    /**
     * Service-account JSON of the Firebase project (path in FCM_CREDENTIALS).
     *
     * @return array{project_id: string, client_email: string, private_key: string}|null
     */
    private static function credentials(): ?array
    {
        $path = config('services.fcm.credentials');
        if (! $path || ! is_readable($path)) {
            return null;
        }

        $json = json_decode((string) file_get_contents($path), true);
        if (! is_array($json) || empty($json['project_id']) || empty($json['client_email']) || empty($json['private_key'])) {
            return null;
        }

        return $json;
    }

    /** OAuth access token, cached for 50 minutes (Google gives 60). */
    private static function accessToken(array $credentials): string
    {
        return Cache::remember('fcm_access_token', now()->addMinutes(50), function () use ($credentials) {
            $now = time();
            $header = self::base64Url(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
            $claims = self::base64Url(json_encode([
                'iss' => $credentials['client_email'],
                'scope' => self::SCOPE,
                'aud' => self::TOKEN_URL,
                'iat' => $now,
                'exp' => $now + 3600,
            ]));

            $signature = '';
            if (! openssl_sign($header.'.'.$claims, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256)) {
                throw new \RuntimeException('Could not sign the FCM token request (check the private key).');
            }

            $response = Http::asForm()->timeout(10)->post(self::TOKEN_URL, [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $header.'.'.$claims.'.'.self::base64Url($signature),
            ]);

            $token = $response->json('access_token');
            if (! is_string($token) || $token === '') {
                throw new \RuntimeException('Google did not return an access token: '.$response->body());
            }

            return $token;
        });
    }

    private static function base64Url(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
