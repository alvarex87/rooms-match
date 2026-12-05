@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-8 md:p-12 shadow-sm">
    <div class="max-w-3xl">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 mb-4">
            Málaga · Costa del Sol · Alquiler por afinidad laboral
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 leading-tight mb-4">
            Encuentra habitación y compañeros de piso que comparten tu ritmo y sector profesional
        </h1>
        <p class="text-slate-600 text-base md:text-lg mb-6">
            Rooms-Match conecta trabajadores desplazados y profesionales de media estancia con propietarios
            que buscan convivencia estable, horarios compatibles y perfiles afines.
        </p>

        <div class="flex flex-wrap gap-3 mb-8">
            @auth
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold">
                    Ir a mi panel
                </a>
                <a href="{{ route('profile.edit') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold">
                    Editar perfil
                </a>
            @else
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold">
                    Crear cuenta gratis
                </a>
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold">
                    Iniciar sesión
                </a>
            @endauth
        </div>

        <div>
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                Sectores profesionales disponibles
            </h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($sectors as $sector)
                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-sm font-medium">
                        {{ $sector->name }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection