<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets phones and a CDN / reverse proxy (Cloudflare, Nginx) keep public GET
 * answers of the mobile API for a few seconds (config/mobile.php). With a
 * million installs most requests are then answered by the cache and never
 * reach PHP or the database. Only successful GET/HEAD answers without
 * cookies are marked public; forms (POST) and errors are never cached.
 * The language is in the URL (?lang=), and Vary covers Accept-Language.
 */
class PublicApiCache
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethodCacheable() || $response->getStatusCode() !== 200 || $response->headers->getCookies() !== []) {
            return $response;
        }

        $seconds = $request->is('api/latest')
            ? (int) config('mobile.latest_cache_seconds', 10)
            : (int) config('mobile.api_cache_seconds', 30);

        if ($seconds <= 0) {
            return $response;
        }

        $response->headers->set('Cache-Control', 'public, max-age='.$seconds.', s-maxage='.$seconds.', stale-while-revalidate='.$seconds);
        $response->setVary(['Accept-Language'], false);

        return $response;
    }
}
