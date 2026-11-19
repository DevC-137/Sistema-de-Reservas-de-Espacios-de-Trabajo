@extends('layouts.app')

@section('title', 'Detalle del espacio')

@section('content')
    <nav class="mb-4 flex items-center gap-2 text-sm text-mute">
        <a href="{{ route('catalogo.index') }}" class="hover:underline">Catálogo</a>/
        <span class="text-ink">{{ $espacio->nombre }}</span>
    </nav>

    <h1 class="text-2xl font-semibold md:text-3xl">{{ $espacio->nombre }}</h1>
    <p class="mt-1 text-sm">
        {{ $espacio->ubicacion->ciudad }} &middot; {{ $espacio->ubicacion->direccion }} &middot; {{ $espacio->tipoEspacio->nombre }}
    </p>

    <div class="mt-5 grid gap-6 md:grid-cols-12">
        @if ($espacio->imagen_url)
            <img src="{{ $espacio->imagen_url }}" alt="{{ $espacio->nombre }}" class="h-64 w-full rounded-xl object-cover md:col-span-6 md:h-96">
        @else
            <div class="grid h-64 place-items-center rounded-xl border border-line bg-soft text-sm text-mute md:col-span-6 md:h-96">
                Sin imagen
            </div>
        @endif

        <aside class="h-fit rounded-xl border border-line p-6 shadow-lg md:col-span-5 md:col-start-8">
            <p class="text-xl">
                <b>S/{{ $espacio->precio_hora }}</b>
                <span class="text-base text-mute">por hora</span>
            </p>
            <p class="text-sm text-mute">
                S/{{ $espacio->precio_dia }} por día
            </p>

            <a href="{{ route('reservas.create', $espacio) }}" class="btn-main mt-5 block py-3 text-center">Reservar</a>
            <p class="mt-3 text-center text-sm text-mute">Aún no se te cobrará nada</p>
        </aside>
    </div>

    <div class="mt-8 max-w-3xl">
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
            @foreach ($horarios as $horario)
                <span>{{ $horario['dia'] }}</span>
                @if ($horario['apertura'])
                    <span class="font-semibold">{{ $horario['apertura'] }} a {{ $horario['cierre'] }}</span>
                @else
                    <span class="text-mute">Cerrado</span>
                @endif
            @endforeach
        </div>
    </div>
@endsection
