<?php

namespace Tests\Feature;

use App\Models\AccountLogin;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Notifications\AdminAlert;
use App\Notifications\MemberEmail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MemberEmailsTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $member;
    private Plan $plan;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();

        $this->plan = Plan::create([
            'name' => 'Plan mensuel', 'slug' => 'plan-mensuel', 'stripe_name' => 'default',
            'stripe_id' => 'price_test_monthly', 'price' => 14.90, 'Abbreviation' => 'mois',
        ]);
        $this->admin  = User::factory()->create(['role_id' => 1, 'health' => true]);
        $this->member = User::factory()->create(['role_id' => 2, 'health' => true, 'stripe_id' => 'cus_emails', 'password' => bcrypt('old-password-1')]);
    }

    private function sentToMember(string $type): void
    {
        Notification::assertSentTo($this->member, MemberEmail::class, fn ($n) => $n->type === $type);
    }

    private function sentToAdmin(string $type): void
    {
        Notification::assertSentTo($this->admin, AdminAlert::class, fn ($n) => $n->type === $type);
    }

    public function test_new_members_get_a_welcome_and_admins_are_told(): void
    {
        event(new Registered($this->member));

        $this->sentToMember(MemberEmail::WELCOME);
        $this->sentToAdmin(AdminAlert::NEW_MEMBER);
    }

    public function test_payment_emails_from_stripe(): void
    {
        $this->postJson('/stripe/webhook', ['type' => 'invoice.payment_succeeded', 'data' => ['object' => [
            'id' => 'in_ok', 'customer' => 'cus_emails', 'amount_paid' => 700,
            'lines' => ['data' => [['price' => ['id' => 'price_test_monthly'], 'period' => ['end' => now()->addMonth()->timestamp]]]],
            'discount' => ['end' => now()->addMonth()->subDay()->timestamp],
        ]]])->assertOk();

        $this->sentToMember(MemberEmail::RECEIPT);
        $this->sentToMember(MemberEmail::PROMO_ENDING);

        $this->postJson('/stripe/webhook', ['type' => 'invoice.payment_failed', 'data' => ['object' => [
            'id' => 'in_ko', 'customer' => 'cus_emails', 'amount_due' => 1490,
        ]]])->assertOk();

        $this->sentToMember(MemberEmail::PAYMENT_FAILED);
        $this->sentToAdmin(AdminAlert::PAYMENT_FAILED);
    }

    public function test_trial_ending_email(): void
    {
        $this->postJson('/stripe/webhook', ['type' => 'customer.subscription.trial_will_end', 'data' => ['object' => [
            'id' => 'sub_1', 'customer' => 'cus_emails', 'trial_end' => now()->addDays(3)->timestamp,
        ]]])->assertOk();

        Notification::assertSentTo($this->member, MemberEmail::class,
            fn ($n) => $n->type === MemberEmail::TRIAL_ENDING && $n->data['amount'] === '14,90 €');
    }

    public function test_password_change_is_confirmed_by_email(): void
    {
        $this->actingAs($this->member)->put('/user/password', [
            'current_password' => 'old-password-1',
            'password' => 'new-password-2', 'password_confirmation' => 'new-password-2',
        ]);

        $this->sentToMember(MemberEmail::PASSWORD_CHANGED);
    }

    public function test_login_from_a_new_device_is_reported(): void
    {
        AccountLogin::create(['user_id' => $this->member->id, 'device' => 'Safari · iPhone', 'ip' => '1.1.1.1']);

        $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0) Chrome/120.0 Safari/537.36')
            ->post('/login', ['email' => $this->member->email, 'password' => 'old-password-1']);

        Notification::assertSentTo($this->member, MemberEmail::class,
            fn ($n) => $n->type === MemberEmail::NEW_DEVICE && $n->data['device'] === 'Chrome · Windows');
    }

    public function test_expiring_card_reminder_goes_out_once(): void
    {
        $this->member->subscriptions()->create([
            'type' => 'default', 'stripe_id' => 'sub_card', 'stripe_status' => 'active',
            'stripe_price' => 'price_test_monthly', 'quantity' => 1,
        ]);
        Payment::create([
            'user_id' => $this->member->id, 'plan_id' => $this->plan->id, 'transaction_id' => 'in_card',
            'brand' => 'Visa', 'last4' => 4242, 'exp_month' => (int) now()->addMonthNoOverflow()->format('n'),
            'exp_year' => (int) now()->addMonthNoOverflow()->format('Y'), 'amount' => 14.90, 'status' => true, 'payment_method' => 'pm_test',
        ]);

        $this->artisan('cards:remind')->assertSuccessful();
        $this->artisan('cards:remind')->assertSuccessful();

        Notification::assertSentToTimes($this->member, MemberEmail::class, 1);
    }

    public function test_every_member_email_renders(): void
    {
        $data = ['amount' => '14,90 €', 'date' => '01/01/2027', 'card' => 'Visa •••• 4242', 'next' => '01/02/2027',
            'receipt_url' => 'https://example.test/r', 'expires' => '02/2027', 'device' => 'Chrome · Mac'];

        foreach ((new \ReflectionClass(MemberEmail::class))->getConstants() as $type) {
            $html = (string) (new MemberEmail($type, $data))->toMail($this->member)->render();
            $this->assertStringContainsString('Bonjour', $html, $type);
        }

        foreach ((new \ReflectionClass(AdminAlert::class))->getConstants() as $type) {
            (new AdminAlert($type, $this->member, ['amount' => '14,90 €']))->toMail($this->admin)->render();
        }
    }
}
