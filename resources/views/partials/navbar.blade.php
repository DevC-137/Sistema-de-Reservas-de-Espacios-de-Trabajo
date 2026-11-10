<header class="border-b border-line">
    <div class="mx-auto flex h-20 max-w-6xl items-center justify-between gap-4 px-6">
        <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight text-rausch">WorkSpot</a>

        <nav class="hidden items-center gap-4 rounded-full border border-line py-2 pl-6 pr-6 text-sm shadow-sm md:flex">
            <a href="{{ route('catalogo.index') }}" class="font-semibold hover:text-rausch {{ request()->routeIs('catalogo.*', 'home') ? 'text-rausch' : '' }}">
                Catálogo
            </a>
            <span class="h-5 w-px bg-line"></span>
            <a href="{{ route('reservas.index') }}" class="font-semibold hover:text-rausch {{ request()->routeIs('reservas.*') ? 'text-rausch' : '' }}">
                Mis reservas
            </a>
            <span class="h-5 w-px bg-line"></span>
            <a href="{{ route('pagos.index') }}" class="font-semibold hover:text-rausch {{ request()->routeIs('pagos.*') ? 'text-rausch' : '' }}">
                Pagos
            </a>
        </nav>

        <div class="flex items-center gap-3 text-sm">
            <a href="{{ route('espacios.index') }}" class="hidden font-semibold hover:text-rausch sm:block {{ request()->routeIs('admin.*') ? 'text-rausch' : '' }}">
                Administración
            </a>

            @auth
                <details class="relative" data-dropdown>
                    <summary class="flex cursor-pointer list-none items-center gap-2 rounded-full border border-line px-3 py-2 [&::-webkit-details-marker]:hidden">
                        <span class="text-base leading-none">&#9776;</span>
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-mute text-xs text-surface">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </summary>

                    <div class="absolute right-0 z-50 mt-2 w-60 overflow-hidden rounded-xl border border-line bg-surface shadow-lg">
                        <div class="border-b border-line px-4 py-3">
                            <p class="font-semibold">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-mute">{{ auth()->user()->email }}</p>
                        </div>

                        <div class="p-2 text-sm">
                            <a href="{{ route('reservas.index') }}" class="block rounded-lg px-3 py-2 hover:bg-soft">Mis reservas</a>
                            <a href="{{ route('pagos.index') }}" class="block rounded-lg px-3 py-2 hover:bg-soft">Pagos</a>
                            <a href="{{ route('espacios.index') }}" class="block rounded-lg px-3 py-2 hover:bg-soft">Administración</a>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="border-t border-line p-2">
                            @csrf
                            <button type="submit" class="block w-full rounded-lg px-3 py-2 text-left text-sm font-semibold hover:bg-soft">Salir</button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}" class="font-semibold hover:underline">Iniciar sesión</a>
                <a href="{{ route('register') }}" class="btn-main px-4 py-2">Registrarse</a>
            @endauth
        </div>
    </div>

    <nav class="mx-auto flex max-w-6xl gap-2 overflow-x-auto px-6 pb-4 md:hidden">
        <a href="{{ route('catalogo.index') }}" class="chip {{ request()->routeIs('catalogo.*', 'home') ? 'border-ink bg-ink text-surface' : '' }}">
            Catálogo
        </a>
        <a href="{{ route('reservas.index') }}" class="chip {{ request()->routeIs('reservas.*') ? 'border-ink bg-ink text-surface' : '' }}">
            Mis reservas
        </a>
        <a href="{{ route('pagos.index') }}" class="chip {{ request()->routeIs('pagos.*') ? 'border-ink bg-ink text-surface' : '' }}">
            Pagos
        </a>
        <a href="{{ route('espacios.index') }}" class="chip {{ request()->routeIs('admin.*') ? 'border-ink bg-ink text-surface' : '' }}">
            Administración
        </a>
    </nav>
</header>
