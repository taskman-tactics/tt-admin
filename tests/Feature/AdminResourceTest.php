<?php

namespace Tests\Feature;

use App\Filament\Resources\Admins\Pages\CreateAdmin;
use App\Filament\Resources\Admins\Pages\ListAdmins;
use App\Models\Admin;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AdminResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_can_be_created_with_a_password(): void
    {
        $this->actingAs(Admin::factory()->create());

        Livewire::test(CreateAdmin::class)
            ->fillForm([
                'name' => 'New Admin',
                'email' => 'new-admin@example.com',
                'password' => 'secret-pass',
                'password_confirmation' => 'secret-pass',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $admin = Admin::query()->where('email', 'new-admin@example.com')->firstOrFail();

        $this->assertTrue(Hash::check('secret-pass', $admin->password));
    }

    public function test_an_admin_cannot_delete_themselves(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin);

        $this->assertFalse($admin->can('delete', $admin));

        Livewire::test(ListAdmins::class)
            ->assertTableActionHidden('delete', $admin);

        $this->assertModelExists($admin);
    }

    public function test_an_admin_who_approved_an_event_cannot_be_deleted(): void
    {
        $actor = Admin::factory()->create();
        $approver = Admin::factory()->create();
        $this->actingAs($actor);
        $event = Event::factory()->pendingAttack()->create();
        $this->assertTrue($event->approve($approver));

        $this->assertFalse($actor->can('delete', $approver));
        $this->assertModelExists($approver);
    }

    public function test_an_unused_admin_can_be_deleted(): void
    {
        $actor = Admin::factory()->create();
        $other = Admin::factory()->create();
        $this->actingAs($actor);

        Livewire::test(ListAdmins::class)
            ->callTableAction('delete', $other);

        $this->assertModelMissing($other);
        $this->assertModelExists($actor);
    }
}
