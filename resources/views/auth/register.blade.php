@extends('layouts.app')

@section('title', 'Registro')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl border border-petroleo/15 p-6 md:p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-tinta mb-1">Crear cuenta en Rooms-Match</h1>
    <p class="text-sm text-tinta/70 mb-4">Elige tu rol y tu sector profesional para empezar.</p>

    <p class="text-xs text-tinta bg-coral/10 border border-coral/30 rounded-lg px-3 py-2 mb-5">
        <span class="font-semibold text-coral">Aviso:</span> utiliza únicamente datos ficticios de prueba; no introduzcas datos personales reales.
    </p>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-tinta mb-1">Nombre completo</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                   class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm focus:border-petroleo focus:outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-tinta mb-1">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm focus:border-petroleo focus:outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-tinta mb-1">Contraseña (mín. 8 caracteres)</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm focus:border-petroleo focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-tinta mb-1">Repetir contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm focus:border-petroleo focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="role" class="block text-sm font-medium text-tinta mb-1">Rol en la plataforma</label>
                <select id="role" name="role" required
                        class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm bg-white focus:border-petroleo focus:outline-none">
                    <option value="inquilino" @selected(old('role', 'inquilino') === 'inquilino')>Inquilino (busco habitación)</option>
                    <option value="propietario" @selected(old('role') === 'propietario')>Propietario (ofrezco habitación)</option>
                </select>
            </div>

            <div>
                <label for="sector_id" class="block text-sm font-medium text-tinta mb-1">Sector profesional</label>
                <select id="sector_id" name="sector_id"
                        class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm bg-white focus:border-petroleo focus:outline-none">
                    <option value="">-- Selecciona un sector --</option>
                    @foreach ($sectors as $sector)
                        <option value="{{ $sector->id }}" @selected(old('sector_id') == $sector->id)>
                            {{ $sector->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="city" class="block text-sm font-medium text-tinta mb-1">Ciudad / Zona de interés (opcional)</label>
            <input id="city" name="city" type="text" value="{{ old('city') }}" placeholder="Ej. Málaga, Marbella, Fuengirola..."
                   class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm focus:border-petroleo focus:outline-none">
        </div>

        <div>
            <label for="bio" class="block text-sm font-medium text-tinta mb-1">Presentación breve (bio) (opcional)</label>
            <textarea id="bio" name="bio" rows="2" placeholder="Cuéntanos tu horario habitual, estilo de convivencia o tipo de estancia..."
                      class="w-full rounded-lg border-petroleo/25 border px-3 py-2 text-sm focus:border-petroleo focus:outline-none">{{ old('bio') }}</textarea>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-xl bg-petroleo hover:bg-petroleo-dark text-white font-semibold text-sm">
            Registrarse
        </button>
    </form>

    <p class="mt-4 text-center text-sm text-tinta/80">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="text-petroleo font-semibold hover:text-coral hover:underline">Inicia sesión</a>
    </p>
</div>
@endsection