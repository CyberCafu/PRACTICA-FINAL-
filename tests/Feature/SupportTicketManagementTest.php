<?php

namespace Tests\Feature;

use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportTicketManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_and_manage_their_own_ticket(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('tickets.create'))->assertOk();

        $this->actingAs($user)->post(route('tickets.store'), [
            'title' => 'No funciona el proyector',
            'description' => 'El proyector del aula no enciende.',
            'category' => 'hardware',
            'priority' => 'alta',
        ])->assertRedirect(route('tickets.index'));

        $ticket = SupportTicket::query()->sole();

        $this->assertSame($user->id, $ticket->user_id);
        $this->assertSame('pendiente', $ticket->status);

        $this->actingAs($user)->get(route('tickets.show', $ticket))->assertOk();
        $this->actingAs($user)->get(route('tickets.edit', $ticket))->assertOk();

        $this->actingAs($user)->put(route('tickets.update', $ticket), [
            'title' => 'Proyector del aula',
            'description' => 'El proyector sigue sin encender.',
            'category' => 'hardware',
            'priority' => 'media',
        ])->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('support_tickets', [
            'id' => $ticket->id,
            'title' => 'Proyector del aula',
            'priority' => 'media',
            'status' => 'pendiente',
        ]);

        $this->actingAs($user)->delete(route('tickets.destroy', $ticket))
            ->assertRedirect(route('tickets.index'));

        $this->assertDatabaseMissing('support_tickets', ['id' => $ticket->id]);
    }

    public function test_user_cannot_view_edit_or_delete_another_users_ticket(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $ticket = $this->makeTicket($owner);

        $this->actingAs($otherUser)
            ->get(route('tickets.show', $ticket))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->get(route('tickets.edit', $ticket))
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->delete(route('tickets.destroy', $ticket))
            ->assertForbidden();

        $this->assertDatabaseHas('support_tickets', ['id' => $ticket->id]);
    }

    public function test_admin_can_filter_all_tickets_and_update_their_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create();
        $ticket = $this->makeTicket($owner);

        $this->actingAs($admin)
            ->get(route('admin.tickets.index', ['status' => 'pendiente']))
            ->assertOk()
            ->assertSee($ticket->title)
            ->assertSee($owner->email);

        $this->actingAs($admin)
            ->patch(route('admin.tickets.status', $ticket), ['status' => 'resuelto'])
            ->assertRedirect(route('admin.tickets.show', $ticket));

        $this->actingAs($admin)
            ->get(route('admin.tickets.show', $ticket))
            ->assertOk()
            ->assertSee($owner->email);

        $this->assertDatabaseHas('support_tickets', [
            'id' => $ticket->id,
            'status' => 'resuelto',
        ]);
    }

    public function test_regular_user_cannot_access_administration_or_set_ticket_status(): void
    {
        $user = User::factory()->create();
        $ticket = $this->makeTicket($user);

        $this->actingAs($user)
            ->get(route('admin.tickets.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('tickets.update', $ticket), [
                'title' => 'Solicitud propia',
                'description' => 'Descripción válida.',
                'category' => 'software',
                'priority' => 'media',
                'status' => 'resuelto',
            ])
            ->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('support_tickets', [
            'id' => $ticket->id,
            'status' => 'pendiente',
        ]);
    }

    public function test_ticket_form_rejects_invalid_category_and_priority(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from(route('tickets.create'))->post(route('tickets.store'), [
            'title' => 'Solicitud inválida',
            'description' => 'Descripción válida.',
            'category' => 'desconocida',
            'priority' => 'urgente',
        ])->assertSessionHasErrors(['category', 'priority']);

        $this->assertDatabaseCount('support_tickets', 0);
    }

    private function makeTicket(User $user): SupportTicket
    {
        return $user->supportTickets()->create([
            'title' => 'Solicitud de prueba',
            'description' => 'Descripción de prueba.',
            'category' => 'software',
            'priority' => 'media',
        ]);
    }
}
