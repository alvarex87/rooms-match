@extends('layouts.app')

@section('title', $room->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('rooms.index') }}" class="text-sm font-semibold text-indigo-600 hover:underline">
        ← Volver al listado de habitaciones
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm mb-6">
    <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                {{ $room->city }}{{ $room->district ? ' · ' . $room->district : '' }}
            </span>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">{{ $room->title }}</h1>
        </div>
        <div class="text-2xl font-extrabold text-slate-900">
            {{ number_format((float) $room->monthly_price, 0) }} € <span class="text-sm font-normal text-slate-500">/ mes</span>
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-2 mb-6">
        <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
            Sector preferente: {{ $room->sector?->name ?? 'Cualquier sector' }}
        </span>
        <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">
            Propietario: {{ $room->owner->name }}
        </span>
        @if ($isSameSector)
            <span class="px-3 py-1 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">
                Afinidad alta: compartís sector profesional
            </span>
        @endif
    </div>

    <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $room->description }}</p>
</div>

@auth
    @if (auth()->user()->role === 'inquilino' && (int) auth()->id() !== (int) $room->user_id)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm mb-6">
            <h2 class="text-lg font-bold text-slate-900 mb-2">Solicitar habitación (Match)</h2>

            @if ($existingRequest)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                    <p class="font-semibold text-slate-800">
                        Ya enviaste una solicitud · Estado actual:
                        <span class="uppercase font-bold text-indigo-700">{{ $existingRequest->status }}</span>
                    </p>
                    <p class="text-slate-600 mt-1">"{{ $existingRequest->message }}"</p>
                </div>
            @else
                <form method="POST" action="{{ route('rooms.requests.store', $room) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label for="message" class="block text-sm font-medium text-slate-700 mb-1">
                            Mensaje de presentación para el propietario
                        </label>
                        <textarea id="message" name="message" rows="3" required
                                  placeholder="Indica tu puesto/sector, turno habitual o fecha prevista de entrada..."
                                  class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('message') }}</textarea>
                    </div>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
                        Enviar solicitud de match
                    </button>
                </form>
            @endif
        </div>
    @endif

    @if (in_array(auth()->user()->role, ['propietario', 'administrador'], true) && ((int) auth()->id() === (int) $room->user_id || auth()->user()->role === 'administrador'))
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Solicitudes recibidas ({{ $room->requests->count() }})</h2>

            @if ($room->requests->isEmpty())
                <p class="text-sm text-slate-500">Aún no hay solicitudes para esta habitación.</p>
            @else
                <div class="space-y-4">
                    @foreach ($room->requests as $req)
                        @php
                            $tenantMatch = $req->tenant->sector_id && $room->sector_id && (int) $req->tenant->sector_id === (int) $room->sector_id;
                        @endphp
                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex flex-wrap items-center justify-between gap-4">
                            <div class="max-w-2xl">
                                <div class="flex flex-wrap items-center gap-2 mb-1">
                                    <span class="font-bold text-slate-900">{{ $req->tenant->name }}</span>
                                    <span class="text-xs text-slate-500">({{ $req->tenant->sector?->name ?? 'Sin sector' }})</span>
                                    @if ($tenantMatch)
                                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-xs font-bold">
                                            Mismo sector
                                        </span>
                                    @endif
                                    <span class="px-2 py-0.5 rounded bg-indigo-100 text-indigo-800 text-xs font-semibold uppercase">
                                        {{ $req->status }}
                                    </span>
                                </div>
                                <p class="text-sm text-slate-700">"{{ $req->message }}"</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('requests.update', $req) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="aceptada">
                                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                        Aceptar
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('requests.update', $req) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rechazada">
                                    <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                                        Rechazar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
@else
    <div class="bg-white rounded-2xl border border-slate-200 p-6 text-sm text-slate-600">
        <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Inicia sesión</a>
        o <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">crea una cuenta</a> para enviar una solicitud de habitación.
    </div>
@endauth
@endsection