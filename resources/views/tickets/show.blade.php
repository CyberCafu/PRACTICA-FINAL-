<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <a href="{{ route('tickets.index') }}" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">← Mis solicitudes</a>
                <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $ticket->title }}</h1>
            </div>
            <a href="{{ route('tickets.edit', $ticket) }}" class="rounded-xl border border-indigo-200 px-4 py-2.5 text-sm font-semibold text-indigo-700 hover:bg-indigo-50">Editar solicitud</a>
        </div>
    </x-slot>
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-800">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] }}</span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">{{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] }}</span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">Prioridad {{ \App\Models\SupportTicket::PRIORITIES[$ticket->priority] }}</span>
            </div>
            <div class="mt-8">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-slate-500">Descripción</h2>
                <p class="mt-3 whitespace-pre-line leading-7 text-slate-800">{{ $ticket->description }}</p>
            </div>
            <p class="mt-8 border-t border-slate-100 pt-5 text-sm text-slate-500">Registrada el {{ $ticket->created_at->format('d/m/Y \a \l\a\s H:i') }} · Última actualización {{ $ticket->updated_at->diffForHumans() }}</p>
        </section>
    </div>
</x-app-layout>
