<?php

namespace App\Models;

use App\Services\StripeSubscriptions;
use App\Support\SubscriptionState;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;

use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Fortify\TwoFactorAuthenticatable;

use Thomasjohnkane\Snooze\Traits\SnoozeNotifiable;

class User extends Authenticatable implements MustVerifyEmail, FilamentUser
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use SnoozeNotifiable;
    use Billable;

    /**
     * Mass assignable
     */
    protected $fillable = [
        'name',
        'lastName',
        'firstName',
        'email',
        'password',
        'health',
        'vip',
        'role_id',   // ← added so it can be set during registration
    ];

    /**
     * Default attribute values — role_id 2 is assigned automatically on create.
     */
    protected $attributes = [
        'role_id' => 2,
    ];

    /**
     * Hidden attributes
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'welcome_seen_at'   => 'datetime',
        'sharing_alerted_at' => 'datetime',
        'health'            => 'boolean',
        'role_id'           => 'integer',
    ];

    /**
     * Appended attributes
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /*
    |--------------------------------------------------------------------------
    | Boot — enforce role_id = 2 on every new user regardless of input
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::creating(function (self $user) {
            // Only set role_id if it hasn't been explicitly overridden
            // (e.g. an admin seeder may pass role_id = 1)
            if (empty($user->role_id)) {
                $user->role_id = 2;
            }
        });

        // Whoever deletes the account, Stripe must stop charging first. If Stripe
        // doesn't confirm, this throws StripeActionFailed and the account stays.
        static::deleting(function (self $user) {
            app(StripeSubscriptions::class)->endAllFor($user);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function subs()
    {
        return $this->hasMany(Subscription::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function accessGrants()
    {
        return $this->hasMany(AccessGrant::class)->latest('starts_at');
    }

    /** Free access given by an admin, still running. */
    public function activeAccessGrant(): ?AccessGrant
    {
        return $this->accessGrants()->active()->orderByRaw('ends_at is null desc')->orderByDesc('ends_at')->first();
    }

    /** Can watch the videos today, whatever the reason. */
    public function hasAccess(): bool
    {
        return $this->isAdmin()
            || $this->vipDaysLeft() > 0
            || $this->accessGrants()->active()->exists()
            || $this->subscriptions()->get()->contains(fn ($sub) => SubscriptionState::givesAccess($sub));
    }

    /** Days left of the free days given at registration. */
    public function vipDaysLeft(): int
    {
        if (! $this->vip || ! $this->created_at) {
            return 0;
        }

        return max(0, (int) ceil($this->vip - $this->created_at->diffInDays(now())));
    }

    /** The subscription to show and act on: a running one first, otherwise the latest. */
    public function currentSubscription(): ?\Laravel\Cashier\Subscription
    {
        return SubscriptionState::main($this->subscriptions()->get());
    }

    /** The free trial is for a first subscription only. */
    public function canHaveTrial(): bool
    {
        return ! $this->trial_used
            && ! $this->subscriptions()->get()->contains(fn ($sub) => ! SubscriptionState::isManual($sub)
                && ! in_array($sub->stripe_status, ['incomplete', 'incomplete_expired'], true));
    }

    /** A real Stripe subscription that is active, trialing or in its paid grace period. */
    public function hasPaidSubscription(): bool
    {
        return $this->subscriptions()
            ->where('stripe_status', '!=', 'manual')
            ->get()
            ->contains(fn ($sub) => $sub->valid());
    }

    /*
    |--------------------------------------------------------------------------
    | Role helpers
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->role_id === 1;
    }

    public function isMember(): bool
    {
        return $this->role_id === 2;
    }

    /*
    |--------------------------------------------------------------------------
    | Subscriptions helpers
    |--------------------------------------------------------------------------
    */

    public function is_Stripe_subscribed($product): bool
    {
        return $this->subscribed($product->stripe_name);
    }

    /** Member preferences stored as JSON in users.settings. */
    public function preference(string $key, $default = null)
    {
        $settings = json_decode((string) $this->settings, true);

        return is_array($settings) ? ($settings[$key] ?? $default) : $default;
    }

    public function setPreference(string $key, $value): void
    {
        $settings = json_decode((string) $this->settings, true);
        $settings = is_array($settings) ? $settings : [];
        $settings[$key] = $value;

        $this->forceFill(['settings' => json_encode($settings)])->saveQuietly();
    }

    public function themePreference(): ?string
    {
        return $this->preference('theme');
    }

    public function setThemePreference(string $theme): void
    {
        $this->setPreference('theme', $theme);
    }

    /**
     * Name for "Bonjour …". The site stores the family name in firstName
     * (labelled "Nom") and the given name in lastName (labelled "Prénom").
     */
    public function greetingName(): string
    {
        return trim((string) ($this->lastName ?: $this->firstName ?: $this->name));
    }

    /** Only admins (role 1) may open the /admin panel, whatever APP_ENV is. */
    public function canAccessPanel(Panel $panel): bool
    {
        return (int) $this->role_id === 1;
    }
}
