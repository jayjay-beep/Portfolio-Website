<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertSee('Ajay Pascual')->assertSee('Good stories');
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
}
