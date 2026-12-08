<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemePreferenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_switch_to_dark_mode_and_it_is_remembered(): void
    {
        $user = User::factory()->create(['role_id' => 2, 'health' => true]);

        $this->actingAs($user)->postJson(route('dashboard.theme'), ['theme' => 'dark'])
            ->assertOk()->assertJson(['theme' => 'dark']);

        $this->assertSame('dark', $user->fresh()->themePreference());

        $this->actingAs($user)->postJson(route('dashboard.theme'), ['theme' => 'neon'])
            ->assertStatus(422);
    }
}
