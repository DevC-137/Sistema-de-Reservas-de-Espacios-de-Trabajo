@extends('layouts.app')

@section('title', 'Ubicaciones')

@section('content')
    @include('partials.admin-nav')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold md:text-3xl">Ubicaciones</h1>
            <p class="text-mute">Sedes que administras.</p>
        </div>
        <a href="{{ route('ubicaciones.create') }}" class="btn-main px-5 py-3 text-sm">+ Nueva ubicación</a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-line">
        <table class="w-full text-left text-sm">
            <thead class="bg-soft">
                <tr>
                    <th class="p-3">Nombre</th>
                    <th class="p-3">Dirección</th>
                    <th class="p-3">Ciudad</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ubicaciones as $ubicacion)
                    <tr class="border-t border-line">
                        <td class="p-3 font-semibold">{{ $ubicacion->nombre }}</td>
                        <td class="p-3">{{ $ubicacion->direccion }}</td>
                        <td class="p-3">{{ $ubicacion->ciudad }}</td>
                        <td class="p-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('ubicaciones.edit', $ubicacion) }}" class="chip">Editar</a>
                                <form action="{{ route('ubicaciones.destroy', $ubicacion) }}" method="POST" onsubmit="return confirm('¿Eliminar esta ubicación?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="chip text-rausch">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-10 text-center text-mute">
                            Todavía no hay ubicaciones. Crea la primera.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
