<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rooms-Match') — Alquiler de habitaciones por afinidad sectorial</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600 tracking-tight">
                Rooms-Match
            </a>

            <div class="flex items-center gap-4 text-sm font-medium">
                @auth
                    @if (auth()->user()->role === 'administrador')
                        <a href="{{ route('admin.index') }}" class="text-slate-700 hover:text-indigo-600">Admin</a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="text-slate-700 hover:text-indigo-600">Panel</a>
                    <a href="{{ route('profile.edit') }}" class="text-slate-700 hover:text-indigo-600">Mi perfil</a>
                    <span class="px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold">
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-700 hover:text-indigo-600">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white">
                        Registrarse
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold mb-1">Revisa los datos introducidos:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-500 space-x-3">
        <span>Rooms-Match · Proyecto de Desarrollo de Aplicaciones Web (DAW)</span>
        <a href="{{ route('privacy') }}" class="underline hover:text-indigo-700">Política de privacidad</a>
    </footer>
</body>
</html>