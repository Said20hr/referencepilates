<?php

namespace Tests\Feature;

use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Laravel\Jetstream\Jetstream;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered()
    {
        if (! Features::enabled(Features::registration())) {
            return $this->markTestSkipped('Registration support is not enabled.');
        }

        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_registration_screen_cannot_be_rendered_if_support_is_disabled()
    {
        if (Features::enabled(Features::registration())) {
            return $this->markTestSkipped('Registration support is enabled.');
        }

        $response = $this->get('/register');

        $response->assertStatus(404);
    }

    public function test_new_users_can_register()
    {
        if (! Features::enabled(Features::registration())) {
            return $this->markTestSkipped('Registration support is not enabled.');
        }

        $response = $this->post('/register', [
            'firstName' => 'Test',
            'lastName' => 'User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature(),
            'health' => true,
        ]);

        $this->assertAuthenticated();
        // New accounts go straight to the payment page, before email verification.
        $response->assertRedirect(route('checkout.index'));
    }

    public function test_unverified_users_can_open_checkout()
    {
        // A VIP user is sent on to the videos by the checkout page itself, which lets this test
        // check the email-verification gate without calling Stripe.
        $user = \App\Models\User::factory()->unverified()->create(['vip' => 30, 'health' => true]);

        $this->actingAs($user)->get('/checkout')->assertRedirect(route('dashboard.courses.index'));
    }
}
