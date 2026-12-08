<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ShortVideo;
use App\Models\User;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicVideosPageTest extends TestCase
{
    use RefreshDatabase;

    private function seedCatalogue(): void
    {
        $top = Category::forceCreate(['name' => 'Pilates Tapis', 'slug' => 'tapis', 'order' => 1, 'description' => 'Tapis seul.']);
        $child = Category::forceCreate(['name' => 'Débutant', 'slug' => 'debutant', 'order' => 1, 'parent_id' => $top->id]);
        Category::forceCreate(['name' => 'Cachée', 'slug' => 'cachee', 'order' => 2, 'hidden' => 1]);

        Video::forceCreate(['category_id' => $child->id, 'title' => 'Séance du dos', 'slug' => 'dos', 'vimeo_link' => '111', 'available' => 1, 'duration' => '20:00']);
        Video::forceCreate(['category_id' => $top->id, 'title' => 'Séance brouillon', 'slug' => 'brouillon', 'vimeo_link' => '222', 'available' => 0]);
        ShortVideo::forceCreate(['category_id' => $top->id, 'video' => 'short-videos/demi roll up Cyrille 30s_1.mp4', 'thumbnail' => 'short-videos/x.jpg', 'available' => 1, 'son' => 1]);
    }

    public function test_guest_sees_free_extracts_without_locked_cards(): void
    {
        $this->seedCatalogue();

        $this->get('/videos')
            ->assertOk()
            ->assertSee('Pilates Tapis')
            ->assertSee('Demi roll up')
            ->assertSee('Avec Cyrille')
            ->assertDontSee('Réservé aux membres')  // no locked member cards for visitors
            ->assertSee('1 séance')                 // member videos still counted (child category included)
            ->assertSee('demi%20roll%20up', false) // file URL is encoded
            ->assertDontSee('Séance brouillon')    // unpublished video
            ->assertDontSee('Cachée');             // hidden category
    }

    public function test_page_reads_only(): void
    {
        $this->seedCatalogue();
        $before = [Video::count(), ShortVideo::count(), Category::count()];

        $this->get('/videos')->assertOk();

        $this->assertSame($before, [Video::count(), ShortVideo::count(), Category::count()]);
    }

    public function test_logged_in_user_without_subscription_sees_subscribe(): void
    {
        $this->seedCatalogue();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/videos')->assertOk()->assertSee("S'abonner maintenant");
    }

    public function test_home_page_plays_extracts_without_login(): void
    {
        $this->seedCatalogue();

        $this->get('/')
            ->assertOk()
            ->assertSee('data-open-clip', false)
            ->assertSee('demi%20roll%20up', false)
            ->assertSee('Demi roll up');
    }
}
