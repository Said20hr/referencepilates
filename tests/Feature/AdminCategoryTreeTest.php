<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CategoryNode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminCategoryTreeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_the_category_tree(): void
    {
        $admin = User::factory()->create(['role_id' => 1, 'health' => true]);
        $parent = Category::create(['name' => 'Pilates Tapis', 'slug' => 'pilates-tapis', 'order' => 1]);
        DB::table('categories')->insert(['name' => 'Niveau Essentiel', 'slug' => 'niveau-essentiel', 'order' => 2, 'parent_id' => $parent->id]);
        // A broken row pointing at itself must not break the page.
        $loop = DB::table('categories')->insertGetId(['name' => 'testing', 'slug' => 'testing', 'order' => 3]);
        DB::table('categories')->where('id', $loop)->update(['parent_id' => $loop]);

        $this->actingAs($admin)->get('/admin/categories')
            ->assertOk()
            ->assertSee('Pilates Tapis')
            ->assertSee('Niveau Essentiel');

        $this->actingAs($admin)->get('/admin/categories/list')->assertOk();
    }

    public function test_tree_model_never_cascade_deletes(): void
    {
        $parent = CategoryNode::create(['name' => 'Parent', 'slug' => 'parent']);
        $child = CategoryNode::create(['name' => 'Enfant', 'slug' => 'enfant', 'parent_id' => $parent->id]);

        $this->assertNull($parent->fresh()->parent_id);
        $parent->delete();

        $this->assertNotNull(Category::find($child->id));
    }

    public function test_members_cannot_open_the_admin_panel(): void
    {
        $member = User::factory()->create(['role_id' => 2, 'health' => true]);

        $this->actingAs($member)->get('/admin/categories')->assertForbidden();
    }
}
