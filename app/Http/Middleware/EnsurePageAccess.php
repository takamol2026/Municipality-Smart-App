<?php

namespace App\Http\Middleware;

use App\Support\AccessCatalog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePageAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $resolved = AccessCatalog::resolve($request->route()?->getName());

        if ($user === null || $resolved === null) {
            return $next($request);
        }

        if ($resolved['action'] !== null && $user->allows($resolved['module'], $resolved['action'])) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403, __('access.denied'));
        }

        return redirect()
            ->route('dashboard')
            ->with('access_denied', __('access.denied'));
    }
}
