<div class="space-y-5">
    <div>
        <label for="title" class="block text-sm font-semibold text-slate-700">Título</label>
        <input id="title" name="title" type="text" value="{{ old('title', $ticket?->title) }}" required maxlength="255" class="mt-1.5 block w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('title') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-semibold text-slate-700">Descripción del problema</label>
        <textarea id="description" name="description" rows="6" required maxlength="10000" class="mt-1.5 block w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $ticket?->description) }}</textarea>
        @error('description') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="category" class="block text-sm font-semibold text-slate-700">Categoría</label>
            <select id="category" name="category" required class="mt-1.5 block w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Selecciona una categoría</option>
                @foreach (\App\Models\SupportTicket::CATEGORIES as $value => $label)
                    <option value="{{ $value }}" @selected(old('category', $ticket?->category) === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('category') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="priority" class="block text-sm font-semibold text-slate-700">Prioridad</label>
            <select id="priority" name="priority" required class="mt-1.5 block w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @foreach (\App\Models\SupportTicket::PRIORITIES as $value => $label)
                    <option value="{{ $value }}" @selected(old('priority', $ticket?->priority ?? 'media') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('priority') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
