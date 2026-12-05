@extends('layouts.app')

@section('title', 'Publicar habitación')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Publicar nueva habitación</h1>
    <p class="text-sm text-slate-500 mb-6">Indica las condiciones de la estancia y el sector profesional afín.</p>

    <form method="POST" action="{{ route('rooms.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Título del anuncio</label>
            <input id="title" name="title" type="text" value="{{ old('title') }}" required
                   placeholder="Ej. Habitación exterior en El Palo para profesional sanitario"
                   class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="city" class="block text-sm font-medium text-slate-700 mb-1">Ciudad</label>
                <input id="city" name="city" type="text" value="{{ old('city', 'Málaga') }}" required
                       class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label for="district" class="block text-sm font-medium text-slate-700 mb-1">Barrio / Zona</label>
                <input id="district" name="district" type="text" value="{{ old('district') }}" placeholder="Ej. Teatinos, Centro..."
                       class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label for="monthly_price" class="block text-sm font-medium text-slate-700 mb-1">Precio mensual (€)</label>
                <input id="monthly_price" name="monthly_price" type="number" step="0.01" min="50" value="{{ old('monthly_price') }}" required
                       class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label for="sector_id" class="block text-sm font-medium text-slate-700 mb-1">Sector profesional preferente</label>
            <select id="sector_id" name="sector_id" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none">
                <option value="">-- Cualquier sector --</option>
                @foreach ($sectors as $sector)
                    <option value="{{ $sector->id }}" @selected(old('sector_id') == $sector->id)>
                        {{ $sector->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Descripción y normas de convivencia</label>
            <textarea id="description" name="description" rows="4" required
                      placeholder="Detalla servicios incluidos, horarios, perfil buscado y estancia mínima/máxima..."
                      class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('rooms.index') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                Cancelar
            </a>
            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                Publicar anuncio
            </button>
        </div>
    </form>
</div>
@endsection