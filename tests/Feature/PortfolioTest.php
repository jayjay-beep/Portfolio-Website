<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Project;
use Database\Seeders\PortfolioProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Ajay Pascual')
            ->assertSee('Good stories')
            ->assertSee('A helpful assist, never the artist.')
            ->assertSee('Claude')
            ->assertSee('ChatGPT')
            ->assertSee('only as supporting tools to improve quality and save time')
            ->assertSee('images/background/claude-logo.png')
            ->assertSee('images/background/chatgpt-logo.png');
    }

    public function test_contact_form_saves_a_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Portfolio Test',
            'email' => 'test@example.com',
            'project_type' => 'Brand film',
            'budget' => '$500–$1,500',
            'message' => 'I need help editing a short brand film.',
        ]);

        $response->assertRedirect(route('contact'));
        $this->assertDatabaseHas('contact_messages', ['email' => 'test@example.com', 'name' => 'Portfolio Test']);
        $this->assertSame(1, ContactMessage::where('email', 'test@example.com')->count());
    }

    public function test_project_seeder_preserves_existing_projects_and_is_repeatable(): void
    {
        Project::create([
            'title' => 'Client project',
            'slug' => 'client-project',
            'category' => 'Documentary',
            'summary' => 'A commissioned project.',
            'description' => 'Project details.',
            'cover_tag' => 'CLIENT WORK',
            'cover_title' => 'CLIENT PROJECT',
            'featured' => false,
            'sort_order' => 3,
        ]);

        $this->seed(PortfolioProjectSeeder::class);
        $this->seed(PortfolioProjectSeeder::class);

        $this->assertDatabaseHas('portfolio_projects', [
            'slug' => 'client-project',
            'title' => 'Client project',
        ]);
        $this->assertDatabaseCount('portfolio_projects', 3);
    }
}
