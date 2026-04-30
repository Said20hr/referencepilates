<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class completeProfile
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->user()->password || !auth()->user()->health) {
            return redirect()->route('complete.index');
        }
        return $next($request);
    }
}
