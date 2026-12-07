<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\UserVideo;
use App\Models\Video;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminVideoStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_video_list_and_per_video_statistics(): void
    {
        $admin = User::factory()->create(['role_id' => 1, 'health' => true]);
        $columns = array_flip(DB::getSchemaBuilder()->getColumnListing('videos'));
        $id = DB::table('videos')->insertGetId(array_intersect_key([
            'title' => 'Séance stats', 'slug' => 'seance-stats', 'vimeo_link' => '987654',
            'duration' => '20:00', 'available' => 1, 'image' => 'videos/x.jpg',
            'created_at' => now(), 'updated_at' => now(),
        ], $columns));

        $fan = User::factory()->create(['role_id' => 2, 'name' => 'Juliette Membre']);
        UserVideo::create(['user_id' => $fan->id, 'video_id' => $id, 'seen' => 1, 'completed' => 1, 'progress' => 100]);
        $other = User::factory()->create(['role_id' => 2]);
        UserVideo::create(['user_id' => $other->id, 'video_id' => $id, 'seen' => 0, 'progress' => 40]);

        $this->actingAs($admin)->get('/admin/videos')->assertOk()->assertSee('Séance stats');

        $this->actingAs($admin)->get("/admin/videos/{$id}/stats")
            ->assertOk()
            ->assertSee('Juliette Membre')
            ->assertSee('50 % des membres');
    }
}
