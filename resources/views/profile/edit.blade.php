@extends('layouts.app')

@section('title', 'Editar perfil')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Editar perfil</h1>
    <p class="text-sm text-slate-500 mb-6">Actualiza tus datos de contacto, sector y presentación.</p>

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nombre completo</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                   class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="sector_id" class="block text-sm font-medium text-slate-700 mb-1">Sector profesional</label>
            <select id="sector_id" name="sector_id"
                    class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none">
                <option value="">-- Selecciona un sector --</option>
                @foreach ($sectors as $sector)
                    <option value="{{ $sector->id }}" @selected(old('sector_id', $user->sector_id) == $sector->id)>
                        {{ $sector->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="city" class="block text-sm font-medium text-slate-700 mb-1">Ciudad</label>
            <input id="city" name="city" type="text" value="{{ old('city', $user->city) }}"
                   class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="bio" class="block text-sm font-medium text-slate-700 mb-1">Presentación (bio)</label>
            <textarea id="bio" name="bio" rows="4"
                      class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('bio', $user->bio) }}</textarea>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                Volver
            </a>
            <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                Guardar cambios
            </button>
        </div>
    </form>
</div>
@endsection