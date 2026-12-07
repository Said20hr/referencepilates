<?php

namespace Tests\Feature;

use App\Models\AccessGrant;
use App\Models\Plan;
use App\Models\User;
use App\Notifications\AccessGranted;
use App\Notifications\AccessGrantEnding;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccessGrantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Plan::create([
            'name' => 'Plan mensuel', 'slug' => 'plan-mensuel', 'stripe_name' => 'default',
            'stripe_id' => 'price_test_monthly', 'price' => 14.90, 'Abbreviation' => 'mois',
        ]);
    }

    private function member(): User
    {
        return User::factory()->create([
            'role_id' => 2, 'health' => true, 'phone' => '06'.random_int(10000000, 99999999),
        ]);
    }

    private function grant(User $user, $endsAt, array $extra = []): AccessGrant
    {
        return $user->accessGrants()->create(array_merge([
            'starts_at' => now()->subDay(),
            'ends_at'   => $endsAt,
        ], $extra));
    }

    public function test_member_with_free_access_can_watch_and_gets_a_welcome_email(): void
    {
        Notification::fake();
        $user = $this->member();

        $this->grant($user, now()->addMonth());

        Notification::assertSentTo($user, AccessGranted::class);
        $response = $this->actingAs($user)->get(route('dashboard.courses.index'));
        $this->assertNotEquals(route('dashboard.billing.index'), $response->headers->get('Location'));
    }

    public function test_access_stops_when_it_ends_or_is_removed(): void
    {
        Notification::fake();
        $ended = $this->member();
        $this->grant($ended, now()->subMinute());

        $revoked = $this->member();
        $this->grant($revoked, now()->addMonth(), ['revoked_at' => now()]);

        foreach ([$ended, $revoked] as $user) {
            $this->actingAs($user)->get(route('dashboard.courses.index'))
                ->assertRedirect(route('dashboard.billing.index'));
        }
    }

    public function test_reminders_go_out_once_per_stage(): void
    {
        Notification::fake();
        $user = $this->member();
        $grant = $this->grant($user, now()->addDays(6));

        $this->artisan('access:remind')->assertSuccessful();
        $this->artisan('access:remind')->assertSuccessful();

        Notification::assertSentToTimes($user, AccessGrantEnding::class, 1);
        Notification::assertSentTo($user, AccessGrantEnding::class, fn ($n) => $n->stage === '7d');
        $this->assertSame('7d', $grant->fresh()->last_reminder);

        $grant->update(['ends_at' => now()->addHours(20)]);
        $this->artisan('access:remind');
        Notification::assertSentTo($user, AccessGrantEnding::class, fn ($n) => $n->stage === '1d');

        $grant->update(['ends_at' => now()->subHour()]);
        $this->artisan('access:remind');
        Notification::assertSentTo($user, AccessGrantEnding::class, fn ($n) => $n->stage === 'ended');
        Notification::assertSentToTimes($user, AccessGrantEnding::class, 3);
    }

    public function test_paying_members_are_not_reminded(): void
    {
        Notification::fake();
        $user = $this->member();
        $user->subscriptions()->create([
            'type' => 'default', 'stripe_id' => 'sub_test_paid', 'stripe_status' => 'active',
            'stripe_price' => 'price_test_monthly', 'quantity' => 1,
        ]);
        $this->grant($user, now()->addDays(3));

        $this->artisan('access:remind');

        Notification::assertNotSentTo($user, AccessGrantEnding::class);
    }
}
