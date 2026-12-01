<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-slate-500">Resumen de cuenta</p>
                <h1 class="text-2xl font-bold text-slate-900">Hola, {{ Auth::user()->name }}</h1>
            </div>
            <a href="{{ route('tickets.create') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">Nueva solicitud</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (['Total' => $ticketTotal, 'Pendiente' => $ticketCounts->get('pendiente', 0), 'En proceso' => $ticketCounts->get('en_proceso', 0), 'Resuelto' => $ticketCounts->get('resuelto', 0)] as $label => $count)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                    <p class="mt-3 text-3xl font-bold text-slate-900">{{ $count }}</p>
                </div>
            @endforeach
        </section>

        @if (Auth::user()->role === 'admin')
            <a href="{{ route('admin.tickets.index') }}" class="flex items-center justify-between rounded-2xl border border-indigo-100 bg-indigo-50 p-5 text-indigo-950 transition hover:bg-indigo-100">
                <div>
                    <p class="font-semibold">Panel administrativo</p>
                    <p class="mt-1 text-sm text-indigo-800">Consulta y gestiona las solicitudes de toda la institución.</p>
                </div>
                <span aria-hidden="true" class="text-xl">→</span>
            </a>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-semibold text-slate-900">Solicitudes recientes</h2>
                    <p class="mt-1 text-sm text-slate-500">Tus últimas solicitudes de soporte.</p>
                </div>
                <a href="{{ route('tickets.index') }}" class="text-sm font-semibold text-indigo-700 hover:text-indigo-900">Ver todas</a>
            </div>
            @forelse ($recentTickets as $ticket)
                <a href="{{ route('tickets.show', $ticket) }}" class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 last:border-0 hover:bg-slate-50 sm:px-6">
                    <div>
                        <p class="font-medium text-slate-900">{{ $ticket->title }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] }} · {{ $ticket->created_at->format('d/m/Y') }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] }}</span>
                </a>
            @empty
                <div class="px-6 py-12 text-center">
                    <p class="font-medium text-slate-800">Aún no tienes solicitudes</p>
                    <p class="mt-1 text-sm text-slate-500">Registra la primera para empezar a dar seguimiento.</p>
                    <a href="{{ route('tickets.create') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Crear solicitud</a>
                </div>
            @endforelse
        </section>
    </div>
</x-app-layout>
