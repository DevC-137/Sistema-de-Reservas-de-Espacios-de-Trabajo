<header>
    <div>
        <a href="{{ route('home') }}">WorkSpot</a>

        <nav>
            <a href="{{ route('catalogo.index') }}">
                Catálogo
            </a>
            <span></span>
            <a href="{{ route('reservas.index') }}">
                Mis reservas
            </a>
            <span></span>
            <a href="{{ route('pagos.index') }}">
                Pagos
            </a>
        </nav>

        <div>
            <a href="{{ route('espacios.index') }}">
                Administración
            </a>

            @auth
                <details data-dropdown>
                    <summary>
                        <span>&#9776;</span>
                        <span>
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </summary>

                    <div>
                        <div>
                            <p>{{ auth()->user()->name }}</p>
                            <p>{{ auth()->user()->email }}</p>
                        </div>

                        <div>
                            <a href="{{ route('reservas.index') }}">Mis reservas</a>
                            <a href="{{ route('pagos.index') }}">Pagos</a>
                            <a href="{{ route('espacios.index') }}">Administración</a>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Salir</button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>
                <a href="{{ route('register') }}">Registrarse</a>
            @endauth
        </div>
    </div>

    <nav>
        <a href="{{ route('catalogo.index') }}">
            Catálogo
        </a>
        <a href="{{ route('reservas.index') }}">
            Mis reservas
        </a>
        <a href="{{ route('pagos.index') }}">
            Pagos
        </a>
        <a href="{{ route('espacios.index') }}">
            Administración
        </a>
    </nav>
</header>
