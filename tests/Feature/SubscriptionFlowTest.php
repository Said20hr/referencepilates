<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionFlowTest extends TestCase
{
    use RefreshDatabase;

    private function plan(): Plan
    {
        return Plan::create([
            'name'        => 'Plan mensuel',
            'slug'        => 'plan-mensuel',
            'stripe_name' => 'default',
            'stripe_id'   => 'price_test_monthly',
            'price'       => 14.90,
            'Abbreviation' => 'mois',
        ]);
    }

    private function member(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role_id' => 2,
            'stripe_id' => 'cus_test_'.uniqid(),
            'phone' => '06'.random_int(10000000, 99999999),
            'birth_date' => '1990-01-01',
            'gender' => 'F',
            'health' => true,
        ], $attributes));
    }

    private function subscribe(User $user, Plan $plan, array $attributes = []): void
    {
        $user->subscriptions()->create(array_merge([
            'type'          => $plan->stripe_name,
            'stripe_id'     => 'sub_test_'.uniqid(),
            'stripe_status' => 'active',
            'stripe_price'  => $plan->stripe_id,
            'quantity'      => 1,
        ], $attributes));
    }

    public function test_thank_you_page_shows_after_checkout_only(): void
    {
        $this->plan();
        $user = $this->member();

        $this->actingAs($user)->get('/remerciement')
            ->assertRedirect(route('dashboard.courses.index'));

        $this->actingAs($user)
            ->withSession(['success_message' => ['subscription' => null]])
            ->get('/remerciement')
            ->assertOk();
    }

    public function test_unknown_promo_code_is_rejected(): void
    {
        $this->plan();

        $this->actingAs($this->member())
            ->postJson(route('coupon.validate'), ['code' => 'NOTACODE'])
            ->assertStatus(422)
            ->assertJson(['valid' => false]);
    }

    public function test_member_without_subscription_cannot_watch_courses(): void
    {
        $this->plan();

        $this->actingAs($this->member())
            ->get(route('dashboard.courses.index'))
            ->assertRedirect(route('dashboard.billing.index'));
    }

    public function test_active_and_trialing_members_can_watch_courses(): void
    {
        $plan = $this->plan();

        $active = $this->member();
        $this->subscribe($active, $plan);

        $trialing = $this->member();
        $this->subscribe($trialing, $plan, ['stripe_status' => 'trialing', 'trial_ends_at' => now()->addDays(10)]);

        foreach ([$active, $trialing] as $user) {
            $response = $this->actingAs($user)->get(route('dashboard.courses.index'));
            $this->assertNotEquals(route('dashboard.billing.index'), $response->headers->get('Location'));
        }
    }

    public function test_canceled_member_loses_access_after_period_end(): void
    {
        $plan = $this->plan();
        $user = $this->member();
        $this->subscribe($user, $plan, ['stripe_status' => 'canceled', 'ends_at' => now()->subDays(2)]);

        $this->actingAs($user)
            ->get(route('dashboard.courses.index'))
            ->assertRedirect(route('dashboard.billing.index'));
    }

    public function test_member_cannot_cancel_someone_elses_subscription(): void
    {
        $plan = $this->plan();
        $owner = $this->member();
        $this->subscribe($owner, $plan);
        $other = $this->member();
        $this->subscribe($other, $plan);

        $this->actingAs($other)
            ->from(route('checkout.index'))
            ->delete(route('dashboard.cancel', $owner->subscriptions()->first()->id))
            ->assertSessionHasErrors('error');

        $this->assertNull($owner->subscriptions()->first()->ends_at);
    }

    public function test_webhook_records_a_successful_payment_once(): void
    {
        $plan = $this->plan();
        $user = $this->member();

        $payload = [
            'type' => 'invoice.payment_succeeded',
            'data' => ['object' => [
                'id'          => 'in_test_123',
                'customer'    => $user->stripe_id,
                'amount_paid' => 149000, // 1 490,00 € — checks amounts over 1 000
                'lines'       => ['data' => [['price' => ['id' => $plan->stripe_id]]]],
            ]],
        ];

        $this->postJson('/stripe/webhook', $payload)->assertOk();
        $this->postJson('/stripe/webhook', $payload)->assertOk();

        $this->assertSame(1, Payment::count());
        $payment = Payment::first();
        $this->assertEquals(1490.00, (float) $payment->amount);
        $this->assertEquals($plan->id, $payment->plan_id);
        $this->assertTrue((bool) $payment->status);
    }

    public function test_webhook_records_a_failed_payment(): void
    {
        $this->plan();
        $user = $this->member();

        $this->postJson('/stripe/webhook', [
            'type' => 'invoice.payment_failed',
            'data' => ['object' => [
                'id'         => 'in_test_456',
                'customer'   => $user->stripe_id,
                'amount_due' => 1490,
            ]],
        ])->assertOk();

        $this->assertDatabaseHas('payments', [
            'transaction_id' => 'in_test_456_failed',
            'status'         => false,
        ]);
    }
}
