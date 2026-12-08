<?php

namespace Tests\Feature;

use App\Models\SiteContent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteContentTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role_id' => 1]);
    }

    public function test_only_admins_can_save(): void
    {
        $this->postJson('/site-content', ['texts' => ['home.p3' => 'x']])->assertUnauthorized();
        $this->actingAs(User::factory()->create())->postJson('/site-content', ['texts' => ['home.p3' => 'x']])->assertForbidden();
        $this->assertSame(0, SiteContent::count());
    }

    public function test_admin_edit_shows_on_the_page_and_is_cleaned(): void
    {
        $this->actingAs($this->admin())->postJson('/site-content', ['texts' => [
            'home.p3' => 'Notre <em class="rp-em">méthode</em><script>alert(1)</script><a href="javascript:alert(1)" onclick="x()">lien</a>',
        ]])->assertOk()->assertJson(['saved' => 1]);

        $value = SiteContent::where('key', 'home.p3')->value('value');
        $this->assertStringNotContainsString('script', $value);
        $this->assertStringNotContainsString('onclick', $value);
        $this->assertStringNotContainsString('javascript', $value);
        $this->assertStringContainsString('<em class="rp-em">méthode</em>', $value);

        auth()->logout();
        $this->get('/')->assertOk()->assertSee('<em class="rp-em">méthode</em>', false)->assertDontSee('Notre philosophie');
    }

    public function test_reset_brings_back_the_built_in_text(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->postJson('/site-content', ['texts' => ['home.p3' => 'Autre texte']])->assertOk();
        $this->actingAs($admin)->postJson('/site-content', ['reset' => ['home.p3']])->assertOk();

        $this->assertSame(0, SiteContent::count());
        $this->get('/')->assertSee('Notre philosophie');
    }

    public function test_admin_can_replace_an_image(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $path = $this->actingAs($admin)
            ->postJson('/site-content/image', ['image' => UploadedFile::fake()->image('hero.jpg', 800, 500)])
            ->assertOk()->json('path');

        $this->assertStringStartsWith('site-content/', $path);
        Storage::disk('public')->assertExists($path);

        $this->actingAs($admin)->postJson('/site-content', ['images' => ['home.img1' => $path]])->assertOk();
        $this->get('/')->assertSee('storage/'.$path, false);

        // A path outside the upload folder is refused.
        $this->actingAs($admin)->postJson('/site-content', ['images' => ['home.img1' => 'videos/x.jpg']])->assertStatus(422);
    }

    public function test_editor_only_loads_for_admins(): void
    {
        $this->get('/')->assertDontSee('rpe-fab');
        $this->actingAs(User::factory()->create())->get('/')->assertDontSee('rpe-fab');
        $this->actingAs($this->admin())->get('/')->assertSee('rpe-fab')->assertSee('data-rp-edit="home.p3"', false);
    }

    public function test_legal_pages_load(): void
    {
        $this->get('/policy')->assertOk()->assertSee('Mentions');
        $this->get('/mentions-legales')->assertRedirectContains('/policy');
        $this->get('/cgv')->assertRedirectContains('/terms');
    }
}
