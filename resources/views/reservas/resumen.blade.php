@extends('layouts.app')

@section('title', 'Resumen de la reserva')

@section('content')
    <h1 class="mb-8 text-2xl font-semibold md:text-3xl">Confirma y paga</h1>

    <div class="grid gap-12 md:grid-cols-5">
        <div class="md:col-span-3">
            <div class="mb-6 rounded-lg b-wait p-4 text-sm">
                Tienes 15 minutos para pagar. Después el horario se libera.
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-lg b-wait p-4 text-sm">{{ $errors->first() }}</div>
            @endif

            <h2 class="mb-3 text-xl font-semibold">Tu reserva</h2>

            <div class="flex justify-between border-b border-line py-3">
                <div>
                    <p class="font-semibold">Fecha</p>
                    <p class="text-mute">{{ date('d/m/Y', strtotime($reserva->inicio)) }}</p>
                </div>
                <a href="{{ route('reservas.create', ['espacio' => $reserva->espacio, 'fecha' => date('Y-m-d', strtotime($reserva->inicio))]) }}" class="text-sm font-semibold underline">Editar</a>
            </div>

            <div class="flex justify-between border-b border-line py-3">
                <div>
                    <p class="font-semibold">Horario</p>
                    <p class="text-mute">
                        {{ date('H:i', strtotime($reserva->inicio)) }} a {{ date('H:i', strtotime($reserva->fin)) }}
                        &middot; {{ $horas }} {{ $horas == 1 ? 'hora' : 'horas' }}
                    </p>
                </div>
                <a href="{{ route('reservas.create', ['espacio' => $reserva->espacio, 'fecha' => date('Y-m-d', strtotime($reserva->inicio))]) }}" class="text-sm font-semibold underline">Editar</a>
            </div>

            <div class="flex justify-between border-b border-line py-3">
                <div>
                    <p class="font-semibold">Código</p>
                    <p class="text-mute">RES-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $reserva->estado === 'pendiente' ? 'b-wait' : 'b-ok' }}">
                    {{ ucfirst($reserva->estado) }}
                </span>
            </div>

            @if ($reserva->estado === 'pendiente')
                <form method="POST" action="{{ route('reservas.pagar', $reserva) }}">
                    @csrf

                    <h2 class="mb-3 mt-8 text-xl font-semibold">Método de pago</h2>

                    <label class="mb-3 flex items-center gap-3 rounded-lg border border-line p-4">
                        <input type="radio" name="metodo" value="tarjeta" @checked(old('metodo', 'tarjeta') === 'tarjeta')>
                        Tarjeta
                    </label>

                    <label class="flex items-center gap-3 rounded-lg border border-line p-4">
                        <input type="radio" name="metodo" value="billetera" @checked(old('metodo') === 'billetera')>
                        Billetera digital
                    </label>

                    <p class="mt-6 text-sm text-mute">Puedes cancelar sin costo hasta 24 horas antes del inicio.</p>

                    <button type="submit" class="btn-main mt-6 inline-block px-8 py-3">Confirmar y pagar</button>
                </form>
            @else
                <p class="mt-6 text-sm text-mute">Esta reserva ya no está pendiente de pago.</p>
            @endif
        </div>

        <aside class="h-fit rounded-xl border border-line p-6 md:col-span-2">
            <div class="flex gap-4 border-b border-line pb-5">
                <div class="ph1 h-24 w-28 shrink-0 rounded-lg"></div>
                <div>
                    <p class="font-semibold">{{ $reserva->espacio->nombre }}</p>
                    <p class="text-sm text-mute">
                        {{ $reserva->espacio->tipoEspacio->nombre }} &middot; {{ $reserva->espacio->ubicacion->ciudad }}
                    </p>
                </div>
            </div>

            <h3 class="my-4 text-xl font-semibold">Detalle del precio</h3>

            <div class="flex justify-between">
                <span>{{ $horas }} {{ $horas == 1 ? 'hora' : 'horas' }} de alquiler</span>
                <span>S/{{ number_format($reserva->total, 0) }}</span>
            </div>

            <div class="mt-4 flex justify-between border-t border-line pt-4 font-semibold">
                <span>Total</span>
                <span>S/{{ number_format($reserva->total, 0) }}</span>
            </div>
        </aside>
    </div>
@endsection
