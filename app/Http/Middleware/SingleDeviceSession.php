<?php

namespace App\Http\Middleware;

use App\Services\AccountSharing;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Signs out a browser when the same member account was opened on another device. */
class SingleDeviceSession
{
    public function __construct(private AccountSharing $sharing) {}

    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if ($user && $request->hasSession() && ! $this->sharing->isCurrentDevice($user, $request)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $message = 'Votre compte a été ouvert sur un autre appareil. Un abonnement ne peut être utilisé que sur un appareil à la fois.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 401);
            }

            return redirect()->route('login')->with('status', $message);
        }

        return $next($request);
    }
}
