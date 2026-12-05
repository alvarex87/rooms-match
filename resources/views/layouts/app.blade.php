<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rooms-Match') — Alquiler de habitaciones por afinidad sectorial</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        petroleo: '#0F4C5C',
                        'petroleo-dark': '#0A3642',
                        coral: '#E36414',
                        'coral-dark': '#C2520E',
                        crema: '#FFF8F0',
                        tinta: '#2B2D42',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-crema text-tinta min-h-screen flex flex-col">
    <nav class="bg-white border-b border-petroleo/15">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="text-xl font-bold text-petroleo tracking-tight">
                Rooms-Match
            </a>

            <div class="flex items-center gap-4 text-sm font-medium">
                @auth
                    @if (auth()->user()->role === 'administrador')
                        <a href="{{ route('admin.index') }}" class="text-tinta hover:text-petroleo">Admin</a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="text-tinta hover:text-petroleo">Panel</a>
                    <a href="{{ route('profile.edit') }}" class="text-tinta hover:text-petroleo">Mi perfil</a>
                    <span class="px-2.5 py-1 rounded-full bg-petroleo/10 text-petroleo text-xs font-semibold">
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-crema hover:bg-petroleo/10 text-tinta border border-petroleo/20">
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-tinta hover:text-petroleo">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-petroleo hover:bg-petroleo-dark text-white">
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

    <footer class="bg-white border-t border-petroleo/15 py-4 text-center text-xs text-tinta/75 space-x-3">
        <span>Rooms-Match · Proyecto de Desarrollo de Aplicaciones Web (DAW)</span>
        <a href="{{ route('privacy') }}" class="underline text-petroleo hover:text-coral">Política de privacidad</a>
    </footer>
</body>
</html>