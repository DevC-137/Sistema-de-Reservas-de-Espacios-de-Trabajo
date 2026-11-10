<!DOCTYPE html>
<html lang="es">
<head>
    @include('partials.head', ['title' => trim($__env->yieldContent('title')) ?: ($title ?? null)])
</head>
<body class="font-sans antialiased">
    @include('partials.navbar')

    <main class="mx-auto max-w-6xl px-6 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg b-ok px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <footer class="mt-16 border-t border-line">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-6 py-8 text-sm text-mute sm:flex-row sm:items-center sm:justify-between">
            <div class="flex gap-4">
                <a href="{{ route('catalogo.index') }}" class="hover:underline">Catálogo</a>
                <a href="{{ route('reservas.index') }}" class="hover:underline">Mis reservas</a>
                @auth
                    @if (auth()->user()->esAdministrador())
                        <a href="{{ route('espacios.index') }}" class="hover:underline">Administración</a>
                    @endif
                @endauth
            </div>
        </div>
    </footer>
</body>
</html>
