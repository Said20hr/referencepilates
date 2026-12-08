<?php

namespace App\Services;

use App\Models\AccountLogin;
use App\Models\User;
use App\Notifications\AccountSharingSuspected;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

/**
 * One active device per member account.
 *
 * Each login gets a random device token, stored on the user and in the
 * session. A request whose session token no longer matches is signed out
 * (the account was opened somewhere else). Admins are never limited.
 */
class AccountSharing
{
    public const SESSION_KEY = 'rp_device_token';

    /** Device switches between different networks within the window that trigger an alert. */
    public const ALERT_SWITCHES = 3;
    public const ALERT_WINDOW_DAYS = 7;

    public function exempt(User $user): bool
    {
        return (int) $user->role_id === 1;
    }

    public function startSession(User $user, Request $request): void
    {
        $previousToken = $user->device_token;
        $currentToken  = $request->hasSession() ? $request->session()->get(self::SESSION_KEY) : null;

        // Same browser logging in again (e.g. remember-me) keeps its token.
        if ($previousToken && $currentToken === $previousToken) {
            return;
        }

        $token = Str::random(40);
        $user->forceFill(['device_token' => $token])->saveQuietly();

        if ($request->hasSession()) {
            $request->session()->put(self::SESSION_KEY, $token);
        }

        if ($this->exempt($user)) {
            return;
        }

        $knownDevice = AccountLogin::where('user_id', $user->id)
            ->where('device', AccountLogin::deviceLabel($request->userAgent()))
            ->where('created_at', '>=', now()->subDays(90))
            ->exists();
        $hasHistory = AccountLogin::where('user_id', $user->id)->exists();

        AccountLogin::create([
            'user_id'               => $user->id,
            'ip'                    => $request->ip(),
            'device'                => AccountLogin::deviceLabel($request->userAgent()),
            'user_agent'            => Str::limit((string) $request->userAgent(), 490, ''),
            'replaced_other_device' => (bool) $previousToken,
        ]);

        if ($hasHistory && ! $knownDevice) {
            rescue(fn () => $user->notify(new \App\Notifications\MemberEmail(\App\Notifications\MemberEmail::NEW_DEVICE, [
                'device' => AccountLogin::deviceLabel($request->userAgent()),
                'date'   => now()->format('d/m/Y à H:i'),
            ])));
        }

        $this->alertIfShared($user);
    }

    /** True when this request's session belongs to the member's active device. */
    public function isCurrentDevice(User $user, Request $request): bool
    {
        if ($this->exempt($user)) {
            return true;
        }

        $sessionToken = $request->session()->get(self::SESSION_KEY);

        // Sessions opened before this feature existed: the first device to
        // come back becomes the active one.
        if (! $user->device_token) {
            $token = Str::random(40);
            $user->forceFill(['device_token' => $token])->saveQuietly();
            $request->session()->put(self::SESSION_KEY, $token);

            return true;
        }

        if (! $sessionToken) {
            $request->session()->put(self::SESSION_KEY, $user->device_token);

            return true;
        }

        return hash_equals($user->device_token, $sessionToken);
    }

    public function alertIfShared(User $user): void
    {
        $since = now()->subDays(self::ALERT_WINDOW_DAYS);

        $switches = AccountLogin::where('user_id', $user->id)
            ->where('created_at', '>=', $since)
            ->where('replaced_other_device', true)
            ->count();

        $networks = AccountLogin::where('user_id', $user->id)
            ->where('created_at', '>=', $since)
            ->distinct()->count('ip');

        if ($switches < self::ALERT_SWITCHES || $networks < 2) {
            return;
        }

        if ($user->sharing_alerted_at && $user->sharing_alerted_at > $since) {
            return; // one alert per member per week
        }

        $user->forceFill(['sharing_alerted_at' => now()])->saveQuietly();

        $admins = User::where('role_id', 1)->get();
        Notification::send($admins, new AccountSharingSuspected($user, $switches, $networks));
    }
}
