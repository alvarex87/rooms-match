@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-petroleo/15 p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-tinta mb-1">Iniciar sesión</h1>
    <p class="text-sm text-tinta/70 mb-6">Accede a tu cuenta de Rooms-Match.</p>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-tinta mb-1">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm focus:border-petroleo focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-tinta mb-1">Contraseña</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm focus:border-petroleo focus:outline-none">
        </div>

        <div class="flex items-center justify-between text-sm">
            <label class="inline-flex items-center gap-2 text-tinta/80">
                <input type="checkbox" name="remember" class="rounded border-petroleo/30 accent-petroleo">
                Recordar sesión
            </label>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-xl bg-petroleo hover:bg-petroleo-dark text-white font-semibold text-sm">
            Entrar
        </button>
    </form>

    <div class="mt-6 p-3.5 rounded-xl bg-crema border border-petroleo/15 text-xs text-tinta/85 space-y-1">
        <p class="font-semibold text-petroleo">Cuentas de prueba cargadas por seeder:</p>
        <p>Admin: <span class="font-mono">admin@roomsmatch.es</span> / <span class="font-mono">Admin1234!</span></p>
        <p>Propietario: <span class="font-mono">propietario@roomsmatch.es</span> / <span class="font-mono">Propietario1234!</span></p>
        <p>Inquilino: <span class="font-mono">inquilino@roomsmatch.es</span> / <span class="font-mono">Inquilino1234!</span></p>
    </div>
</div>
@endsection