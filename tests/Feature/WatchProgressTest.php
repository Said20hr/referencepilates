<?php

namespace Tests\Feature;

use App\Models\Plan;
use App\Models\User;
use App\Models\UserVideo;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class WatchProgressTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Video $video;

    protected function setUp(): void
    {
        parent::setUp();

        $plan = Plan::create([
            'name' => 'Plan mensuel', 'slug' => 'plan-mensuel', 'stripe_name' => 'default',
            'stripe_id' => 'price_test_monthly', 'price' => 14.90, 'Abbreviation' => 'mois',
        ]);

        $this->user = User::factory()->create([
            'role_id' => 2, 'health' => true, 'phone' => '06'.random_int(10000000, 99999999),
        ]);
        $this->user->subscriptions()->create([
            'type' => 'default', 'stripe_id' => 'sub_test_'.uniqid(), 'stripe_status' => 'active',
            'stripe_price' => $plan->stripe_id, 'quantity' => 1,
        ]);

        $columns = array_flip(DB::getSchemaBuilder()->getColumnListing('videos'));
        $id = DB::table('videos')->insertGetId(array_intersect_key([
            'title' => 'Séance test', 'slug' => 'seance-test', 'vimeo_link' => '123456',
            'duration' => '20:00', 'available' => 1, 'image' => 'videos/test.jpg',
            'created_at' => now(), 'updated_at' => now(),
        ], $columns));
        $this->video = Video::find($id);
    }

    public function test_progress_is_saved_and_video_is_marked_seen_near_the_end(): void
    {
        $url = route('dashboard.courses.progress', $this->video);

        $this->actingAs($this->user)->postJson($url, ['seconds' => 300, 'duration' => 1200])
            ->assertOk()->assertJson(['progress' => 25, 'seen' => false]);

        $watch = UserVideo::where('user_id', $this->user->id)->first();
        $this->assertSame('progress', $watch->state());
        $this->assertSame(300, (int) $watch->position);

        // Going back in the video never lowers the progress.
        $this->actingAs($this->user)->postJson($url, ['seconds' => 60, 'duration' => 1200])
            ->assertJson(['progress' => 25]);

        $this->actingAs($this->user)->postJson($url, ['seconds' => 1100, 'duration' => 1200])
            ->assertJson(['progress' => 100, 'seen' => true]);

        $this->assertSame(1, UserVideo::count());
        $this->assertSame('seen', UserVideo::first()->state());
    }

    public function test_opening_a_video_does_not_mark_it_seen(): void
    {
        $this->actingAs($this->user)->get(route('dashboard.courses.show', $this->video->vimeo_link));
        $this->actingAs($this->user)->get(route('dashboard.courses.show', $this->video->vimeo_link));

        $this->assertSame(1, UserVideo::count());
        $this->assertSame('new', UserVideo::first()->state());
    }

    public function test_guests_cannot_save_progress(): void
    {
        $this->postJson(route('dashboard.courses.progress', $this->video), ['seconds' => 10, 'duration' => 100])
            ->assertUnauthorized();
    }
}
