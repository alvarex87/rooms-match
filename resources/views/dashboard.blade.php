@extends('layouts.app')

@section('title', 'Panel principal')

@section('content')
@php($user = auth()->user())

<div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-indigo-600 mb-1">
                Panel de {{ ucfirst($user->role) }}
            </p>
            <h1 class="text-2xl font-bold text-slate-900">¡Hola, {{ $user->name }}!</h1>
        </div>
        <a href="{{ route('profile.edit') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold">
            Editar mi perfil
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <span class="text-xs text-slate-500 block">Rol asignado</span>
            <span class="text-base font-bold text-slate-900">{{ ucfirst($user->role) }}</span>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <span class="text-xs text-slate-500 block">Sector profesional</span>
            <span class="text-base font-bold text-slate-900">{{ $user->sector?->name ?? 'Sin asignar' }}</span>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <span class="text-xs text-slate-500 block">Ciudad</span>
            <span class="text-base font-bold text-slate-900">{{ $user->city ?? 'No especificada' }}</span>
        </div>
    </div>

    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700">
        <p class="font-semibold text-slate-900 mb-1">Presentación (bio)</p>
        <p>{{ $user->bio ?: 'Aún no has añadido una presentación en tu perfil.' }}</p>
    </div>
</div>
@endsection