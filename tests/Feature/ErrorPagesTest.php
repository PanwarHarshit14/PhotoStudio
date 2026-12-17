<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'PhotoStudio',
            'username' => 'Admin',
            'email' => 'admin@lumenatelier.studio',
            'password' => Hash::make('123456'),
        ]);
    }

    public function test_unmatched_web_route_renders_public_404_page(): void
    {
        Contact::create(['name' => 'Lumen Atelier Studio']);

        $this->get('/non-existent-exhibition')
            ->assertStatus(404)
            ->assertSee('This Frame Is')
            ->assertSee('Return to Studio')
            ->assertSee('Lumen Atelier Studio')
            ->assertDontSee('Admin Console');
    }

    public function test_unmatched_admin_route_renders_guest_admin_404_page(): void
    {
        $this->get('/admin-panel/non-existent-section')
            ->assertStatus(404)
            ->assertSee('Admin Page')
            ->assertSee('Admin Sign In')
            ->assertDontSee('This Frame Is');
    }

    public function test_authenticated_admin_404_renders_inside_admin_console_layout(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin, 'admin');

        // Unmatched admin URL
        $this->get('/admin-panel/missing-page')
            ->assertStatus(404)
            ->assertSee('Studio Admin')
            ->assertSee('Admin Resource')
            ->assertSee('Return to Dashboard')
            ->assertDontSee('This Frame Is');

        // Missing route model binding inside admin
        $this->get('/admin-panel/gallery/999999/edit')
            ->assertStatus(404)
            ->assertSee('Studio Admin')
            ->assertSee('Admin Resource')
            ->assertSee('Return to Dashboard');
    }

    public function test_json_requests_receive_json_404_response(): void
    {
        $this->getJson('/non-existent-json-endpoint')
            ->assertStatus(404)
            ->assertJson(['message' => 'Not Found.']);
    }
}
