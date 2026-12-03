@extends('layouts.app')

@section('title', 'Espacios de trabajo')

@section('content')
    <section class="max-w-2xl py-8 md:py-14">
        <span class="chip border-ink">Espacios verificados en todo el país</span>

        <h1 class="mt-5 text-4xl font-extrabold tracking-tight md:text-5xl">
            Encuentra tu espacio de trabajo ideal
        </h1>

        <p class="mt-4 max-w-lg text-lg text-mute">
            Escritorios, oficinas privadas y salas de reuniones listas para reservar por hora.
            Elige dónde trabajar y nosotros nos encargamos del resto.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('catalogo.index') }}" class="btn-main px-7 py-3">Explorar espacios</a>
        </div>

        <div class="mt-8 flex flex-wrap gap-2">
            <span class="chip">&#128187; Escritorio</span>
            <span class="chip">&#128682; Oficina privada</span>
            <span class="chip">&#128101; Sala de reuniones</span>
        </div>
    </section>

    <section class="mt-6">
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-semibold">Espacios destacados</h2>
                <p class="text-mute">Reserva por hora, sin compromisos.</p>
            </div>
            <a href="{{ route('catalogo.index') }}" class="text-sm font-semibold underline">Ver todos</a>
        </div>

        <div class="grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($espacios as $espacio)
                <a href="{{ route('catalogo.show', $espacio) }}" class="block">
                    @if ($espacio->imagen_url)
                        <img src="{{ $espacio->imagen_url }}" alt="{{ $espacio->nombre }}" class="aspect-square w-full rounded-xl object-cover">
                    @else
                        <div class="ph1 aspect-square rounded-xl"></div>
                    @endif

                    <p class="mt-3 font-semibold">{{ $espacio->ubicacion->ciudad }}</p>
                    <p class="text-sm text-mute">{{ $espacio->nombre }} &middot; {{ $espacio->capacidad }} {{ $espacio->capacidad == 1 ? 'persona' : 'personas' }}</p>
                    <p class="mt-1"><b>S/{{ $espacio->precio_hora }}</b> por hora</p>
                </a>
            @empty
                <p class="col-span-full rounded-xl border border-dashed border-line p-10 text-center text-mute">
                    Todavía no hay espacios publicados.
                </p>
            @endforelse
        </div>
    </section>

    <section class="mt-16 grid gap-6 rounded-2xl bg-soft p-8 md:grid-cols-3 md:p-10">
        <div>
            <p class="text-2xl font-extrabold text-rausch">01</p>
            <h3 class="mt-2 font-semibold">Busca y compara</h3>
            <p class="mt-1 text-sm text-mute">Filtra por ciudad, tipo, capacidad y precio por hora.</p>
        </div>
        <div>
            <p class="text-2xl font-extrabold text-rausch">02</p>
            <h3 class="mt-2 font-semibold">Reserva tu horario</h3>
            <p class="mt-1 text-sm text-mute">Elige la fecha y las horas que necesitas. Sin llamadas.</p>
        </div>
        <div>
            <p class="text-2xl font-extrabold text-rausch">03</p>
            <h3 class="mt-2 font-semibold">Paga en línea</h3>
            <p class="mt-1 text-sm text-mute">Confirma tu reserva con un pago seguro y recibe tu comprobante.</p>
        </div>
    </section>
@endsection
