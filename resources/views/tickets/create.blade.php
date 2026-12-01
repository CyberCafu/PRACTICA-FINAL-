<x-app-layout>
    <x-slot name="header">
        <div>
            <a href="{{ route('tickets.index') }}" class="text-sm font-medium text-indigo-700 hover:text-indigo-900">← Mis solicitudes</a>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Nueva solicitud</h1>
        </div>
    </x-slot>
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('tickets.store') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            @csrf
            @include('tickets._form', ['ticket' => null])
            <div class="mt-7 flex justify-end gap-3">
                <a href="{{ route('tickets.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancelar</a>
                <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">Registrar solicitud</button>
            </div>
        </form>
    </div>
</x-app-layout>
