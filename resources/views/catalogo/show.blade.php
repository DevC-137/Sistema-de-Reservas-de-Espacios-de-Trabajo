@extends('layouts.app')

@section('title', 'Detalle del espacio')

@section('content')
    <nav class="mb-4 flex items-center gap-2 text-sm text-mute">
        <a href="{{ route('catalogo.index') }}" class="hover:underline">Catálogo</a>
        <span class="text-ink">{{ $espacio->nombre }}</span>
    </nav>

    <h1 class="text-2xl font-semibold md:text-3xl">{{ $espacio->nombre }}</h1>
    <p class="mt-1 text-sm">
        {{ $espacio->ubicacion->ciudad }} &middot; {{ $espacio->ubicacion->direccion }} &middot; {{ $espacio->tipoEspacio->nombre }}
    </p>

    <div class="mt-5 grid h-64 grid-cols-4 grid-rows-2 gap-2 overflow-hidden rounded-xl md:h-96">
        <div class="ph1 col-span-2 row-span-2"></div>
    </div>

    <div class="mt-8 grid gap-12 md:grid-cols-3">
        <div class="md:col-span-2">
            <h2 class="text-xl font-semibold">Hasta {{ $espacio->capacidad }} personas</h2>

            <hr class="my-6 border-line">

            <p>{{ $espacio->descripcion }}</p>

            <hr class="my-6 border-line">

            <h3 class="mb-4 text-xl font-semibold">Lo que ofrece este espacio</h3>
            <div class="grid grid-cols-2 gap-3">
                @forelse ($espacio->servicios as $servicio)
                    <p class="flex items-center gap-2">
                        <span class="text-rausch">&#10003;</span> {{ $servicio->nombre }}
                    </p>
                @empty
                    <p class="text-mute">Este espacio no registra servicios adicionales.</p>
                @endforelse
            </div>
            
            <hr class="my-6 border-line">

            <h3 class="mb-4 text-xl font-semibold">Horario de apertura</h3>
            <div class="grid max-w-md grid-cols-2 gap-2 text-sm">
                
            </div>
        </div>
@endsection