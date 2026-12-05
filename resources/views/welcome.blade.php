@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
<div class="bg-white rounded-2xl border border-petroleo/15 p-8 md:p-12 shadow-sm">
    <div class="max-w-3xl">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-petroleo/10 text-petroleo mb-4">
            Málaga · Costa del Sol · Alquiler por afinidad laboral
        </span>
        <h1 class="text-3xl md:text-4xl font-extrabold text-tinta leading-tight mb-4">
            Encuentra habitación y compañeros de piso que comparten tu ritmo y sector profesional
        </h1>
        <p class="text-tinta/80 text-base md:text-lg mb-6">
            Rooms-Match conecta sanitarios, funcionarios, estudiantes y opositores —junto a otros profesionales
            y perfiles de teletrabajo— con propietarios que buscan convivencia estable y horarios compatibles.
        </p>

        <div class="flex flex-wrap gap-3 mb-8">
            @auth
                <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-petroleo hover:bg-petroleo-dark text-white font-semibold">
                    Ir a mi panel
                </a>
                <a href="{{ route('profile.edit') }}" class="px-5 py-2.5 rounded-xl bg-crema hover:bg-petroleo/10 text-tinta border border-petroleo/20 font-semibold">
                    Editar perfil
                </a>
            @else
                <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-petroleo hover:bg-petroleo-dark text-white font-semibold">
                    Crear cuenta gratis
                </a>
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-crema hover:bg-petroleo/10 text-tinta border border-petroleo/20 font-semibold">
                    Iniciar sesión
                </a>
            @endauth
        </div>

        <div>
            <h2 class="text-xs font-bold uppercase tracking-wider text-coral mb-3">
                Sectores profesionales disponibles
            </h2>
            <div class="flex flex-wrap gap-2">
                @foreach ($sectors as $sector)
                    <span class="px-3 py-1.5 rounded-lg bg-crema border border-petroleo/15 text-tinta text-sm font-medium">
                        {{ $sector->name }}
                    </span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection