<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_authenticated_users_can_visit_the_admin_panel(): void
    {
        $user = Admin::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/');

        $response->assertOk();
    }
}
