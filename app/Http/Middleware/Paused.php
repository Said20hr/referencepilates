<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Videos are for admins and members with access (see User::hasAccess()). */
class Paused
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return abort(403);
        }

        return Auth::user()->hasAccess()
            ? $next($request)
            : redirect()->route('dashboard.billing.index');
    }
}
