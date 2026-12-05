@extends('layouts.app')

@section('title', 'Acceso denegado (403)')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl border border-petroleo/15 p-8 md:p-10 shadow-sm text-center space-y-5">
    <div class="w-16 h-16 mx-auto rounded-2xl bg-coral/15 text-coral flex items-center justify-center">
        <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M4.93 19h14.14c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.2 16c-.77 1.33.19 3 1.73 3z" />
        </svg>
    </div>

    <p class="text-sm font-extrabold uppercase tracking-widest text-coral">
        Error 403 · Acceso restringido
    </p>

    <h1 class="text-3xl font-extrabold text-tinta">
        No tienes permisos para acceder a esta sección
    </h1>

    <p class="text-base text-tinta/80 leading-relaxed">
        {{ $exception->getMessage() ?: 'Tu rol actual no tiene autorización para ver esta ruta. Si crees que es un error, revisa tu sesión o vuelve a tu panel.' }}
    </p>

    <div class="pt-2 flex flex-wrap items-center justify-center gap-3">
        @auth
            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl bg-petroleo hover:bg-petroleo-dark text-white font-semibold text-sm">
                Volver a mi panel
            </a>
        @else
            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl bg-petroleo hover:bg-petroleo-dark text-white font-semibold text-sm">
                Iniciar sesión
            </a>
        @endauth
        <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-xl bg-crema hover:bg-petroleo/10 text-tinta border border-petroleo/20 font-semibold text-sm">
            Ir al inicio
        </a>
    </div>
</div>
@endsection