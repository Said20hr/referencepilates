<?php

namespace Tests\Feature;

use App\Livewire\Newsletter;
use App\Livewire\Public\Contact\ContactForm;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Plan;
use App\Models\ShortVideo;
use App\Models\User;
use App\Support\ClipFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Normalizer;
use Tests\TestCase;

/** The faults corrected before the launch: extracts, forms, offer text, test address. */
class LaunchFixesTest extends TestCase
{
    use RefreshDatabase;

    private array $created = [];

    protected function tearDown(): void
    {
        File::delete($this->created);
        parent::tearDown();
    }

    /** Writes a tiny file on the public disk (removed after the test). */
    private function place(string $path, string $content = 'x'): string
    {
        $full = str_starts_with($path, '/') ? $path : storage_path('app/public/'.$path);
        File::ensureDirectoryExists(dirname($full));
        $this->assertFileDoesNotExist($full);
        file_put_contents($full, $content);
        $this->created[] = $full;

        return $full;
    }

    private function mp4(int $seconds): string
    {
        $mvhd = pack('N', 0).pack('NNNN', 0, 0, 1000, $seconds * 1000).str_repeat("\0", 80);
        $mvhd = pack('N', strlen($mvhd) + 8).'mvhd'.$mvhd;

        return pack('N', 16).'ftypisom'.pack('N', 0).pack('N', 1008).'mdat'.str_repeat("\0", 1000).pack('N', strlen($mvhd) + 8).'moov'.$mvhd;
    }

    private function plan(float $price = 14.90): Plan
    {
        return Plan::create(['name' => 'Plan', 'slug' => 'plan', 'stripe_name' => 'default', 'stripe_id' => 'price_x', 'price' => $price, 'Abbreviation' => 'mois']);
    }

    public function test_an_extract_copied_from_a_mac_is_found_with_its_accents(): void
    {
        $inDatabase = 'short-videos/zz-essai préféré.mp4';
        $onDisk = Normalizer::normalize($inDatabase, Normalizer::FORM_D);
        $this->assertNotSame($inDatabase, $onDisk);
        $this->place($onDisk, $this->mp4(83));

        $category = Category::forceCreate(['name' => 'Pilates Tapis', 'slug' => 'tapis', 'order' => 1]);
        ShortVideo::forceCreate(['category_id' => $category->id, 'video' => $inDatabase, 'thumbnail' => 'short-videos/none.jpg', 'available' => 1, 'son' => 1]);

        $this->assertStringEndsWith(rawurlencode(basename($onDisk)), ClipFile::videoUrl($inDatabase));
        $this->get('/videos')->assertOk()->assertSee(rawurlencode(basename($onDisk)), false)->assertSee('1:23');
    }

    public function test_the_light_copy_is_played_only_for_the_same_original(): void
    {
        $this->place('short-videos/zz essai copie.mp4', 'original');
        $this->assertStringContainsString('/storage/', ClipFile::videoUrl('short-videos/zz essai copie.mp4'));

        $this->place(public_path(ClipFile::WEB_DIR.'/zz-essai-copie-8.mp4'));
        $this->assertStringContainsString('/'.ClipFile::WEB_DIR.'/zz-essai-copie-8.mp4', ClipFile::videoUrl('short-videos/zz essai copie.mp4'));

        // A new upload under the same name has another size: the old copy is left aside.
        file_put_contents(storage_path('app/public/short-videos/zz essai copie.mp4'), 'a new film');
        clearstatcache();
        $this->assertStringContainsString('/storage/', ClipFile::videoUrl('short-videos/zz essai copie.mp4'));
    }

    public function test_livewire_and_alpine_are_loaded_once(): void
    {
        foreach (['/', '/videos', '/login', '/register', '/contactez-nous', '/terms'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            $this->assertDoesNotMatchRegularExpression('#<script[^>]+src="[^"]*(livewire(\.min)?\.js|alpine)#i', $html, $page);
            $this->assertStringContainsString('livewireScriptConfig', $html, $page);
        }
    }

    public function test_sign_up_errors_are_in_french_and_keep_everything_but_the_passwords(): void
    {
        $this->plan();
        $html = $this->followingRedirects()->from('/register')->post('/register', [
            'firstName' => 'Du"pont', 'lastName' => 'Marie', 'email' => 'pas-un-email',
            'password' => 'secret-visible', 'password_confirmation' => 'autre-secret', 'health' => 'on', 'terms' => 'on',
        ])->assertOk()
            ->assertSee('value="Du&quot;pont"', false)
            ->assertSee('value="Marie"', false)
            ->assertSee('value="pas-un-email"', false)
            ->assertSee('adresse e-mail valide')
            ->getContent();

        $this->assertStringNotContainsString('secret-visible', $html);
        $this->assertStringNotContainsString('autre-secret', $html);
        $this->assertDoesNotMatchRegularExpression('/(x-bind)?:value="old\(/', $html);
        $this->assertStringNotContainsString('validation.', $html);
        $this->assertGuest();
    }

    public function test_the_footer_newsletter_does_not_show_the_errors_of_the_page_form(): void
    {
        $html = $this->followingRedirects()->from('/login')->post('/login', ['email' => 'nobody@x.test', 'password' => 'x'])->getContent();

        $this->assertStringNotContainsString('auth.failed', $html);
        $this->assertStringNotContainsString(trans('auth.failed'), strstr($html, '<footer'));
    }

    public function test_the_offer_uses_the_price_and_the_trial_of_the_site_everywhere(): void
    {
        $this->plan(17.50);
        $offer = Plan::TRIAL_DAYS." jours gratuits, puis 17,50\u{00a0}€/mois, sans engagement.";

        foreach (['/', '/videos', '/register'] as $page) {
            $this->get($page)->assertSee($offer)->assertSee("Carte bancaire demandée à l'inscription");
        }

        // The trial is for a first subscription only.
        $former = User::factory()->create(['trial_used' => 1]);
        $this->assertStringNotContainsString('gratuits', Plan::offer($former));
        $this->actingAs($former)->get('/videos')->assertDontSee('jours gratuits, puis')->assertDontSee('jours offerts');
    }

    public function test_a_short_category_name_is_only_a_label(): void
    {
        $category = Category::forceCreate(['name' => 'Cours Pilates Reformer et Cadillac', 'slug' => 'reformer', 'order' => 1, 'short_name' => 'Pilates sur machines']);
        ShortVideo::forceCreate(['category_id' => $category->id, 'video' => 'short-videos/zz.mp4', 'available' => 1]);

        $this->get('/videos')->assertSee('Pilates sur machines')->assertSee('Cours Pilates Reformer et Cadillac')->assertSee('id="cat-'.$category->id.'"', false);
        $category->update(['short_name' => null]);
        $this->assertSame('Cours Pilates Reformer et Cadillac', $category->fresh()->label());
    }

    public function test_only_the_test_address_is_hidden_from_search_engines(): void
    {
        $this->get('https://demo-site-11.hostingersite.com/')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('https://demo-site-11.hostingersite.com/login')->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        foreach (['referencepilates.com', 'www.referencepilates.com'] as $host) {
            $this->get("https://$host/")->assertHeaderMissing('X-Robots-Tag')->assertDontSee('noindex');
        }
    }

    public function test_contact_and_newsletter_forms(): void
    {
        Mail::fake();

        Livewire::test(ContactForm::class)
            ->set('firstName', 'Marie')->set('email', 'marie@example.com')->set('question', '')
            ->call('submit')->assertHasErrors('question')->assertSee('obligatoire')
            ->set('question', 'Bonjour')->call('submit')->assertHasNoErrors()->assertDispatched('saved');
        $this->assertSame(1, Appointment::count());

        $form = Livewire::test(Newsletter::class)->set('email', 'marie@example.com');
        $form->call('submit')->assertHasErrors('email'); // sent within a second: a robot, and the visitor is told to retry
        $this->travel(5)->seconds();
        $form->set('formTime', microtime(true) - 10)->call('submit')->assertHasNoErrors()->assertDispatched('subscribed');
        $this->assertDatabaseHas('newsletters', ['email' => 'marie@example.com']);
    }

    public function test_member_videos_stay_closed_to_visitors_and_former_members(): void
    {
        $this->plan();
        $this->get('/mon-espace/courses')->assertRedirect('/login');
        $this->get('/mon-espace/courses/123')->assertRedirect('/login');

        $user = User::factory()->create(['role_id' => 2, 'health' => true, 'trial_used' => 1, 'phone' => '0612345678', 'birth_date' => '1990-01-01', 'gender' => 'F']);
        $this->assertNotSame(200, $this->actingAs($user)->get('/mon-espace/courses/123')->status());
    }

    public function test_route_names_are_unique_so_that_routes_can_be_cached(): void
    {
        $names = collect(app('router')->getRoutes()->getRoutes())->map->getName()->filter();

        $this->assertSame([], $names->duplicates()->values()->all());
    }
}
