<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm text-slate-500">Administración institucional</p>
            <h1 class="text-2xl font-bold text-slate-900">Todas las solicitudes</h1>
        </div>
    </x-slot>
    <div class="mx-auto max-w-7xl space-y-7 px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (['Total' => $counts->sum(), 'Pendiente' => $counts->get('pendiente', 0), 'En proceso' => $counts->get('en_proceso', 0), 'Resuelto' => $counts->get('resuelto', 0)] as $label => $count)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ $count }}</p>
                </div>
            @endforeach
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="font-semibold text-slate-900">Solicitudes registradas</h2>
                    <p class="mt-1 text-sm text-slate-500">Consulta los datos del solicitante y actualiza cada estado.</p>
                </div>
                <form method="GET" action="{{ route('admin.tickets.index') }}" class="flex items-center gap-2">
                    <label for="status" class="sr-only">Filtrar por estado</label>
                    <select id="status" name="status" class="rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="">Todos los estados</option>
                        @foreach (\App\Models\SupportTicket::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected($statusFilter === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700">Filtrar</button>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 sm:px-6">Solicitud</th>
                            <th class="px-5 py-3">Solicitante</th>
                            <th class="px-5 py-3">Prioridad</th>
                            <th class="px-5 py-3">Estado</th>
                            <th class="px-5 py-3">Fecha</th>
                            <th class="px-5 py-3"><span class="sr-only">Acciones</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($tickets as $ticket)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 sm:px-6">
                                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="font-semibold text-slate-900 hover:text-indigo-700">{{ $ticket->title }}</a>
                                    <p class="mt-1 text-xs text-slate-500">{{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-slate-800">{{ $ticket->user->name }}</p>
                                    <p class="mt-1 text-xs text-slate-500">{{ $ticket->user->email }}</p>
                                </td>
                                <td class="px-5 py-4 text-slate-700">{{ \App\Models\SupportTicket::PRIORITIES[$ticket->priority] }}</td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] }}</span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $ticket->created_at->format('d/m/Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="font-semibold text-indigo-700 hover:text-indigo-900">Gestionar →</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-12 text-center text-slate-500">No hay solicitudes para este filtro.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($tickets->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $tickets->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
