<?php

namespace Tests\Feature;

use App\Models\PlannedSession;
use App\Models\Plan;
use App\Models\User;
use App\Models\UserVideo;
use App\Models\Video;
use App\Notifications\PlannedSessionEmail;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PlannerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Video $video;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();

        $plan = Plan::create([
            'name' => 'Plan mensuel', 'slug' => 'plan-mensuel', 'stripe_name' => 'default',
            'stripe_id' => 'price_test_monthly', 'price' => 14.90, 'Abbreviation' => 'mois',
        ]);
        $this->user = User::factory()->create(['role_id' => 2, 'health' => true]);
        $this->user->subscriptions()->create([
            'type' => 'default', 'stripe_id' => 'sub_plan', 'stripe_status' => 'active',
            'stripe_price' => $plan->stripe_id, 'quantity' => 1,
        ]);
        $columns = array_flip(DB::getSchemaBuilder()->getColumnListing('videos'));
        $id = DB::table('videos')->insertGetId(array_intersect_key([
            'title' => 'Routine du matin', 'slug' => 'routine', 'vimeo_link' => '555111',
            'duration' => '15:00', 'available' => 1, 'image' => 'videos/r.jpg',
            'created_at' => now(), 'updated_at' => now(),
        ], $columns));
        $this->video = Video::find($id);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function at(string $parisTime): void
    {
        Carbon::setTestNow(Carbon::parse($parisTime, 'Europe/Paris')->utc());
    }

    public function test_member_plans_a_session_and_sees_the_planner(): void
    {
        $this->at('2027-03-01 10:00');

        $this->actingAs($this->user)->postJson(route('dashboard.calendar.store'), [
            'video' => $this->video->id, 'date' => '2027-03-03', 'time' => '18:30', 'reminder' => 15,
        ])->assertOk();

        $session = PlannedSession::first();
        $this->assertSame('18:30', substr($session->scheduled_at, 0, 5));
        $this->assertSame(15, $session->reminder_minutes);
        $this->assertSame(15, (int) $this->user->fresh()->preference('reminder_minutes'));

        $this->actingAs($this->user)->get(route('dashboard.calendar'))->assertOk()->assertSee('Mon programme');
    }

    public function test_morning_email_then_reminder_before_the_session(): void
    {
        $this->at('2027-03-03 06:00');
        PlannedSession::create(['user_id' => $this->user->id, 'video_id' => $this->video->id,
            'scheduled_on' => '2027-03-03', 'scheduled_at' => '18:30:00', 'reminder_minutes' => 30]);

        $this->artisan('planner:notify');
        Notification::assertNothingSent();

        $this->at('2027-03-03 08:05');
        $this->artisan('planner:notify');
        $this->artisan('planner:notify');
        Notification::assertSentToTimes($this->user, PlannedSessionEmail::class, 1);
        Notification::assertSentTo($this->user, PlannedSessionEmail::class, fn ($n) => $n->type === 'morning');

        $this->at('2027-03-03 17:55');
        $this->artisan('planner:notify');
        Notification::assertSentToTimes($this->user, PlannedSessionEmail::class, 1);

        $this->at('2027-03-03 18:01');
        $this->artisan('planner:notify');
        Notification::assertSentTo($this->user, PlannedSessionEmail::class, fn ($n) => $n->type === 'reminder');
        Notification::assertSentToTimes($this->user, PlannedSessionEmail::class, 2);
    }

    public function test_watched_video_is_ticked_and_gets_no_reminder(): void
    {
        $this->at('2027-03-03 09:00');
        $session = PlannedSession::create(['user_id' => $this->user->id, 'video_id' => $this->video->id,
            'scheduled_on' => '2027-03-03', 'scheduled_at' => '18:30:00', 'reminder_minutes' => 30,
            'morning_sent_at' => now()]);

        // The member watches it in the afternoon, to the end.
        $this->actingAs($this->user)->postJson(route('dashboard.courses.progress', $this->video), ['seconds' => 880, 'duration' => 900])
            ->assertJson(['seen' => true]);

        $this->assertNotNull($session->fresh()->completed_at);

        $this->at('2027-03-03 18:05');
        $this->artisan('planner:notify');
        Notification::assertNothingSent();
    }

    public function test_a_previously_seen_video_needs_to_be_finished_again(): void
    {
        $this->at('2027-03-03 09:00');
        UserVideo::create(['user_id' => $this->user->id, 'video_id' => $this->video->id, 'seen' => 1, 'completed' => 1, 'progress' => 100, 'date' => '2026-01-01']);
        $session = PlannedSession::create(['user_id' => $this->user->id, 'video_id' => $this->video->id, 'scheduled_on' => '2027-03-03']);

        $this->actingAs($this->user)->postJson(route('dashboard.courses.progress', $this->video), ['seconds' => 60, 'duration' => 900]);
        $this->assertNull($session->fresh()->completed_at);

        $this->artisan('planner:notify');
        $this->assertNull($session->fresh()->completed_at);
    }

    public function test_members_only_touch_their_own_sessions(): void
    {
        $other = User::factory()->create(['role_id' => 2, 'health' => true]);
        $session = PlannedSession::create(['user_id' => $other->id, 'video_id' => $this->video->id, 'scheduled_on' => now()->addDay()]);

        $this->actingAs($this->user)->deleteJson(route('dashboard.calendar.destroy', $session->id))->assertNotFound();
        $this->assertNotNull($session->fresh());
    }

    public function test_planner_email_renders_with_thumbnail(): void
    {
        $session = PlannedSession::create(['user_id' => $this->user->id, 'video_id' => $this->video->id,
            'scheduled_on' => now(), 'scheduled_at' => '18:30:00'])->load('video');

        $html = (string) (new PlannedSessionEmail('morning', collect([$session])))->toMail($this->user)->render();

        $this->assertStringContainsString('Routine du matin', $html);
        $this->assertStringContainsString('storage/videos/r.jpg', $html);
        $this->assertStringContainsString('18:30', $html);
    }
}
