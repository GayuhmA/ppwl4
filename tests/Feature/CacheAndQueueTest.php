<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class CacheAndQueueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Cache::flush();
        RateLimiter::clear('contact:127.0.0.1');
    }

    public function test_home_caches_featured_projects_and_skills_and_reduces_queries(): void
    {
        $category = Category::create(['name' => 'Web', 'slug' => 'web']);
        Project::create([
            'title' => 'Project Unggulan',
            'slug' => 'project-unggulan',
            'description' => 'Deskripsi project unggulan.',
            'category_id' => $category->id,
            'status' => 'published',
            'is_featured' => true,
        ]);
        Project::create([
            'title' => 'Project Biasa',
            'slug' => 'project-biasa',
            'description' => 'Bukan unggulan.',
            'category_id' => $category->id,
            'status' => 'published',
            'is_featured' => false,
        ]);
        Skill::create(['name' => 'Laravel', 'level' => 90]);

        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->assertFalse(Cache::has('portfolio.skills'));

        DB::enableQueryLog();
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Project Unggulan')
            ->assertDontSee('Project Biasa')
            ->assertSee('Laravel');
        $firstQueries = count(DB::getQueryLog());
        DB::flushQueryLog();

        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));

        $this->get(route('home'))->assertOk();
        $secondQueries = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertLessThan($firstQueries, $secondQueries);
        $this->assertSame(0, $secondQueries);
    }

    public function test_projects_page_caches_categories_only(): void
    {
        $category = Category::create(['name' => 'Mobile', 'slug' => 'mobile']);
        Project::create([
            'title' => 'Aplikasi Mobile',
            'slug' => 'aplikasi-mobile',
            'description' => 'Deskripsi aplikasi mobile.',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $this->assertFalse(Cache::has('portfolio.categories'));

        $this->get(route('portfolio.projects'))
            ->assertOk()
            ->assertSee('Aplikasi Mobile')
            ->assertSee('Mobile');

        $this->assertTrue(Cache::has('portfolio.categories'));
    }

    public function test_about_and_education_cache_experiences_and_educations(): void
    {
        Experience::create([
            'title' => 'Backend Engineer',
            'organization' => 'PT Maju',
            'period' => '2024 - 2025',
            'sort_order' => 1,
        ]);
        Education::create([
            'institution' => 'Universitas Contoh',
            'degree' => 'S1 Informatika',
            'period' => '2021 - 2025',
            'sort_order' => 1,
        ]);

        DB::enableQueryLog();
        $this->get(route('about'))->assertOk()->assertSee('Backend Engineer');
        $aboutFirst = count(DB::getQueryLog());
        DB::flushQueryLog();

        $this->get(route('about'))->assertOk();
        $aboutSecond = count(DB::getQueryLog());
        DB::flushQueryLog();

        $this->get(route('education'))->assertOk()->assertSee('Universitas Contoh');
        $eduFirst = count(DB::getQueryLog());
        DB::flushQueryLog();

        $this->get(route('education'))->assertOk();
        $eduSecond = count(DB::getQueryLog());
        DB::disableQueryLog();

        $this->assertTrue(Cache::has('portfolio.experiences'));
        $this->assertTrue(Cache::has('portfolio.educations'));
        $this->assertGreaterThan(0, $aboutFirst);
        $this->assertSame(0, $aboutSecond);
        $this->assertGreaterThan(0, $eduFirst);
        $this->assertSame(0, $eduSecond);
    }

    public function test_admin_crud_invalidates_relevant_caches(): void
    {
        $admin = User::factory()->create(['email' => 'admin@example.com', 'role' => 'admin']);
        $this->actingAs($admin);

        // Warm caches
        Cache::put('portfolio.featured', collect(), 1800);
        Cache::put('portfolio.skills', collect(), 3600);
        Cache::put('portfolio.experiences', collect(), 3600);
        Cache::put('portfolio.educations', collect(), 3600);

        // Project store invalidates portfolio.featured
        $this->post(route('projects.store'), [
            'title' => 'Project Baru Cache',
            'description' => 'Deskripsi lengkap untuk pengujian invalidation.',
            'status' => 'published',
            'is_featured' => 1,
        ])->assertRedirect(route('projects.index'));
        $this->assertFalse(Cache::has('portfolio.featured'));

        // Project update & destroy invalidate portfolio.featured
        $project = Project::firstOrFail();
        Cache::put('portfolio.featured', collect(), 1800);
        $this->put(route('projects.update', $project), [
            'title' => 'Project Update Cache',
            'description' => 'Deskripsi lengkap setelah diperbarui.',
            'status' => 'published',
            'is_featured' => 1,
        ])->assertRedirect(route('projects.show', $project));
        $this->assertFalse(Cache::has('portfolio.featured'));

        Cache::put('portfolio.featured', collect(), 1800);
        $this->delete(route('projects.destroy', $project))
            ->assertRedirect(route('projects.index'));
        $this->assertFalse(Cache::has('portfolio.featured'));

        // Skill update invalidates portfolio.skills
        $skill = Skill::create(['name' => 'PHP', 'level' => 80]);
        $this->put(route('skills.update', $skill), [
            'name' => 'PHP 8',
            'level' => 90,
        ])->assertRedirect(route('skills.index'));
        $this->assertFalse(Cache::has('portfolio.skills'));

        // Experience store, update, destroy invalidate portfolio.experiences
        $this->post(route('experiences.store'), [
            'title' => 'Dev',
            'organization' => 'Org',
            'period' => '2025',
        ])->assertRedirect(route('experiences.index'));
        $this->assertFalse(Cache::has('portfolio.experiences'));

        $experience = Experience::firstOrFail();
        Cache::put('portfolio.experiences', collect(), 3600);
        $this->put(route('experiences.update', $experience), [
            'title' => 'Senior Dev',
            'organization' => 'Org',
            'period' => '2025',
        ])->assertRedirect(route('experiences.index'));
        $this->assertFalse(Cache::has('portfolio.experiences'));

        Cache::put('portfolio.experiences', collect(), 3600);
        $this->delete(route('experiences.destroy', $experience))
            ->assertRedirect(route('experiences.index'));
        $this->assertFalse(Cache::has('portfolio.experiences'));

        // Education store, update, destroy invalidate portfolio.educations
        $this->post(route('educations.store'), [
            'institution' => 'Kampus',
            'degree' => 'S1',
            'period' => '2021-2025',
        ])->assertRedirect(route('educations.index'));
        $this->assertFalse(Cache::has('portfolio.educations'));

        $education = Education::firstOrFail();
        Cache::put('portfolio.educations', collect(), 3600);
        $this->put(route('educations.update', $education), [
            'institution' => 'Kampus Baru',
            'degree' => 'S1',
            'period' => '2021-2025',
        ])->assertRedirect(route('educations.index'));
        $this->assertFalse(Cache::has('portfolio.educations'));

        Cache::put('portfolio.educations', collect(), 3600);
        $this->delete(route('educations.destroy', $education))
            ->assertRedirect(route('educations.index'));
        $this->assertFalse(Cache::has('portfolio.educations'));
    }

    public function test_contact_form_dispatches_job_to_database_queue_and_logs_failed_job(): void
    {
        Queue::fake();

        $this->post(route('contact.store'), [
            'name' => 'Budi',
            'email' => 'budi@example.com',
            'subject' => 'Halo',
            'message' => 'Ini pesan panjang untuk uji queue.',
        ])->assertRedirect()->assertSessionHas('success');

        $contact = Contact::firstOrFail();

        Queue::assertPushed(SendContactNotification::class, function (SendContactNotification $job) use ($contact) {
            return $job->contact->id === $contact->id && $job->tries === 2;
        });

        // Verify failed() logs error with contact_id
        Log::spy();
        $job = new SendContactNotification($contact);
        $job->failed(new \Exception('Simulasi gagal'));

        Log::shouldHaveReceived('error')
            ->once()
            ->withArgs(function (string $message, array $context) use ($contact) {
                return str_contains($message, 'Simulasi gagal')
                    && ($context['contact_id'] ?? null) === $contact->id;
            });
    }

    public function test_contact_form_inserts_into_jobs_table_when_queue_driver_is_database(): void
    {
        config(['queue.default' => 'database']);

        $this->post(route('contact.store'), [
            'name' => 'Siti',
            'email' => 'siti@example.com',
            'subject' => 'Tanya',
            'message' => 'Pesan uji masuk ke tabel jobs.',
        ])->assertRedirect();

        $this->assertSame(1, DB::table('jobs')->count());
    }

    public function test_admin_dashboard_displays_cache_and_queue_widgets_and_clears_cache(): void
    {
        $admin = User::factory()->create(['email' => 'admin@example.com', 'role' => 'admin']);
        $member = User::factory()->create(['email' => 'member@example.com']);

        Cache::put('portfolio.featured', collect(), 1800);
        Cache::put('portfolio.skills', collect(), 3600);

        config(['queue.default' => 'database']);
        $contact = Contact::create([
            'name' => 'Ani',
            'email' => 'ani@example.com',
            'message' => 'Pesan untuk uji pending jobs.',
        ]);
        SendContactNotification::dispatch($contact);

        DB::table('failed_jobs')->insert([
            'uuid' => '11111111-1111-1111-1111-111111111111',
            'connection' => 'database',
            'queue' => 'default',
            'payload' => '{}',
            'exception' => 'Simulasi failed job',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Status Cache Portfolio')
            ->assertSee('portfolio.featured')
            ->assertSee('HIT (Tersimpan)')
            ->assertSee('MISS (Kosong)')
            ->assertSee('Job Pending')
            ->assertSee('Job Failed')
            ->assertViewHas('pendingJobs', 1)
            ->assertViewHas('failedJobs', 1);

        // Non-admin cannot clear cache
        $this->actingAs($member)
            ->post(route('admin.cache.clear'))
            ->assertForbidden();

        // Admin clears single key
        $this->actingAs($admin)
            ->post(route('admin.cache.clear'), ['key' => 'portfolio.featured'])
            ->assertRedirect();
        $this->assertFalse(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));

        // Admin clears all keys
        $this->actingAs($admin)
            ->post(route('admin.cache.clear'))
            ->assertRedirect();
        $this->assertFalse(Cache::has('portfolio.skills'));
    }
}

