<nav class="mb-6 flex gap-2 overflow-x-auto">
    <a href="{{ route('espacios.index') }}" class="chip {{ request()->routeIs('espacios.*', 'admin.horarios.*') ? 'border-ink bg-ink text-surface' : '' }}">
        Espacios
    </a>
    <a href="{{ route('ubicaciones.index') }}" class="chip {{ request()->routeIs('ubicaciones.*') ? 'border-ink bg-ink text-surface' : '' }}">
        Ubicaciones
    </a>
    <a href="{{ route('tipos-espacio.index') }}" class="chip {{ request()->routeIs('tipos-espacio.*') ? 'border-ink bg-ink text-surface' : '' }}">
        Tipos de espacio
    </a>
    <a href="{{ route('admin.reservas.index') }}" class="chip {{ request()->routeIs('admin.reservas.*') ? 'border-ink bg-ink text-surface' : '' }}">
        Reservas
    </a>
</nav>
