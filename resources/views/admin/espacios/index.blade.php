@extends('layouts.app')

@section('title', 'Espacios')

@section('content')
    @include('partials.admin-nav')

    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold md:text-3xl">Mis espacios</h1>
            <p class="text-mute">Espacios que administras y publicas.</p>
        </div>
        <a href="{{ route('espacios.create') }}" class="btn-main px-4 py-2">+ Nuevo espacio</a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-line">
        <table class="w-full text-left text-sm">
            <thead class="bg-soft">
                <tr>
                    <th class="p-3">Espacio</th>
                    <th class="p-3">Ubicación</th>
                    <th class="p-3">Tipo</th>
                    <th class="p-3">Capacidad</th>
                    <th class="p-3">Precios</th>
                    <th class="p-3">Estado</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($espacios as $espacio)
                    <tr class="border-t border-line">
                        <td class="p-3 font-semibold">{{ $espacio->nombre }}</td>
                        <td class="p-3">{{ $espacio->ubicacion->nombre }} &middot; {{ $espacio->ubicacion->ciudad }}</td>
                        <td class="p-3">{{ $espacio->tipoEspacio->nombre }}</td>
                        <td class="p-3">{{ $espacio->capacidad }}</td>
                        <td class="p-3">
                            S/{{ number_format($espacio->precio_hora, 0, ',', '.') }} / hora
                            @if ($espacio->precio_dia)
                                <br>S/{{ number_format($espacio->precio_dia, 0, ',', '.') }} / día
                            @endif
                        </td>
                        <td class="p-3">
                            <span class="chip {{ $espacio->estado === 'publicado' ? 'border-ink bg-ink text-surface' : '' }}">
                                {{ ucfirst($espacio->estado) }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('espacios.edit', $espacio) }}" class="chip">Editar</a>
                                <form action="{{ route('espacios.destroy', $espacio) }}" method="POST" onsubmit="return confirm('¿Eliminar este espacio?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="chip text-rausch">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-10 text-center text-mute">
                            Todavía no hay espacios. Crea el primero.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
