<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageSite;
use App\Filament\Resources\Users\Tables\UsersTable;
use App\Models\AccessGrant;
use App\Models\User;
use App\Settings\WelcomeSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminClientsAndWelcomeTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role_id' => 1, 'health' => true]);
    }

    public function test_access_shows_grant_with_dates(): void
    {
        $user = User::factory()->create(['role_id' => 2]);
        AccessGrant::create(['user_id' => $user->id, 'starts_at' => now()->subDay(), 'ends_at' => now()->addMonth(), 'reason' => 'test']);

        $a = UsersTable::access($user->fresh());

        $this->assertSame('Accès offert', $a['label']);
        $this->assertNotNull($a['since']);
        $this->assertSame(now()->addMonth()->format('Y-m-d'), $a['until']->format('Y-m-d'));
    }

    public function test_access_shows_trial_and_non_subscriber(): void
    {
        $trial = User::factory()->create(['role_id' => 2]);
        $trial->subscriptions()->create([
            'type' => 'default', 'stripe_id' => 'sub_test_1', 'stripe_status' => 'trialing',
            'stripe_price' => 'price_x', 'quantity' => 1, 'trial_ends_at' => now()->addDays(10),
        ]);
        $this->assertSame('Essai gratuit', UsersTable::access($trial->fresh()->load('subscriptions'))['label']);

        $none = User::factory()->create(['role_id' => 2]);
        $this->assertSame('Non abonné', UsersTable::access($none)['label']);
    }

    public function test_clients_list_and_client_page_load(): void
    {
        $member = User::factory()->create(['role_id' => 2, 'firstName' => 'Lina', 'lastName' => 'Martin']);

        $this->actingAs($this->admin())->get('/admin/users')->assertOk()->assertSee('Lina Martin')->assertDontSee('Braintree');
        $this->actingAs($this->admin())->get('/admin/users/'.$member->id)->assertOk()
            ->assertSee('Abonnement et accès')->assertSee('Mon programme')->assertSee('Connexions');
    }

    public function test_settings_page_sends_test_email(): void
    {
        Mail::fake();
        $this->actingAs($this->admin())->get('/admin/parametres')->assertOk();

        $page = app(ManageSite::class);
        $page->sendTest('welcome', 'test@example.com');

        Mail::assertSent(\Illuminate\Mail\Mailable::class, fn ($m) => $m->hasTo('test@example.com'));
    }

    public function test_welcome_popup_shows_once_then_hides(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('welcome/guide.mp4', 'x');
        $settings = app(WelcomeSettings::class);
        $settings->video = 'welcome/guide.mp4';
        $settings->enabled = true;
        $settings->since = null;
        $settings->save();

        $member = User::factory()->create(['role_id' => 2, 'health' => true, 'vip' => 30]);
        $this->assertTrue(app(WelcomeSettings::class)->shouldShowTo($member));

        $this->actingAs($member)->post(route('dashboard.welcome.seen'))->assertSuccessful();
        $this->assertFalse(app(WelcomeSettings::class)->shouldShowTo($member->fresh()));
    }

    public function test_welcome_popup_hidden_when_video_deleted(): void
    {
        Storage::fake('public');
        $settings = app(WelcomeSettings::class);
        $settings->video = 'welcome/missing.mp4';
        $settings->save();

        $member = User::factory()->create(['role_id' => 2]);
        $this->assertFalse(app(WelcomeSettings::class)->shouldShowTo($member));
    }

    public function test_member_area_has_coach_chat_button(): void
    {
        $member = User::factory()->create(['role_id' => 2, 'health' => true, 'vip' => 30]);

        $this->actingAs($member)->get('/mon-espace/faq')->assertOk()->assertSee('Parler à un coach');
    }

    public function test_admin_login_and_forbidden_pages_are_french(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Espace administrateur');

        $member = User::factory()->create(['role_id' => 2]);
        $this->actingAs($member)->get('/admin')->assertForbidden()->assertSee('Cette page est réservée');
    }
}
