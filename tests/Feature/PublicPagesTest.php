<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

/** Every page a visitor can reach from the menu, the footer or the forms opens. */
class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = [
        '/', '/videos', '/qui-sommes-nous', '/contactez-nous',
        '/terms', '/privacy', '/policy',
        '/login', '/register', '/forgot-password',
    ];

    public function test_public_pages_open_for_visitors(): void
    {
        foreach (self::PAGES as $page) {
            $this->assertSame(200, $this->get($page)->status(), $page);
        }
    }

    public function test_legal_pages_open_for_members_and_admins(): void
    {
        foreach ([2, 1] as $role) {
            $this->actingAs(User::factory()->create(['role_id' => $role, 'health' => true]));

            foreach (['/terms', '/privacy', '/policy'] as $page) {
                $this->assertSame(200, $this->get($page)->status(), "$page, role $role");
            }
        }
    }

    public function test_old_legal_addresses_redirect(): void
    {
        $this->get('/cgv')->assertRedirect('/terms');
        $this->get('/mentions-legales')->assertRedirect('/policy');
    }

    public function test_legal_pages_have_a_title(): void
    {
        $this->get('/terms')->assertSee('<title>Référence Pilates | Conditions d&#039;utilisation</title>', false);
        $this->get('/privacy')->assertSee('<title>Référence Pilates | Politique de confidentialité</title>', false);
    }

    /** On Linux the layout's class is not found, so its default values must be in the view. */
    public function test_guest_layout_works_without_page_details(): void
    {
        $this->assertStringContainsString('contenu', Blade::render('<x-layouts.guest>contenu</x-layouts.guest>'));
    }
}
