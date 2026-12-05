@extends('layouts.app')

@section('title', 'Habitaciones disponibles')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Habitaciones disponibles</h1>
        <p class="text-sm text-slate-500">Filtra por ciudad o sector profesional para encontrar afinidad de convivencia.</p>
    </div>

    @auth
        @if (in_array(auth()->user()->role, ['propietario', 'administrador'], true))
            <a href="{{ route('rooms.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                + Publicar habitación
            </a>
        @endif
    @endauth
</div>

<form method="GET" action="{{ route('rooms.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3 shadow-sm">
    <div>
        <label for="city" class="block text-xs font-semibold text-slate-600 mb-1">Ciudad</label>
        <input id="city" name="city" type="text" value="{{ request('city') }}" placeholder="Ej. Málaga, Marbella..."
               class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
    </div>

    <div>
        <label for="sector_id" class="block text-xs font-semibold text-slate-600 mb-1">Sector preferente</label>
        <select id="sector_id" name="sector_id" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none">
            <option value="">Todos los sectores</option>
            @foreach ($sectors as $sector)
                <option value="{{ $sector->id }}" @selected(request('sector_id') == $sector->id)>
                    {{ $sector->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2 flex items-end gap-2">
        <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
            Filtrar
        </button>
        <a href="{{ route('rooms.index') }}" class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
            Limpiar
        </a>
    </div>
</form>

@if ($rooms->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
        No se han encontrado habitaciones con los filtros seleccionados.
    </div>
@else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($rooms as $room)
            @php
                $isMatch = $user && $user->sector_id && $room->sector_id && (int) $user->sector_id === (int) $room->sector_id;
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="text-xs font-semibold text-indigo-600">
                            {{ $room->city }}{{ $room->district ? ' · ' . $room->district : '' }}
                        </span>
                        <span class="text-base font-extrabold text-slate-900">
                            {{ number_format((float) $room->monthly_price, 0) }} €/mes
                        </span>
                    </div>

                    <h2 class="text-lg font-bold text-slate-900 mb-2">{{ $room->title }}</h2>
                    <p class="text-sm text-slate-600 mb-4 line-clamp-3">{{ $room->description }}</p>
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                            {{ $room->sector?->name ?? 'Cualquier sector' }}
                        </span>
                        @if ($isMatch)
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">
                                Match de sector
                            </span>
                        @endif
                    </div>

                    <a href="{{ route('rooms.show', $room) }}" class="block w-full text-center py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold">
                        Ver detalle y solicitar
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection