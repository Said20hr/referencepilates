<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

/** Welcome pop-up shown once to a member at their first login. */
class WelcomeSettings extends Settings
{
    public bool $enabled = true;

    public ?string $video = null;

    public ?string $title = null;

    public ?string $message = null;

    /** Also show it once to members who signed up before the pop-up existed. */
    public bool $show_to_existing = false;

    /** Members who signed up from this date see it (set when the feature was added). */
    public ?string $since = null;

    public static function group(): string
    {
        return 'welcome';
    }

    /** The video URL when the pop-up should be offered at all, otherwise null. */
    public function videoUrl(): ?string
    {
        if (! $this->enabled || blank($this->video) || ! \Illuminate\Support\Facades\Storage::disk('public')->exists($this->video)) {
            return null;
        }

        return asset('storage/'.implode('/', array_map('rawurlencode', explode('/', $this->video))));
    }

    public function shouldShowTo(?\App\Models\User $user): bool
    {
        if (! $user || $user->welcome_seen_at || $user->isAdmin()) {
            return false;
        }
        if (! $this->show_to_existing && $this->since && $user->created_at && $user->created_at->lt(\Illuminate\Support\Carbon::parse($this->since))) {
            return false;
        }

        return $this->videoUrl() !== null;
    }
}
