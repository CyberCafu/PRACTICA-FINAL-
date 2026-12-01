<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('admin.tickets.index') }}" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">← Todas las solicitudes</a>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $ticket->title }}</h1>
        </div>
    </x-slot>
    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-8 sm:px-6 lg:grid-cols-3 lg:px-8">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2 sm:p-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            <div class="flex flex-wrap gap-2">
                <span class="rounded-full bg-indigo-50 px-3 py-1 text-sm font-semibold text-indigo-800">{{ \App\Models\SupportTicket::STATUSES[$ticket->status] }}</span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">{{ \App\Models\SupportTicket::CATEGORIES[$ticket->category] }}</span>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-sm font-medium text-slate-700">Prioridad {{ \App\Models\SupportTicket::PRIORITIES[$ticket->priority] }}</span>
            </div>
            <h2 class="mt-8 text-sm font-semibold uppercase tracking-wide text-slate-500">Descripción del problema</h2>
            <p class="mt-3 whitespace-pre-line leading-7 text-slate-800">{{ $ticket->description }}</p>
            <p class="mt-8 border-t border-slate-100 pt-5 text-sm text-slate-500">Registrada el {{ $ticket->created_at->format('d/m/Y H:i') }} · Actualizada {{ $ticket->updated_at->diffForHumans() }}</p>
        </section>

        <aside class="space-y-5">
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Datos del solicitante</h2>
                <p class="mt-4 font-medium text-slate-800">{{ $ticket->user->name }}</p>
                <a href="mailto:{{ $ticket->user->email }}" class="mt-1 block text-sm text-indigo-700 hover:text-indigo-900">{{ $ticket->user->email }}</a>
            </section>
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-900">Actualizar estado</h2>
                <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" class="mt-4 space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status" class="block text-sm font-medium text-slate-700">Estado de la solicitud</label>
                        <select id="status" name="status" required class="mt-1.5 block w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach (\App\Models\SupportTicket::STATUSES as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $ticket->status) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Guardar estado</button>
                </form>
            </section>
        </aside>
    </div>
</x-app-layout>
