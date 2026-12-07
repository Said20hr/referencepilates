<?php

namespace Tests\Feature;

use App\Models\AccountLogin;
use App\Models\User;
use App\Notifications\AccountSharingSuspected;
use App\Services\AccountSharing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SingleDeviceTest extends TestCase
{
    use RefreshDatabase;

    private function member(): User
    {
        return User::factory()->create(['role_id' => 2, 'health' => true, 'password' => bcrypt('secret-pass')]);
    }

    public function test_logging_in_records_the_device_and_sets_a_token(): void
    {
        $user = $this->member();

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass'])->assertRedirect();

        $this->assertNotNull($user->fresh()->device_token);
        $this->assertSame(1, AccountLogin::where('user_id', $user->id)->count());
        $this->assertSame($user->fresh()->device_token, session(AccountSharing::SESSION_KEY));
    }

    public function test_an_older_device_is_signed_out_when_the_account_is_opened_elsewhere(): void
    {
        $user = $this->member();
        $user->forceFill(['device_token' => 'token-of-the-new-device'])->save();

        $this->actingAs($user)
            ->withSession([AccountSharing::SESSION_KEY => 'token-of-the-old-device'])
            ->get('/mon-espace/billing')
            ->assertRedirect(route('login'))
            ->assertSessionHas('status')
            ->assertSessionMissing('login_web_'.sha1(\Illuminate\Auth\SessionGuard::class));
    }

    public function test_the_current_device_stays_signed_in(): void
    {
        $user = $this->member();
        $user->forceFill(['device_token' => 'same-token'])->save();

        $response = $this->actingAs($user)
            ->withSession([AccountSharing::SESSION_KEY => 'same-token'])
            ->get('/mon-espace/billing');

        $this->assertNotEquals(route('login'), $response->headers->get('Location'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admins_are_never_limited(): void
    {
        $admin = User::factory()->create(['role_id' => 1, 'health' => true]);
        $admin->forceFill(['device_token' => 'a'])->save();

        $this->actingAs($admin)->withSession([AccountSharing::SESSION_KEY => 'b'])->get('/mon-espace/billing');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admins_are_alerted_once_when_an_account_keeps_switching_networks(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role_id' => 1, 'health' => true]);
        $user = $this->member();

        foreach (['1.1.1.1', '2.2.2.2', '1.1.1.1', '2.2.2.2'] as $i => $ip) {
            AccountLogin::create(['user_id' => $user->id, 'ip' => $ip, 'replaced_other_device' => $i > 0]);
        }

        app(AccountSharing::class)->alertIfShared($user);
        app(AccountSharing::class)->alertIfShared($user->fresh());

        Notification::assertSentToTimes($admin, AccountSharingSuspected::class, 1);
        $this->assertNotNull($user->fresh()->sharing_alerted_at);
    }
}
