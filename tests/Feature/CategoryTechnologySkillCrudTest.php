<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CategoryTechnologySkillCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
    }

    public function test_category_crud_and_cache_invalidation(): void
    {
        $this->actingAs($this->admin);

        Cache::put('portfolio.categories', collect(['stale']), 3600);
        Cache::put('portfolio.featured', collect(['stale']), 1800);

        $this->post(route('categories.store'), ['name' => 'Web App'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Web App', 'slug' => 'web-app']);
        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.featured'));

        $category = Category::where('slug', 'web-app')->firstOrFail();

        Cache::put('portfolio.categories', collect(['stale']), 3600);
        Cache::put('portfolio.featured', collect(['stale']), 1800);

        $this->put(route('categories.update', $category), ['name' => 'Web Application'])
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'web-application']);
        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.featured'));

        Cache::put('portfolio.categories', collect(['stale']), 3600);
        Cache::put('portfolio.featured', collect(['stale']), 1800);

        $this->delete(route('categories.destroy', $category))
            ->assertRedirect(route('categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.featured'));
    }

    public function test_technology_crud(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('technologies.store'), ['name' => 'Laravel 12'])
            ->assertRedirect(route('technologies.index'));

        $this->assertDatabaseHas('technologies', ['name' => 'Laravel 12', 'slug' => 'laravel-12']);

        $technology = Technology::where('slug', 'laravel-12')->firstOrFail();

        $this->put(route('technologies.update', $technology), ['name' => 'Tailwind CSS'])
            ->assertRedirect(route('technologies.index'));

        $this->assertDatabaseHas('technologies', ['id' => $technology->id, 'slug' => 'tailwind-css']);

        $this->delete(route('technologies.destroy', $technology))
            ->assertRedirect(route('technologies.index'));

        $this->assertDatabaseMissing('technologies', ['id' => $technology->id]);
    }

    public function test_skill_store_and_destroy_invalidate_cache(): void
    {
        $this->actingAs($this->admin);

        Cache::put('portfolio.skills', collect(['stale']), 3600);

        $this->post(route('skills.store'), ['name' => 'Docker', 'level' => 85])
            ->assertRedirect(route('skills.index'));

        $this->assertDatabaseHas('skills', ['name' => 'Docker', 'level' => 85]);
        $this->assertFalse(Cache::has('portfolio.skills'));

        $skill = Skill::where('name', 'Docker')->firstOrFail();
        Cache::put('portfolio.skills', collect(['stale']), 3600);

        $this->delete(route('skills.destroy', $skill))
            ->assertRedirect(route('skills.index'));

        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
        $this->assertFalse(Cache::has('portfolio.skills'));
    }
}

