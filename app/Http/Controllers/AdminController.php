<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:'.implode(',', array_keys(SupportTicket::STATUSES))],
        ]);

        $tickets = SupportTicket::with('user')
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = SupportTicket::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.tickets.index', [
            'tickets' => $tickets,
            'counts' => $counts,
            'statusFilter' => $validated['status'] ?? '',
        ]);
    }

    public function show(SupportTicket $ticket): View
    {
        $ticket->load('user');

        return view('admin.tickets.show', compact('ticket'));
    }

    public function updateStatus(Request $request, SupportTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(SupportTicket::STATUSES))],
        ]);

        $ticket->update($validated);

        return redirect()->route('admin.tickets.show', $ticket)
            ->with('success', 'El estado de la solicitud se actualizó correctamente.');
    }
}
