@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    <form action="{{ route('catalogo.buscar') }}" method="GET" class="my-6 grid grid-cols-2 gap-3 md:grid-cols-5">
        <input class="fld" name="ciudad" placeholder="Ciudad" value="{{ request('ciudad') }}">
        <input class="fld" name="capacidad" type="number" min="1" placeholder="Capacidad" value="{{ request('capacidad') }}">
        <input class="fld" name="precio" type="number" min="0" placeholder="Precio máximo" value="{{ request('precio') }}">
        <select class="fld" name="tipo">
            <option value="">Todos los tipos</option>
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo->id }}" @selected(request('tipo') == $tipo->id)>
                    {{ $tipo->nombre }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn-main py-3">Buscar</button>
    </form>

    <div class="grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($espacios as $espacio)
            <a href="{{ route('catalogo.show', $espacio) }}" class="group block">
                @if ($espacio->imagen_url)
                    <img src="{{ $espacio->imagen_url }}" alt="{{ $espacio->nombre }}" class="aspect-square w-full rounded-xl object-cover">
                @else
                    <div class="grid aspect-square place-items-center rounded-xl border border-line bg-soft text-sm text-mute">
                        Sin foto
                    </div>
                @endif

                <p class="mt-3 font-semibold">{{ $espacio->ubicacion->ciudad }}</p>
                <p class="text-sm text-mute">{{ $espacio->nombre }} &middot; {{ $espacio->capacidad }} {{ $espacio->capacidad == 1 ? 'persona' : 'personas' }}</p>
                <p class="text-sm text-mute">{{ $espacio->tipoEspacio->nombre }}</p>
                <p class="mt-1"><b>S/{{ $espacio->precio_hora }}</b> por hora</p>
            </a>
        @empty
            <p class="col-span-full rounded-xl border border-dashed border-line p-10 text-center text-mute">
                {{ request()->routeIs('catalogo.buscar')
                    ? 'No encontramos espacios con esos filtros.'
                    : 'Todavía no hay espacios publicados.' }}
            </p>
        @endforelse
    </div>
@endsection
