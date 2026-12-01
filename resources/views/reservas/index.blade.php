@extends('layouts.app')

@section('title', 'Mis reservas')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-semibold md:text-3xl">Mis reservas</h1>
        <a href="{{ route('catalogo.index') }}" class="btn-main px-5 py-3 text-sm">+ Nueva reserva</a>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-lg b-ok p-3 text-sm">{{ session('status') }}</div>
    @endif

    @if ($reservas->isEmpty())
        <p class="text-mute">
            Todavía no tienes reservas.
            <a href="{{ route('catalogo.index') }}" class="font-semibold underline">Explora el catálogo</a>.
        </p>
    @else
        <div class="space-y-4">
            @foreach ($reservas as $reserva)
                <div class="flex flex-col gap-5 rounded-xl border border-line p-4 sm:flex-row {{ $reserva->estado === 'cancelada' ? 'opacity-70' : '' }}">
                    @if ($reserva->espacio->imagen_url)
                        <img src="{{ $reserva->espacio->imagen_url }}" alt="{{ $reserva->espacio->nombre }}" class="h-32 w-full shrink-0 rounded-lg object-cover sm:w-44">
                    @else
                        <div class="{{ $gradientes[$loop->index % count($gradientes)] }} h-32 w-full shrink-0 rounded-lg sm:w-44"></div>
                    @endif

                    <div class="flex-1">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $estados[$reserva->estado]['clase'] ?? 'b-off' }}">
                            {{ $estados[$reserva->estado]['texto'] ?? ucfirst($reserva->estado) }}
                        </span>

                        <p class="mt-2 text-lg font-semibold">{{ $reserva->espacio->nombre }}</p>
                        <p class="text-sm text-mute">
                            {{ date('d/m/Y', strtotime($reserva->inicio)) }} &middot; {{ date('H:i', strtotime($reserva->inicio)) }} – {{ date('H:i', strtotime($reserva->fin)) }}
                        </p>
                        <p class="mt-1 font-semibold">S/{{ number_format($reserva->total, 0) }}</p>
                        <p class="text-xs text-mute">RES-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>

                    <div class="flex gap-2 sm:flex-col sm:justify-center">
                        @if ($reserva->estado === 'pendiente')
                            <a href="{{ route('reservas.resumen', $reserva) }}" class="btn-main px-5 py-2 text-center text-sm">Pagar</a>
                        @endif

                        @if (in_array($reserva->estado, ['pendiente', 'pagada'], true))
                            <form method="POST" action="{{ route('reservas.cancelar', $reserva) }}">
                                @csrf
                                <button type="submit" class="w-full rounded-lg border border-line px-5 py-2 text-sm font-semibold hover:bg-soft">Cancelar</button>
                            </form>
                        @else
                            <a href="{{ route('reservas.resumen', $reserva) }}" class="rounded-lg border border-line px-5 py-2 text-center text-sm font-semibold hover:bg-soft">Ver detalle</a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
