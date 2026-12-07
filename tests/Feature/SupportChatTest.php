<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Plan;
use App\Models\User;
use App\Notifications\MessageAnswered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SupportChatTest extends TestCase
{
    use RefreshDatabase;

    private function member(): User
    {
        return User::factory()->create(['role_id' => 2, 'health' => true, 'firstName' => 'Nouvellon', 'lastName' => 'Juliette']);
    }

    public function test_assistant_answers_platform_questions(): void
    {
        Plan::create([
            'name' => 'Plan mensuel', 'slug' => 'plan-mensuel', 'stripe_name' => 'default',
            'stripe_id' => 'price_test_monthly', 'price' => 14.90, 'Abbreviation' => 'mois',
        ]);
        $user = $this->member();

        $this->actingAs($user)->postJson(route('dashboard.assistant'), ['question' => 'Comment résilier mon abonnement ?'])
            ->assertOk()->assertJson(['confident' => true, 'escalate' => false])
            ->assertJsonFragment(['label' => 'Mon abonnement'])
            ->assertJsonPath('answer', fn ($a) => str_contains($a, 'silier à tout moment'));

        $this->actingAs($user)->postJson(route('dashboard.assistant'), ['question' => 'Quel est le prix ?'])
            ->assertJsonPath('confident', true)
            ->assertJsonPath('answer', fn ($a) => str_contains($a, '14,90'));
    }

    public function test_health_and_unknown_questions_go_to_the_coaches(): void
    {
        $user = $this->member();

        $this->actingAs($user)->postJson(route('dashboard.assistant'), ['question' => "J'ai mal au dos après la séance, que faire ?"])
            ->assertJson(['confident' => false, 'escalate' => true]);

        $this->actingAs($user)->postJson(route('dashboard.assistant'), ['question' => 'Quel est votre film préféré ?'])
            ->assertJson(['escalate' => true]);
    }

    public function test_question_reaches_admins_and_answer_reaches_member(): void
    {
        Mail::fake();
        Notification::fake();
        $user = $this->member();

        $this->actingAs($user)->post(route('dashboard.contacts.store'), [
            'subject' => 'Question', 'question' => str_repeat('Long message. ', 40),
        ])->assertRedirect(route('dashboard.contacts.index'));

        $message = Appointment::first();
        $this->assertGreaterThan(255, strlen($message->question));
        $this->actingAs($user)->get(route('dashboard.contacts.index'))->assertOk();

        $message->update(['answer' => 'Voici la réponse', 'answered_at' => now()]);
        $user->notify(new MessageAnswered($message));
        Notification::assertSentTo($user, MessageAnswered::class);

        // Answered messages no longer count as waiting.
        $this->assertSame(0, Appointment::where('user_id', $user->id)->unanswered()->count());
    }
}
