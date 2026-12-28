<?php

namespace Tests\Feature;

use App\Filament\Resources\Subscriptions\Pages\CreateSubscription;
use App\Filament\Resources\Subscriptions\Pages\EditSubscription;
use App\Filament\Resources\Subscriptions\Pages\ListSubscriptions;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Mail\StartFreeTrial;
use App\Mail\SubsCanceled;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\MemberEmail;
use App\Support\SubscriptionState;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Laravel\Jetstream\Http\Livewire\DeleteUserForm;
use Livewire\Livewire;
use Stripe\ApiRequestor;
use Tests\FakeStripe;
use Tests\TestCase;

/** A subscription from the first day to after the end, against a Stripe that lives in memory. */
class SubscriptionLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private FakeStripe $stripe;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
        Notification::fake();
        $this->freezeSecond();
        $this->stripe = FakeStripe::install();

        Plan::create(['name' => 'Plan', 'slug' => 'plan', 'stripe_name' => 'default', 'stripe_id' => 'price_1', 'price' => 14.99, 'Abbreviation' => 'mois']);
        $this->member = $this->user(['stripe_id' => 'cus_1']);
    }

    protected function tearDown(): void
    {
        ApiRequestor::setHttpClient(null);
        parent::tearDown();
    }

    private function user(array $attributes = []): User
    {
        return User::factory()->create($attributes + [
            'role_id' => 2, 'phone' => '06'.random_int(10000000, 99999999), 'birth_date' => '1990-01-01', 'gender' => 'F', 'health' => true,
        ]);
    }

    /** The same subscription on the site and in Stripe. */
    private function subscription(array $local = [], array $remote = []): Subscription
    {
        $sub = Subscription::forceCreate($local + [
            'user_id' => $this->member->id, 'type' => 'default', 'stripe_id' => 'sub_1', 'stripe_status' => 'active',
            'stripe_price' => 'price_1', 'quantity' => 1, 'trial_ends_at' => null, 'ends_at' => null,
        ]);
        if (str_starts_with($sub->stripe_id, 'sub_')) {
            $this->stripe->subscription($sub->stripe_id, $remote + ['status' => $sub->stripe_status, 'trial_end' => $sub->trial_ends_at?->timestamp]);
        }

        return $sub;
    }

    private function canWatch(?User $user = null): bool
    {
        return $this->actingAs(($user ?? $this->member)->fresh())->get(route('dashboard.courses.index'))->isOk();
    }

    private function billing()
    {
        return $this->actingAs($this->member->fresh())->get(route('dashboard.billing.index'))->assertOk();
    }

    private function subscribe(array $data = [])
    {
        return $this->actingAs($this->member->fresh())->post(route('checkout.store'), $data + ['payment_method' => 'pm_1']);
    }

    private function webhook(string $type, array $object, array $previous = [], ?string $id = null): void
    {
        $this->postJson('/stripe/webhook', array_filter(['id' => $id, 'type' => $type, 'data' => array_filter([
            'object' => $object, 'previous_attributes' => $previous,
        ])]))->assertSuccessful();
    }

    private function emails(string $type): int
    {
        return Notification::sent($this->member, MemberEmail::class, fn ($n) => $n->type === $type)->count();
    }

    // ── Sign-up and trial ─────────────────────────────────────────────

    public function test_a_first_subscription_starts_with_a_trial(): void
    {
        $this->actingAs($this->member)->get(route('checkout.index'))->assertOk()->assertSee('Démarrer mon essai gratuit');
        $this->subscribe()->assertRedirect(route('thank.you'));

        $sub = $this->member->subscriptions()->sole();
        $this->assertSame(SubscriptionState::TRIAL, SubscriptionState::of($sub));
        $this->assertTrue($sub->trial_ends_at->isSameDay(now()->addDays(14)));
        $this->assertEquals(1, $this->member->fresh()->trial_used);
        $this->assertTrue($this->canWatch());
        Mail::assertQueued(StartFreeTrial::class);
        $this->billing()->assertSee('Essai gratuit en cours')->assertSee('id="open-cancel-modal"', false);
    }

    public function test_a_second_subscription_is_never_created_while_one_is_open(): void
    {
        $sub = $this->subscription();
        foreach (['active', 'trialing', 'past_due', 'unpaid'] as $status) {
            $sub->update(['stripe_status' => $status]);
            $this->subscribe()->assertRedirect();
            $this->actingAs($this->member->fresh())->get(route('checkout.index'))->assertOk()->assertDontSee('payment-form');
        }
        $sub->update(['stripe_status' => 'active', 'ends_at' => now()->addDays(10)]);
        $this->subscribe()->assertRedirect(route('dashboard.billing.index'));

        $this->assertFalse($this->stripe->called('POST subscriptions'));
        $this->assertSame(1, $this->member->subscriptions()->count());
    }

    public function test_a_double_click_at_checkout_creates_one_subscription(): void
    {
        $lock = Cache::lock('checkout_'.$this->member->id, 60);
        $lock->get();
        $this->subscribe()->assertRedirect(route('dashboard.billing.index'));
        $this->assertFalse($this->stripe->called('POST subscriptions'));

        $lock->release();
        $this->subscribe()->assertRedirect(route('thank.you'));
        $this->subscribe()->assertRedirect(route('dashboard.courses.index'));
        $this->assertCount(1, array_keys($this->stripe->calls, 'POST subscriptions'));
    }

    public function test_an_unconfirmed_first_payment_is_closed_before_starting_again(): void
    {
        $this->member->forceFill(['trial_used' => 1])->save();
        $this->subscription(['stripe_status' => 'incomplete']);
        $this->assertFalse($this->canWatch());
        $this->billing()->assertSee('Aucun abonnement actif');

        $this->subscribe()->assertRedirect(route('thank.you'));
        $this->assertTrue($this->stripe->called('DELETE subscriptions/sub_1'));

        $this->webhook('customer.subscription.deleted', $this->stripe->subscriptions['sub_1']);
        $this->assertSame(0, $this->emails(MemberEmail::SUBSCRIPTION_ENDED));
        $this->assertTrue($this->canWatch());
    }

    public function test_a_payment_confirmed_with_the_bank_opens_access_without_a_webhook(): void
    {
        $this->subscription(['stripe_status' => 'incomplete'], ['status' => 'active']);

        $this->billing()->assertSee('Actif');
        $this->assertTrue($this->canWatch());
        $this->subscribe()->assertRedirect(route('dashboard.courses.index'));
    }

    public function test_the_checkout_page_survives_a_stripe_outage(): void
    {
        $this->stripe->offline = true;
        $this->actingAs($this->member)->get(route('checkout.index'))->assertRedirect(route('dashboard.billing.index'));
        $this->billing();
    }

    // ── End of the trial, renewals, late payments ─────────────────────

    public function test_trial_reminder_is_not_sent_after_cancelling(): void
    {
        $trialEnd = now()->addDays(3)->timestamp;
        $this->webhook('customer.subscription.trial_will_end', ['id' => 'sub_1', 'customer' => 'cus_1', 'trial_end' => $trialEnd, 'cancel_at_period_end' => true]);
        $this->assertSame(0, $this->emails(MemberEmail::TRIAL_ENDING));

        $this->webhook('customer.subscription.trial_will_end', ['id' => 'sub_1', 'customer' => 'cus_1', 'trial_end' => $trialEnd,
            'discount' => ['coupon' => ['amount_off' => 799]]]);
        Notification::assertSentTo($this->member, MemberEmail::class, fn ($n) => $n->type === MemberEmail::TRIAL_ENDING && $n->data['amount'] === '7,00 €');
    }

    public function test_a_paid_trial_goes_on_and_an_unpaid_one_closes(): void
    {
        $sub = $this->subscription(['stripe_status' => 'trialing', 'trial_ends_at' => now()->subHour()]);
        $remote = fn ($status) => ['status' => $status] + $this->stripe->subscriptions['sub_1'];

        $this->webhook('customer.subscription.updated', $remote('active'), ['status' => 'trialing']);
        $this->assertTrue($this->canWatch());
        $this->assertSame(1, $this->emails(MemberEmail::TRIAL_CONVERTED));

        $this->webhook('customer.subscription.deleted', $remote('canceled'));
        $this->assertFalse($this->canWatch());
        $this->assertSame(SubscriptionState::CANCELED, SubscriptionState::of($sub->fresh()));
        $this->assertSame(1, $this->emails(MemberEmail::SUBSCRIPTION_ENDED));
    }

    public function test_a_member_whose_trial_ended_unnoticed_can_cancel(): void
    {
        // The site still says "trialing" long after the end, Stripe has been charging.
        $sub = $this->subscription(['stripe_status' => 'trialing', 'trial_ends_at' => now()->subMonths(3)]);
        $this->stripe->answers['GET subscriptions/sub_1'] = 500;
        $this->billing()->assertSee('id="open-cancel-modal"', false)->assertDontSee('Votre abonnement a expiré');

        unset($this->stripe->answers['GET subscriptions/sub_1']);
        $this->stripe->subscriptions['sub_1']['status'] = 'active';
        $this->billing()->assertSee('id="open-cancel-modal"', false);
        $this->assertSame('active', $sub->fresh()->stripe_status);
    }

    public function test_the_billing_page_closes_a_trial_stripe_has_ended(): void
    {
        $this->subscription(['stripe_status' => 'trialing', 'trial_ends_at' => now()->subMonth()], ['status' => 'canceled', 'ended_at' => now()->subMonth()->timestamp]);

        $this->billing()->assertSee('Votre abonnement a expiré');
        $this->assertFalse($this->canWatch());
    }

    public function test_the_next_charge_shows_the_promo_price(): void
    {
        $this->subscription();
        $this->stripe->answers['GET invoices/upcoming'] = ['object' => 'invoice', 'amount_due' => 700, 'next_payment_attempt' => now()->addDays(12)->timestamp];

        $this->billing()->assertSee('7,00 €')->assertSee(now()->addDays(12)->format('d/m/Y'));
    }

    public function test_the_member_is_told_when_the_promo_price_ends(): void
    {
        $invoice = fn ($id, $discountEnd) => ['id' => $id, 'customer' => 'cus_1', 'amount_paid' => 700,
            'lines' => ['data' => [['price' => ['id' => 'price_1'], 'period' => ['end' => now()->addMonth()->timestamp]]]],
            'discount' => ['end' => $discountEnd]];

        $this->webhook('invoice.payment_succeeded', $invoice('in_1', now()->addMonths(2)->timestamp));
        $this->assertSame(0, $this->emails(MemberEmail::PROMO_ENDING));
        $this->webhook('invoice.payment_succeeded', $invoice('in_2', now()->addMonth()->timestamp));
        $this->assertSame(1, $this->emails(MemberEmail::PROMO_ENDING));
        $this->assertSame(2, $this->emails(MemberEmail::RECEIPT));
    }

    public function test_a_late_payer_keeps_access_until_stripe_gives_up(): void
    {
        $sub = $this->subscription(['stripe_status' => 'past_due']);
        $this->assertTrue($this->canWatch());
        $this->billing()->assertSee('Paiement en échec')->assertSee('id="open-cancel-modal"', false)->assertSee('pour garder', false);

        $sub->update(['stripe_status' => 'unpaid']);
        $this->assertFalse($this->canWatch());
        $this->billing()->assertSee('Impayé')->assertSee('id="open-cancel-modal"', false)->assertSee('pour rétablir', false);
    }

    public function test_a_late_payer_who_cancels_is_stopped_at_once(): void
    {
        $sub = $this->subscription(['stripe_status' => 'past_due']);

        $this->actingAs($this->member)->delete(route('dashboard.cancel', $sub->id))->assertSessionHas('success');

        $this->assertTrue($this->stripe->called('DELETE subscriptions/sub_1'));
        $this->assertSame('canceled', $sub->fresh()->stripe_status);
        $this->assertFalse($this->canWatch());
    }

    public function test_a_new_card_pays_the_late_invoice(): void
    {
        $sub = $this->subscription(['stripe_status' => 'past_due']);
        $this->stripe->answers['GET invoices'] = ['object' => 'list', 'has_more' => false, 'data' => [['id' => 'in_9', 'object' => 'invoice', 'status' => 'open', 'total' => 1499, 'amount_due' => 1499, 'currency' => 'eur', 'customer' => 'cus_1']]];
        $this->stripe->answers['POST invoices/in_9/pay'] = 402;
        $update = fn () => $this->actingAs($this->member->fresh())->put(route('dashboard.billing.update', 1), ['payment_method' => 'pm_1']);

        $this->billing();
        $this->assertDatabaseHas('payments', ['transaction_id' => 'in_9', 'status' => false]);
        $update()->assertSessionHasErrors('payment');
        $this->assertSame('past_due', $sub->fresh()->stripe_status);

        $this->stripe->answers['POST invoices/in_9/pay'] = function () {
            $this->stripe->subscriptions['sub_1']['status'] = 'active';

            return ['id' => 'in_9', 'object' => 'invoice', 'status' => 'paid'];
        };
        $update()->assertSessionHas('success')->assertSessionHasNoErrors();
        $this->assertSame('active', $sub->fresh()->stripe_status);
    }

    public function test_a_payment_first_seen_unpaid_is_marked_paid_with_a_receipt(): void
    {
        Payment::create(['user_id' => $this->member->id, 'transaction_id' => 'in_3', 'brand' => '—', 'last4' => 0, 'exp_month' => 0, 'exp_year' => 0, 'amount' => 14.99, 'status' => false, 'payment_method' => '—']);

        $this->webhook('invoice.payment_succeeded', ['id' => 'in_3', 'customer' => 'cus_1', 'amount_paid' => 1499]);

        $this->assertTrue((bool) Payment::where('transaction_id', 'in_3')->sole()->status);
        $this->assertSame(1, $this->emails(MemberEmail::RECEIPT));
    }

    public function test_a_refused_first_payment_does_not_promise_a_retry(): void
    {
        $this->webhook('invoice.payment_failed', ['id' => 'in_4', 'customer' => 'cus_1', 'amount_due' => 1499, 'billing_reason' => 'subscription_create']);
        $this->assertSame(0, $this->emails(MemberEmail::PAYMENT_FAILED));

        $this->webhook('invoice.payment_failed', ['id' => 'in_5', 'customer' => 'cus_1', 'amount_due' => 1499, 'billing_reason' => 'subscription_cycle']);
        $this->assertSame(1, $this->emails(MemberEmail::PAYMENT_FAILED));
    }

    // ── Cancel, resume, end, coming back ──────────────────────────────

    public function test_cancel_then_resume_during_the_paid_period(): void
    {
        $sub = $this->subscription();
        $this->stripe->answers['GET invoices/upcoming'] = ['object' => 'invoice', 'amount_due' => 1499, 'next_payment_attempt' => now()->addDays(20)->timestamp];
        $this->billing()->assertSee('Auto-renouvelé');

        $this->actingAs($this->member)->delete(route('dashboard.cancel', $sub->id))->assertSessionHas('success');
        $this->assertTrue($sub->fresh()->ends_at->isSameDay(now()->addDays(20)));
        $this->assertTrue($this->canWatch());
        Mail::assertSent(SubsCanceled::class, fn ($mail) => str_contains($mail->render(), now()->addDays(20)->format('d/m/Y')));
        // Twenty days before the end, not only during the last three.
        $this->billing()->assertSee('Résiliée')->assertSee('id="open-resume-modal"', false)->assertDontSee('Auto-renouvelé')->assertDontSee('Prochain prélèvement');

        $this->actingAs($this->member)->put(route('dashboard.resume', $sub->id))->assertSessionHas('success');
        $this->assertNull($sub->fresh()->ends_at);
        $this->assertSame(1, $this->emails(MemberEmail::SUBSCRIPTION_RESUMED));
        $this->billing()->assertSee('Auto-renouvelé')->assertSee('id="open-cancel-modal"', false);
    }

    public function test_cancelling_during_the_trial_keeps_the_trial_and_shows_it(): void
    {
        $sub = $this->subscription(['stripe_status' => 'trialing', 'trial_ends_at' => now()->addDays(9)]);

        $this->actingAs($this->member)->delete(route('dashboard.cancel', $sub->id))->assertSessionHas('success');

        $this->assertTrue($sub->fresh()->ends_at->isSameDay(now()->addDays(9)));
        $this->assertTrue($this->canWatch());
        $this->billing()->assertSee('id="open-resume-modal"', false)->assertDontSee('Votre premier prélèvement');

        $this->travel(11)->days();
        $this->assertFalse($this->canWatch());
        $this->billing()->assertSee('Votre abonnement a expiré');
    }

    public function test_cancelling_one_that_stripe_already_ended(): void
    {
        $sub = $this->subscription([], ['status' => 'canceled', 'ended_at' => now()->subDay()->timestamp]);

        $this->actingAs($this->member)->delete(route('dashboard.cancel', $sub->id))->assertSessionHas('success');
        $this->assertSame('canceled', $sub->fresh()->stripe_status);
    }

    public function test_a_cancel_that_stripe_does_not_confirm_is_reported(): void
    {
        $sub = $this->subscription();
        $this->stripe->offline = true;

        $this->actingAs($this->member)->delete(route('dashboard.cancel', $sub->id))->assertSessionHasErrors('error');
        $this->assertNull($sub->fresh()->ends_at);
        Mail::assertNothingSent();
    }

    public function test_a_member_who_comes_back_pays_without_a_second_trial(): void
    {
        $this->subscription(['stripe_status' => 'canceled', 'trial_ends_at' => now()->subMonths(5), 'ends_at' => now()->subMonth()]);
        $this->assertFalse($this->canWatch());
        $this->actingAs($this->member)->get(route('checkout.index'))->assertOk()->assertSee('Me réabonner')->assertDontSee('14 jours');

        $this->subscribe()->assertRedirect(route('thank.you'));
        $this->assertArrayNotHasKey('trial_end', array_filter($this->stripe->lastParams['POST subscriptions']));
        $this->get(route('thank.you'))->assertOk()->assertDontSee('14 jours');
        Mail::assertNotQueued(StartFreeTrial::class);
        $this->assertTrue($this->canWatch());
        $this->billing()->assertSee('Actif')->assertDontSee('Votre abonnement a expiré');

        $this->webhook('customer.subscription.updated', $this->stripe->subscriptions['sub_new'], ['status' => 'incomplete']);
        $this->assertSame(1, $this->emails(MemberEmail::SUBSCRIPTION_STARTED));
    }

    // ── Webhook ───────────────────────────────────────────────────────

    public function test_the_same_event_is_handled_once(): void
    {
        $this->subscription();
        foreach ([1, 2] as $try) {
            $this->webhook('customer.subscription.deleted', $this->stripe->subscriptions['sub_1'], [], 'evt_1');
        }
        $this->assertSame(1, $this->emails(MemberEmail::SUBSCRIPTION_ENDED));
    }

    public function test_an_expired_first_payment_does_not_break_the_webhook(): void
    {
        $this->subscription(['stripe_status' => 'incomplete']);
        $this->webhook('customer.subscription.updated', ['status' => 'incomplete_expired'] + $this->stripe->subscriptions['sub_1'], ['status' => 'incomplete']);
        $this->assertSame(0, $this->member->subscriptions()->count());
    }

    public function test_unsigned_events_are_refused_outside_tests(): void
    {
        $sub = $this->subscription();
        config(['cashier.webhook.secret' => null]);
        $this->app['env'] = 'production';

        $this->postJson('/stripe/webhook', ['type' => 'customer.subscription.deleted', 'data' => ['object' => $this->stripe->subscriptions['sub_1']]])->assertForbidden();
        $this->app['env'] = 'testing';
        $this->assertSame('active', $sub->fresh()->stripe_status);
    }

    // ── Account deletion ──────────────────────────────────────────────

    public function test_deleting_an_account_stops_every_charge(): void
    {
        $this->subscription();
        $this->stripe->subscription('sub_unknown_to_the_site');

        Livewire::actingAs($this->member)->test(DeleteUserForm::class)->set('password', 'password')->call('deleteUser')->assertHasNoErrors();

        $this->assertNull($this->member->fresh());
        $this->assertSame(['canceled', 'canceled'], array_column($this->stripe->subscriptions, 'status'));
    }

    public function test_an_account_is_not_deleted_when_stripe_does_not_answer(): void
    {
        $sub = $this->subscription();
        $this->stripe->offline = true;

        Livewire::actingAs($this->member)->test(DeleteUserForm::class)->set('password', 'password')->call('deleteUser')->assertHasErrors('password');

        $this->assertNotNull($this->member->fresh());
        $this->assertSame('active', $sub->fresh()->stripe_status);
    }

    public function test_a_subscription_unknown_with_test_keys_is_not_taken_as_ended(): void
    {
        $this->subscription();
        $this->stripe->subscriptions = [];
        config(['cashier.secret' => 'sk_test_fake']);

        Livewire::actingAs($this->member)->test(DeleteUserForm::class)->set('password', 'password')->call('deleteUser')->assertHasErrors('password');
        $this->assertNotNull($this->member->fresh());
    }

    public function test_admin_deletes_accounts_only_once_stripe_agrees(): void
    {
        $admin = $this->user(['role_id' => 1]);
        $this->subscription();
        $this->stripe->offline = true;

        Livewire::actingAs($admin)->test(EditUser::class, ['record' => $this->member->id])->callAction('delete');
        Livewire::actingAs($admin)->test(ListUsers::class)->callTableBulkAction('delete', [$this->member]);
        $this->assertNotNull($this->member->fresh());

        $this->stripe->offline = false;
        Livewire::actingAs($admin)->test(ListUsers::class)->callTableBulkAction('delete', [$this->member]);
        $this->assertNull($this->member->fresh());
        $this->assertSame('canceled', $this->stripe->subscriptions['sub_1']['status']);
    }

    // ── Admin actions ─────────────────────────────────────────────────

    public function test_admin_extends_a_trial_in_stripe_or_not_at_all(): void
    {
        $admin = $this->user(['role_id' => 1]);
        $sub = $this->subscription(['stripe_status' => 'trialing', 'trial_ends_at' => $end = now()->addDays(4)]);
        $page = fn () => Livewire::actingAs($admin)->test(EditSubscription::class, ['record' => $sub->id]);

        $this->stripe->offline = true;
        $page()->callAction('extend_trial', ['days' => 10]);
        $this->assertTrue($sub->fresh()->trial_ends_at->equalTo($end));

        $this->stripe->offline = false;
        $page()->callAction('extend_trial', ['days' => 10]);
        $this->assertTrue($sub->fresh()->trial_ends_at->equalTo($end->copy()->addDays(10)));
        $this->assertSame($end->copy()->addDays(10)->timestamp, $this->stripe->subscriptions['sub_1']['trial_end']);
    }

    public function test_admin_edit_form_does_not_change_what_stripe_decides(): void
    {
        $admin = $this->user(['role_id' => 1]);
        $sub = $this->subscription();

        Livewire::actingAs($admin)->test(EditSubscription::class, ['record' => $sub->id])
            ->assertFormFieldIsHidden('ends_at')->assertFormFieldIsHidden('stripe_status')
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('active', $sub->fresh()->stripe_status);
    }

    public function test_admin_cancels_and_deletes_only_once_stripe_agrees(): void
    {
        $admin = $this->user(['role_id' => 1]);
        $sub = $this->subscription(['stripe_status' => 'past_due']);
        $list = fn () => Livewire::actingAs($admin)->test(ListSubscriptions::class);

        $this->stripe->offline = true;
        $list()->callTableAction('cancel_subscription', $sub);
        $list()->callTableAction('delete', $sub);
        $this->assertSame('past_due', $sub->fresh()?->stripe_status);

        $this->stripe->offline = false;
        $list()->callTableAction('cancel_subscription', $sub);
        $this->assertSame('canceled', $sub->fresh()->stripe_status);
        $this->assertSame('canceled', $this->stripe->subscriptions['sub_1']['status']);

        $other = $this->subscription(['stripe_id' => 'sub_2']);
        $list()->callTableAction('delete', $other);
        $this->assertNull($other->fresh());
        $this->assertSame('canceled', $this->stripe->subscriptions['sub_2']['status']);
    }

    public function test_admin_suspends_then_reactivates_and_reminds(): void
    {
        $admin = $this->user(['role_id' => 1]);
        $sub = $this->subscription();
        $list = fn () => Livewire::actingAs($admin)->test(ListSubscriptions::class);

        $list()->callTableAction('suspend_subscription', $sub);
        $this->assertSame(SubscriptionState::GRACE, SubscriptionState::of($sub->fresh()));
        $list()->callTableAction('send_reminder', $sub);
        $this->assertSame(1, $this->emails(MemberEmail::ACCESS_ENDING));

        $list()->callTableAction('resume_subscription', $sub);
        $this->assertSame(SubscriptionState::ACTIVE, SubscriptionState::of($sub->fresh()));
    }

    public function test_admin_gives_manual_access_that_ends(): void
    {
        $admin = $this->user(['role_id' => 1]);
        Livewire::actingAs($admin)->test(CreateSubscription::class)
            ->fillForm(['user_id' => $this->member->id, 'stripe_price' => 'price_1', 'subscription_type' => 'manual', 'ends_at' => now()->addDays(5)->toDateString()])
            ->call('create')->assertHasNoFormErrors();
        $this->assertTrue($this->canWatch());
        $this->billing()->assertSee('Accès offert')->assertDontSee('id="open-cancel-modal"', false);

        $this->travel(7)->days();
        $this->assertFalse($this->canWatch());
        $this->assertSame([], preg_grep('/^(POST|DELETE) subscriptions/', $this->stripe->calls));
    }

    public function test_admin_reactivates_an_ended_subscription_as_a_gift(): void
    {
        $admin = $this->user(['role_id' => 1]);
        // Ended on the site only: Stripe must stop before the row forgets its Stripe number.
        $sub = $this->subscription(['ends_at' => now()->subDays(3)]);
        $page = fn () => Livewire::actingAs($admin)->test(EditSubscription::class, ['record' => $sub->id])
            ->callAction('reactivate', ['reactivation_type' => 'manual', 'manual_days' => 30]);

        $this->stripe->offline = true;
        $page();
        $this->assertSame('sub_1', $sub->fresh()->stripe_id);

        $this->stripe->offline = false;
        $page();
        $this->assertSame('canceled', $this->stripe->subscriptions['sub_1']['status']);
        $this->assertSame(SubscriptionState::MANUAL, SubscriptionState::of($sub->fresh()));
        $this->assertTrue($this->canWatch());
    }

    public function test_an_old_manual_trial_without_end_date_stops_with_its_trial(): void
    {
        $this->subscription(['stripe_id' => 'manual_1', 'stripe_status' => 'trialing', 'trial_ends_at' => now()->addDays(2)]);
        $this->assertTrue($this->canWatch());
        $this->travel(4)->days();
        $this->assertFalse($this->canWatch());
    }

    public function test_admin_creates_an_automatic_subscription_only_once(): void
    {
        $admin = $this->user(['role_id' => 1]);
        $this->stripe->answers['GET customers/cus_1'] = ['id' => 'cus_1', 'object' => 'customer', 'invoice_settings' => ['default_payment_method' => [
            'id' => 'pm_1', 'object' => 'payment_method', 'type' => 'card', 'customer' => 'cus_1', 'card' => ['brand' => 'visa', 'last4' => '4242', 'exp_month' => 12, 'exp_year' => 2040],
        ]]];
        $page = Livewire::actingAs($admin)->test(CreateSubscription::class)
            ->fillForm(['user_id' => $this->member->id, 'stripe_price' => 'price_1', 'subscription_type' => 'automatic']);

        $page->call('create')->assertRedirect();
        $page->call('create');

        $this->assertCount(1, array_keys($this->stripe->calls, 'POST subscriptions'));
        $this->assertSame(1, $this->member->subscriptions()->count());
    }

    public function test_every_new_email_renders(): void
    {
        foreach ([MemberEmail::SUBSCRIPTION_STARTED => [], MemberEmail::ACCESS_ENDING => ['date' => '01/02/2027']] as $type => $data) {
            $this->assertStringContainsString('Mon abonnement', (string) (new MemberEmail($type, $data))->toMail($this->member)->render());
        }
    }
}
