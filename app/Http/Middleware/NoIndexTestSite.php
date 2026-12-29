<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Keeps the test address out of Google. It looks at the address the visitor used, not at
 * APP_ENV or a setting to remember, so the real domain can never be hidden by mistake.
 */
class NoIndexTestSite
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (Str::is(config('app.noindex_hosts'), $request->getHost())) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
