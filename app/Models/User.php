<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Notifications\Notifiable;

use Laravel\Cashier\Billable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Fortify\TwoFactorAuthenticatable;

use Thomasjohnkane\Snooze\Traits\SnoozeNotifiable;

class User extends Authenticatable implements MustVerifyEmail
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
}
