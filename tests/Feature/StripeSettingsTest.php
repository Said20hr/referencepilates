<?php

namespace Tests\Feature;

use App\Filament\Pages\ManageStripe;
use App\Models\User;
use App\Settings\StripeSettings;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class StripeSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create(['role_id' => 1]);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        return $admin;
    }

    public function test_env_keys_are_used_when_nothing_is_saved(): void
    {
        config(['cashier.key' => 'pk_test_envkey', 'cashier.secret' => 'sk_test_envsecret']);
        StripeSettings::apply();

        $this->assertSame('pk_test_envkey', config('cashier.key'));
        $this->assertSame('sk_test_envsecret', config('cashier.secret'));
    }

    public function test_saved_keys_replace_env_and_secrets_are_encrypted(): void
    {
        $s = app(StripeSettings::class);
        $s->publishable_key = 'pk_live_abc123';
        $s->secret_key = 'sk_live_secret999';
        $s->webhook_secret = 'whsec_hook777';
        $s->save();

        StripeSettings::apply();
        $this->assertSame('pk_live_abc123', config('cashier.key'));
        $this->assertSame('sk_live_secret999', config('cashier.secret'));
        $this->assertSame('whsec_hook777', config('cashier.webhook.secret'));

        $raw = DB::table('site_settings')->where('group', 'stripe')->pluck('payload', 'name');
        $this->assertStringNotContainsString('sk_live_secret999', $raw['secret_key']);
        $this->assertStringNotContainsString('whsec_hook777', $raw['webhook_secret']);
    }

    public function test_admin_page_never_shows_secrets_and_blank_keeps_them(): void
    {
        $s = app(StripeSettings::class);
        $s->publishable_key = 'pk_live_abc123';
        $s->secret_key = 'sk_live_secret999';
        $s->webhook_secret = 'whsec_hook777';
        $s->save();

        $this->actingAs($this->admin());

        Livewire::test(ManageStripe::class)
            ->assertSet('data.secret_key', null)
            ->assertSet('data.webhook_secret', null)
            ->assertDontSee('sk_live_secret999')
            ->set('data.publishable_key', 'pk_live_new456')
            ->call('save')
            ->assertHasNoErrors();

        $fresh = app(StripeSettings::class)->refresh();
        $this->assertSame('pk_live_new456', $fresh->publishable_key);
        $this->assertSame('sk_live_secret999', $fresh->secret_key);
        $this->assertSame('whsec_hook777', $fresh->webhook_secret);
    }

    public function test_bad_keys_and_mixed_modes_are_refused(): void
    {
        config(['cashier.key' => 'pk_test_envkey', 'cashier.secret' => 'sk_test_envsecret']);
        $this->actingAs($this->admin());

        Livewire::test(ManageStripe::class)
            ->set('data.secret_key', 'not-a-key')
            ->call('save')
            ->assertHasErrors(['data.secret_key']);

        Livewire::test(ManageStripe::class)
            ->set('data.secret_key', 'sk_live_realkey')
            ->call('save')
            ->assertHasErrors(['data.secret_key']);

        $this->assertNull(app(StripeSettings::class)->refresh()->secret_key);
    }

    public function test_reset_goes_back_to_env(): void
    {
        $s = app(StripeSettings::class);
        $s->secret_key = 'sk_test_saved';
        $s->save();

        $this->actingAs($this->admin());
        Livewire::test(ManageStripe::class)->set('data.reset_to_env', true)->call('save')->assertHasNoErrors();

        $this->assertNull(app(StripeSettings::class)->refresh()->secret_key);
    }

    public function test_members_cannot_open_the_page(): void
    {
        $this->actingAs(User::factory()->create(['role_id' => 2]))
            ->get('/admin/parametres-stripe')
            ->assertForbidden();
    }
}
