<?php

namespace App\Actions\Fortify;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array  $input
     * @return \App\Models\User
     */
    public function create(array $input)
    {
        Validator::make($input, [
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
            'health' => ['accepted', 'required'],
        ])->validate();

        $user = User::create([
            'firstName' => $input['firstName'],
            'lastName' => $input['lastName'],
            'name' => $input['firstName']." ". $input['lastName'],
            'email' => $input['email'],
            'health' => true,
            'password' => Hash::make($input['password']),
        ]);
        // The Stripe customer is also created at checkout if this fails, so a
        // Stripe outage must not block registration.
        try {
            $user->createAsStripeCustomer();
        } catch (\Throwable $e) {
            Log::warning('[Register] Could not create Stripe customer', [
                'user_id' => $user->id,
                'message' => $e->getMessage(),
            ]);
        }

        return $user;
    }
}
