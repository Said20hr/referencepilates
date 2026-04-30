<?php

namespace App\Models;

use App\Traits\ManagesBraintreeSubscriptions;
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
    use ManagesBraintreeSubscriptions;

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
        'health' => 'boolean',
    ];

    /**
     * Appended attributes
     */
    protected $appends = [
        'profile_photo_url',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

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

    /*
    |--------------------------------------------------------------------------
    | Subscriptions helpers
    |--------------------------------------------------------------------------
    */

    public function is_BrainTree_subscribed($product): bool
    {
        return $this->braintreeSubscribed($product);
    }

    public function is_Stripe_subscribed($product): bool
    {
        return $this->subscribed($product->stripe_name);
    }
}
