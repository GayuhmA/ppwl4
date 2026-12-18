<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ApiAndContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('portfolio-api:127.0.0.1');
        RateLimiter::clear('contact:127.0.0.1');
    }

    public function test_contact_form_page_can_be_rendered(): void
    {
        $response = $this->get(route('contact'));
        $response->assertOk();
        $response->assertSee('Hubungi saya');
    }

    public function test_contact_form_stores_message_successfully(): void
    {
        $payload = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Tanya Proyek',
            'message' => 'Halo, saya ingin bertanya tentang portofolio Anda.',
        ];

        $response = $this->post(route('contact.store'), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('contacts', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'subject' => 'Tanya Proyek',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_validation(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => '',
            'email' => 'invalid-email',
            'message' => 'pendek',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'message']);
    }

    public function test_contact_form_rate_limiting(): void
    {
        $payload = [
            'name' => 'Spammer',
            'email' => 'spam@example.com',
            'subject' => 'Spam Subject',
            'message' => 'Ini adalah pesan spam berulang kali.',
        ];

        // 3 requests allowed
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('contact.store'), $payload)->assertStatus(302);
        }

        // 4th request must be rate-limited (429)
        $this->post(route('contact.store'), $payload)->assertStatus(429);
    }

    public function test_guest_cannot_access_admin_contacts(): void
    {
        $this->get(route('contacts.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_view_contacts_and_mark_as_read(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        $contact = Contact::create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'subject' => 'Kerjasama',
            'message' => 'Saya tertarik untuk berkolaborasi dengan Anda.',
            'is_read' => false,
        ]);

        $this->actingAs($admin)
            ->get(route('contacts.index'))
            ->assertOk()
            ->assertSee('Alice')
            ->assertSee('Kerjasama')
            ->assertSee('Belum dibaca');

        // Opening message marks as read
        $this->actingAs($admin)
            ->get(route('contacts.show', $contact))
            ->assertOk()
            ->assertSee('Alice')
            ->assertSee('Sudah dibaca');

        $this->assertTrue($contact->fresh()->is_read);
    }

    public function test_dashboard_displays_message_counts(): void
    {
        $admin = User::factory()->create(['email' => 'admin@example.com', 'role' => 'admin']);

        Contact::create([
            'name' => 'User 1',
            'email' => 'u1@example.com',
            'message' => 'Pesan belum dibaca pertama',
            'is_read' => false,
        ]);

        Contact::create([
            'name' => 'User 2',
            'email' => 'u2@example.com',
            'message' => 'Pesan sudah dibaca kedua',
            'is_read' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pesan masuk')
            ->assertSee('Pesan belum dibaca')
            ->assertViewHas('totalMessages', 2)
            ->assertViewHas('unreadMessages', 1);
    }

    public function test_api_projects_returns_json_resource_collection(): void
    {
        $category = Category::create(['name' => 'Web Dev', 'slug' => 'web-dev']);
        $tech = Technology::create(['name' => 'Laravel', 'slug' => 'laravel']);

        $project = Project::create([
            'title' => 'Project Hebat',
            'slug' => 'project-hebat',
            'short_description' => 'Ringkasan singkat',
            'description' => 'Deskripsi lengkap',
            'status' => 'published',
            'category_id' => $category->id,
        ]);
        $project->technologies()->attach($tech);

        $response = $this->getJson('/api/projects');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'title',
                        'slug',
                        'summary',
                        'thumbnail',
                        'category',
                        'technologies',
                    ],
                ],
                'links',
                'meta',
            ])
            ->assertJsonFragment([
                'title' => 'Project Hebat',
                'slug' => 'project-hebat',
                'summary' => 'Ringkasan singkat',
                'category' => 'Web Dev',
            ]);
    }

    public function test_api_projects_search_and_filter(): void
    {
        $cat1 = Category::create(['name' => 'Mobile', 'slug' => 'mobile']);
        $cat2 = Category::create(['name' => 'Web', 'slug' => 'web']);

        Project::create([
            'title' => 'Flutter App',
            'slug' => 'flutter-app',
            'short_description' => 'Aplikasi mobile flutter',
            'description' => 'Deskripsi flutter app',
            'status' => 'published',
            'category_id' => $cat1->id,
        ]);

        Project::create([
            'title' => 'Laravel Portal',
            'slug' => 'laravel-portal',
            'short_description' => 'Aplikasi web portal',
            'description' => 'Deskripsi portal web',
            'status' => 'published',
            'category_id' => $cat2->id,
        ]);

        // Search test
        $response = $this->getJson('/api/projects?search=Flutter');
        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Flutter App', $response->json('data.0.title'));

        // Category filter test
        $responseCat = $this->getJson('/api/projects?category=web');
        $responseCat->assertOk();
        $this->assertCount(1, $responseCat->json('data'));
        $this->assertEquals('Laravel Portal', $responseCat->json('data.0.title'));

        // Non-matching search returns empty array data [], not 404
        $responseEmpty = $this->getJson('/api/projects?search=TidakAda');
        $responseEmpty->assertOk();
        $this->assertCount(0, $responseEmpty->json('data'));
    }

    public function test_api_project_show_returns_detail(): void
    {
        $category = Category::create(['name' => 'Design', 'slug' => 'design']);
        $project = Project::create([
            'title' => 'UI Kit Portfolio',
            'slug' => 'ui-kit-portfolio',
            'short_description' => 'Ringkasan UI Kit',
            'description' => 'Deskripsi UI Kit',
            'status' => 'published',
            'category_id' => $category->id,
        ]);

        $response = $this->getJson('/api/projects/ui-kit-portfolio');

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'title' => 'UI Kit Portfolio',
                    'slug' => 'ui-kit-portfolio',
                    'category' => 'Design',
                ],
            ]);
    }

    public function test_api_project_not_found_returns_json_404(): void
    {
        $response = $this->get('/api/projects/slug-yang-tidak-ada');

        $response->assertStatus(404);
        $response->assertHeader('Content-Type', 'application/json');
    }

    public function test_api_categories_returns_count(): void
    {
        $cat = Category::create(['name' => 'AI & ML', 'slug' => 'ai-ml']);

        Project::create([
            'title' => 'Model NLP',
            'slug' => 'model-nlp',
            'short_description' => 'NLP Project',
            'description' => 'Deskripsi NLP',
            'status' => 'published',
            'category_id' => $cat->id,
        ]);

        $response = $this->getJson('/api/categories');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'slug',
                        'projects_count',
                    ],
                ],
            ])
            ->assertJsonFragment([
                'name' => 'AI & ML',
                'slug' => 'ai-ml',
                'projects_count' => 1,
            ]);
    }

    public function test_api_technologies_endpoint(): void
    {
        Technology::create(['name' => 'Vue.js', 'slug' => 'vuejs']);

        $response = $this->getJson('/api/technologies');

        $response->assertOk()
            ->assertJsonFragment([
                'name' => 'Vue.js',
                'slug' => 'vuejs',
            ]);
    }

    public function test_api_rate_limiting(): void
    {
        // 60 requests should succeed (200)
        for ($i = 1; $i <= 60; $i++) {
            $response = $this->getJson('/api/projects');
            $response->assertOk();
            $response->assertHeader('X-RateLimit-Limit', 60);
        }

        // 61st request should be throttled (429)
        $response61 = $this->getJson('/api/projects');
        $response61->assertStatus(429);
    }
}
