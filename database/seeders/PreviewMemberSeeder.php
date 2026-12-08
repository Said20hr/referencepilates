<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * LOCAL ONLY: a member account for previewing the member area.
 *
 *   php artisan db:seed --class=PreviewMemberSeeder
 *
 * Login: preview@referencepilates.test / preview-pilates
 */
class PreviewMemberSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->error('Refusing to create the preview member in production.');

            return;
        }

        $user = User::updateOrCreate(
            ['email' => 'preview@referencepilates.test'],
            [
                'name'              => 'Camille Aperçu',
                'firstName'         => 'Camille',
                'lastName'          => 'Aperçu',
                'password'          => Hash::make('preview-pilates'),
                'role_id'           => 2,
                'health'            => 1,
                'trial_used'        => 1,
                'email_verified_at' => now(),
            ]
        );

        $plan = Plan::first();

        if ($plan && ! $user->subscriptions()->exists()) {
            $user->subscriptions()->create([
                'type'          => $plan->stripe_name,
                'stripe_id'     => 'manual_preview_'.$user->id,
                'stripe_status' => 'manual',
                'stripe_price'  => $plan->stripe_id,
                'quantity'      => 1,
                'ends_at'       => now()->addMonth(),
            ]);
        }

        $this->command?->info("Preview member ready (id {$user->id}).");
    }
}
