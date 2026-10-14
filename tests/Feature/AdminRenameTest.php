<?php

namespace Tests\Feature;

use App\Models\Admin;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminRenameTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_still_works_with_the_admin_factory(): void
    {
        $admin = Admin::factory()->create();

        Livewire::test(Login::class)
            ->fillForm([
                'email' => $admin->email,
                'password' => 'password',
            ])
            ->call('authenticate')
            ->assertHasNoFormErrors()
            ->assertRedirect('/');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_guests_are_redirected_from_the_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('filament.admin.auth.login'));
    }

    public function test_authenticated_admins_can_visit_the_dashboard(): void
    {
        $this->actingAs(Admin::factory()->create());

        $this->get('/')->assertOk();
    }

    public function test_auth_provider_model_is_admin(): void
    {
        $this->assertSame(Admin::class, config('auth.providers.users.model'));
    }
}
