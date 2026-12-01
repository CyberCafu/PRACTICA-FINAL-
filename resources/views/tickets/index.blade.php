<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Mesa de ayuda</p>
                <h1 class="text-2xl font-bold text-slate-900">Mis solicitudes</h1>
            </div>
            <a href="{{ route('tickets.create') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Nueva solicitud</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="font-semibold text-slate-900">Historial de solicitudes</h2>
                <p class="mt-1 text-sm text-slate-500">Solo tú puedes consultar y administrar estas solicitudes.</p>
            </div>
            @forelse ($tickets as $ticket)
                <div class="flex flex-col gap-4 border-b border-slate-100 px-5 py-5 last:border-0 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="font-semibold text-slate-900">{{ $ticket->title }}</h3>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] }}</span>
                        </div>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $ticket->description }}</p>
                        <p class="mt-2 text-xs text-slate-500">{{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] }} · Prioridad {{ \App\Models\SupportTicket::PRIORITIES[$ticket->priority] }} · {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <a href="{{ route('tickets.show', $ticket) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Ver detalle</a>
                        <a href="{{ route('tickets.edit', $ticket) }}" class="rounded-lg border border-indigo-200 px-3 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-50">Editar</a>
                        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('¿Eliminar esta solicitud? Esta acción no se puede deshacer.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 px-3 py-2 text-sm font-medium text-rose-700 hover:bg-rose-50">Eliminar</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-indigo-50 text-indigo-600">?</div>
                    <p class="mt-4 font-semibold text-slate-900">No hay solicitudes todavía</p>
                    <p class="mt-1 text-sm text-slate-500">Cuando registres una solicitud, aparecerá aquí.</p>
                    <a href="{{ route('tickets.create') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Crear solicitud</a>
                </div>
            @endforelse
            @if ($tickets->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $tickets->links() }}</div>
            @endif
        </section>
    </div>
</x-app-layout>
