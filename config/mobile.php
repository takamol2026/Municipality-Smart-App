<?php

/*
 * Settings for the mobile app API, tuned for very many phones.
 * All can be changed in .env without touching the code.
 */
return [
    // Seconds between the app's checks of GET /api/latest while it is open.
    // The app reads this from the answer (meta.poll_seconds): raise it when
    // the server is busy, lower it for quicker alerts. Push (Firebase) is
    // what makes alerts instant for a closed app; this check is the backup.
    'poll_seconds' => (int) env('MOBILE_POLL_SECONDS', 30),

    // How long phones and a CDN / proxy (e.g. Cloudflare) may keep a public
    // GET answer of the API. 0 = no caching. Content changes show up in the
    // app after at most this many seconds; /api/latest uses its own value.
    'api_cache_seconds' => (int) env('MOBILE_API_CACHE_SECONDS', 30),
    'latest_cache_seconds' => (int) env('MOBILE_LATEST_CACHE_SECONDS', 10),

    // Rate limits. Many phones in Afghanistan share one public IP address
    // (carrier-grade NAT), so limits are per phone (the app's random
    // X-Install-Id), with a high per-IP ceiling against floods.
    'rate' => [
        'api_per_device_minute' => (int) env('MOBILE_API_PER_DEVICE_MINUTE', 120),
        'api_per_ip_minute' => (int) env('MOBILE_API_PER_IP_MINUTE', 3000),
        'submissions_per_device_minute' => (int) env('MOBILE_SUBMIT_PER_DEVICE_MINUTE', 5),
        'submissions_per_device_day' => (int) env('MOBILE_SUBMIT_PER_DEVICE_DAY', 30),
        'submissions_per_ip_hour' => (int) env('MOBILE_SUBMIT_PER_IP_HOUR', 300),
    ],
];
