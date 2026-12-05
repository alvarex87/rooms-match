@extends('layouts.app')

@section('title', 'Registro')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <h1 class="text-2xl font-bold text-slate-900 mb-1">Crear cuenta en Rooms-Match</h1>
    <p class="text-sm text-slate-500 mb-6">Elige tu rol y tu sector profesional para empezar.</p>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nombre completo</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required
                   class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña (mín. 8 caracteres)</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Repetir contraseña</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                       class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Rol en la plataforma</label>
                <select id="role" name="role" required
                        class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none">
                    <option value="inquilino" @selected(old('role', 'inquilino') === 'inquilino')>Inquilino (busco habitación)</option>
                    <option value="propietario" @selected(old('role') === 'propietario')>Propietario (ofrezco habitación)</option>
                </select>
            </div>

            <div>
                <label for="sector_id" class="block text-sm font-medium text-slate-700 mb-1">Sector profesional</label>
                <select id="sector_id" name="sector_id"
                        class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm bg-white focus:border-indigo-500 focus:outline-none">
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
            <label for="city" class="block text-sm font-medium text-slate-700 mb-1">Ciudad / Zona de interés</label>
            <input id="city" name="city" type="text" value="{{ old('city') }}" placeholder="Ej. Málaga, Marbella, Fuengirola..."
                   class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        </div>

        <div>
            <label for="bio" class="block text-sm font-medium text-slate-700 mb-1">Presentación breve (bio)</label>
            <textarea id="bio" name="bio" rows="3" placeholder="Cuéntanos tu horario habitual, estilo de convivencia o tipo de estancia..."
                      class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('bio') }}</textarea>
        </div>

        <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm">
            Registrarse
        </button>
    </form>

    <p class="mt-5 text-center text-sm text-slate-600">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Inicia sesión</a>
    </p>
    <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mb-6">
    Aviso: utiliza únicamente datos ficticios de prueba; no introduzcas datos personales reales.
</p>
</div>
@endsection