<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** Every admin page without a record parameter opens for an admin. */
class AdminPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_open(): void
    {
        Plan::create([
            'name' => 'Plan mensuel', 'slug' => 'plan-mensuel', 'stripe_name' => 'default',
            'stripe_id' => 'price_test_monthly', 'price' => 14.90, 'Abbreviation' => 'mois',
        ]);
        $admin = User::factory()->create(['role_id' => 1, 'health' => true]);

        $uris = collect(Route::getRoutes())
            ->filter(fn ($r) => in_array('GET', $r->methods()) && str_starts_with($r->uri(), 'admin')
                && ! str_contains($r->uri(), '{') && ! str_contains($r->uri(), 'logout'))
            ->map(fn ($r) => '/'.$r->uri())
            ->values();

        $failures = [];
        foreach ($uris as $uri) {
            $status = $this->actingAs($admin)->get($uri)->status();
            if ($status >= 400) {
                $failures[] = "$uri → $status";
            }
        }

        $this->assertSame([], $failures);
        $this->assertGreaterThan(5, $uris->count());
    }
}
