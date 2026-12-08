<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSwitchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_admin_button_in_member_area(): void
    {
        $admin = User::factory()->create(['role_id' => 1, 'health' => true]);

        $this->actingAs($admin)->get('/mon-espace/faq')->assertOk()->assertSee('Espace admin');
    }

    public function test_member_does_not_see_admin_button(): void
    {
        $member = User::factory()->create(['role_id' => 2, 'health' => true, 'vip' => 30]);

        $this->actingAs($member)->get('/mon-espace/faq')->assertOk()->assertDontSee('Espace admin');
    }

    public function test_admin_area_links_back_to_member_area(): void
    {
        $admin = User::factory()->create(['role_id' => 1, 'health' => true]);

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Espace client');
    }
}
