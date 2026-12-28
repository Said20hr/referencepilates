<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Stripe\ApiRequestor;
use Stripe\Exception\ApiConnectionException;
use Stripe\HttpClient\ClientInterface;
use Tests\TestCase;

class CheckStripeSubscriptionsTest extends TestCase
{
    use RefreshDatabase;

    private object $http;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
        config(['cashier.secret' => 'sk_live_fake', 'mail.admin_address' => 'admin@example.com']);

        $this->http = new class implements ClientInterface
        {
            public array $answers = [];

            public array $calls = [];

            public function request($method, $absUrl, $headers, $params, $hasFile, $apiMode = 'v1')
            {
                $this->calls[] = $method;
                $id = basename($absUrl);
                $answer = $this->answers[$id] ?? 404;

                if ($answer === 'offline') {
                    throw new ApiConnectionException('offline');
                }
                if (is_int($answer)) {
                    return [json_encode(['error' => ['message' => 'refused', 'type' => 'invalid_request_error']]), $answer, []];
                }

                return [json_encode($answer + [
                    'id' => $id, 'object' => 'subscription', 'trial_end' => now()->subDays(20)->timestamp,
                    'cancel_at' => null, 'cancel_at_period_end' => false, 'canceled_at' => null, 'ended_at' => null,
                    'items' => ['object' => 'list', 'data' => [['id' => 'si_1', 'object' => 'subscription_item', 'current_period_end' => now()->addDays(9)->timestamp]]],
                ]), 200, []];
            }
        };
        ApiRequestor::setHttpClient($this->http);
        Plan::create(['name' => 'Plan', 'slug' => 'plan', 'stripe_name' => 'default', 'stripe_id' => 'price_1', 'price' => 14.99, 'Abbreviation' => 'mois']);
    }

    protected function tearDown(): void
    {
        ApiRequestor::setHttpClient(null);
        parent::tearDown();
    }

    private function subscription(string $stripeId, array $attributes = []): Subscription
    {
        $user = User::factory()->create([
            'role_id' => 2, 'phone' => '06'.random_int(10000000, 99999999), 'birth_date' => '1990-01-01', 'gender' => 'F', 'health' => true,
        ]);

        return Subscription::forceCreate(array_merge([
            'user_id' => $user->id, 'type' => 'default', 'stripe_id' => $stripeId, 'stripe_status' => 'trialing',
            'stripe_price' => 'price_1', 'quantity' => 1, 'trial_ends_at' => now()->subDays(20)->startOfSecond(), 'ends_at' => null,
        ], $attributes));
    }

    private function hasAccess(Subscription $subscription): bool
    {
        $response = $this->actingAs($subscription->user->fresh())->get(route('dashboard.courses.index'));

        return $response->isOk();
    }

    public function test_unpaid_trials_lose_access_and_payers_keep_it(): void
    {
        $paid = $this->subscription('sub_paid');
        $canceled = $this->subscription('sub_canceled');
        $unpaid = $this->subscription('sub_unpaid');
        $leaving = $this->subscription('sub_leaving');
        $this->http->answers = [
            'sub_paid'     => ['status' => 'active'],
            'sub_canceled' => ['status' => 'canceled', 'ended_at' => now()->subDays(20)->timestamp],
            'sub_unpaid'   => ['status' => 'unpaid'],
            'sub_leaving'  => ['status' => 'active', 'cancel_at_period_end' => true],
        ];
        $this->assertTrue($this->hasAccess($canceled));

        $this->artisan('subscriptions:check')->assertSuccessful();

        $this->assertSame('active', $paid->fresh()->stripe_status);
        $this->assertNull($paid->fresh()->ends_at);
        $this->assertSame('canceled', $canceled->fresh()->stripe_status);
        $this->assertTrue($canceled->fresh()->ends_at->isPast());
        $this->assertTrue($leaving->fresh()->ends_at->isFuture());
        $this->assertTrue($this->hasAccess($paid));
        $this->assertTrue($this->hasAccess($leaving));
        $this->assertFalse($this->hasAccess($canceled));
        $this->assertFalse($this->hasAccess($unpaid));
        $this->assertSame(['get'], array_unique($this->http->calls));
        Mail::assertNothingSent();
    }

    public function test_nothing_changes_without_a_live_key(): void
    {
        $trial = $this->subscription('sub_canceled');
        $this->http->answers = ['sub_canceled' => ['status' => 'canceled']];

        foreach (['sk_test_fake', '', null] as $key) {
            config(['cashier.secret' => $key]);
            $this->artisan('subscriptions:check')->assertSuccessful();
        }

        $this->assertSame('trialing', $trial->fresh()->stripe_status);
        $this->assertSame([], $this->http->calls);
    }

    public function test_unclear_answers_leave_access_alone(): void
    {
        $unknown = $this->subscription('sub_unknown');
        $offline = $this->subscription('sub_offline');
        $limited = $this->subscription('sub_limited');
        $this->http->answers = ['sub_offline' => 'offline', 'sub_limited' => 429];

        $this->artisan('subscriptions:check')->assertSuccessful();

        foreach ([$unknown, $offline, $limited] as $subscription) {
            $this->assertSame('trialing', $subscription->fresh()->stripe_status);
            $this->assertTrue($this->hasAccess($subscription));
        }
        Mail::assertSentCount(1);
    }

    public function test_refused_key_stops_the_check(): void
    {
        $this->subscription('sub_a');
        $this->subscription('sub_b');
        $this->http->answers = ['sub_a' => 401, 'sub_b' => ['status' => 'canceled']];

        $this->artisan('subscriptions:check')->assertFailed();

        $this->assertCount(1, $this->http->calls);
        $this->assertSame(2, Subscription::where('stripe_status', 'trialing')->count());
    }

    public function test_running_trials_admin_access_and_ended_rows_are_not_checked(): void
    {
        $this->subscription('sub_running', ['trial_ends_at' => now()->addDays(5)]);
        $this->subscription('manual_x', ['stripe_status' => 'manual', 'trial_ends_at' => null]);
        $this->subscription('sub_ended', ['stripe_status' => 'active', 'ends_at' => now()->subMonth()]);

        $this->artisan('subscriptions:check')->assertSuccessful();

        $this->assertSame([], $this->http->calls);
    }

    public function test_dry_run_saves_nothing(): void
    {
        $trial = $this->subscription('sub_canceled');
        $this->http->answers = ['sub_canceled' => ['status' => 'canceled']];

        $this->artisan('subscriptions:check --dry-run')->assertSuccessful();

        $this->assertSame('trialing', $trial->fresh()->stripe_status);
    }
}
