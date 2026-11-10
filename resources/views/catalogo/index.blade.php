@extends('layouts.app')

@section('title', 'Catálogo')

@section('content')
    <div class="grid gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($espacios as $espacio)
            <div class="group block">
                <div class="grid aspect-square place-items-center rounded-xl border border-line bg-soft text-sm text-mute">
                    Sin foto
                </div>

                <p class="mt-3 font-semibold">{{ $espacio->ubicacion->ciudad }}</p>
                <p class="text-sm text-mute">{{ $espacio->nombre }} &middot; {{ $espacio->capacidad }} {{ $espacio->capacidad == 1 ? 'persona' : 'personas' }}</p>
                <p class="text-sm text-mute">{{ $espacio->tipoEspacio->nombre }}</p>
                <p class="mt-1"><b>S/{{ $espacio->precio_hora }}</b> por hora</p>
            </div>
        @empty
            <p class="col-span-full rounded-xl border border-dashed border-line p-10 text-center text-mute">
                Todavía no hay espacios publicados.
            </p>
        @endforelse
    </div>
@endsection
