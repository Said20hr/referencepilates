<?php

namespace Tests\Feature;

use App\Filament\Resources\ShortVideos\ShortVideoResource;
use App\Models\Plan;
use App\Models\Post;
use App\Models\ShortVideo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentToolsTest extends TestCase
{
    use RefreshDatabase;

    private function member(): User
    {
        $plan = Plan::firstOrCreate(['slug' => 'plan-mensuel'], ['name' => 'Plan mensuel', 'stripe_name' => 'default', 'stripe_id' => 'price_test_monthly', 'price' => 14.90, 'Abbreviation' => 'mois']);
        $user = User::factory()->create(['role_id' => 2, 'health' => true]);
        $user->subscriptions()->create(['type' => 'default', 'stripe_id' => 'sub_'.$user->id, 'stripe_status' => 'active', 'stripe_price' => $plan->stripe_id, 'quantity' => 1]);

        return $user;
    }

    public function test_faq_page_lists_real_questions(): void
    {
        $this->actingAs($this->member())
            ->get('/mon-espace/faq')
            ->assertOk()
            ->assertSee('Comment résilier mon abonnement ?')
            ->assertDontSee('Lorem ipsum');
        $this->get('/mon-espace/help')->assertRedirectContains('/mon-espace/faq');
    }

    public function test_price_comes_from_the_plan(): void
    {
        Plan::create(['name' => 'Plan', 'slug' => 'plan', 'stripe_name' => 'default', 'stripe_id' => 'price_x', 'price' => 19.90, 'Abbreviation' => 'mois']);

        $this->get('/')->assertOk()->assertSee('19,90');
        $this->get('/qui-sommes-nous')->assertOk()->assertSee('19,90')->assertDontSee('14,90');
    }

    public function test_members_only_see_published_articles(): void
    {
        $base = ['author_id' => 1, 'body' => '<p>Texte</p>', 'featured' => 0];
        Post::forceCreate($base + ['title' => 'Article publié', 'slug' => 'publie', 'status' => 'PUBLISHED']);
        $draft = Post::forceCreate($base + ['title' => 'Brouillon secret', 'slug' => 'brouillon', 'status' => 'DRAFT']);
        $member = $this->member();

        $this->actingAs($member)->get('/mon-espace/blogs')->assertOk()->assertSee('Article publié')->assertDontSee('Brouillon secret');
        $this->actingAs($member)->get('/mon-espace/read/'.$draft->id)->assertNotFound();
    }

    public function test_free_extracts_cannot_be_created_or_deleted_from_admin(): void
    {
        $clip = ShortVideo::forceCreate(['category_id' => 1, 'video' => 'short-videos/a.mp4', 'thumbnail' => 'short-videos/a.jpg', 'available' => 1, 'son' => 1]);

        $this->assertFalse(ShortVideoResource::canCreate());
        $this->assertFalse(ShortVideoResource::canDelete($clip));
        $this->assertFalse(ShortVideoResource::canDeleteAny());
    }
}
