<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = $request->user()
            ->supportTickets()
            ->latest()
            ->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('tickets.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'category' => ['required', 'in:'.implode(',', array_keys(SupportTicket::CATEGORIES))],
            'priority' => ['required', 'in:'.implode(',', array_keys(SupportTicket::PRIORITIES))],
        ]);

        $request->user()->supportTickets()->create($validated);

        return redirect()->route('tickets.index')->with('success', 'La solicitud se registró correctamente.');
    }

    public function show(SupportTicket $ticket, Request $request): View
    {
        $this->authorizeOwner($ticket, $request);

        return view('tickets.show', compact('ticket'));
    }

    public function edit(SupportTicket $ticket, Request $request): View
    {
        $this->authorizeOwner($ticket, $request);

        return view('tickets.edit', compact('ticket'));
    }

    public function update(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $this->authorizeOwner($ticket, $request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'category' => ['required', 'in:'.implode(',', array_keys(SupportTicket::CATEGORIES))],
            'priority' => ['required', 'in:'.implode(',', array_keys(SupportTicket::PRIORITIES))],
        ]);

        $ticket->update($validated);

        return redirect()->route('tickets.show', $ticket)->with('success', 'La solicitud se actualizó correctamente.');
    }

    public function destroy(SupportTicket $ticket, Request $request): RedirectResponse
    {
        $this->authorizeOwner($ticket, $request);

        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'La solicitud se eliminó correctamente.');
    }

    private function authorizeOwner(SupportTicket $ticket, Request $request): void
    {
        abort_unless((int) $ticket->user_id === (int) $request->user()->id, 403);
    }
}
