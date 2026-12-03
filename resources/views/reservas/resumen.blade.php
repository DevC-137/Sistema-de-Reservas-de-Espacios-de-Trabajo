@extends('layouts.app')

@section('title', 'Resumen de la reserva')

@section('content')
    <h1 class="mb-8 text-2xl font-semibold md:text-3xl">Confirma y paga</h1>

    <div class="grid gap-12 md:grid-cols-5">
        <div class="md:col-span-3">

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

            <div class="flex items-center justify-between border-b border-line py-3">
                <div>
                    <p class="font-semibold">Código</p>
                    <p class="text-mute">RES-{{ str_pad($reserva->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold leading-none {{ $reserva->estado === 'pendiente' ? 'b-wait' : 'b-ok' }}">
                    {{ ucfirst($reserva->estado) }}
                </span>
            </div>

            @if ($reserva->estado === 'pendiente' && $reserva->pagos->isEmpty())
                <form method="POST" action="{{ route('reservas.pagar', $reserva) }}">
                    @csrf

                    <h2 class="mb-3 mt-8 text-xl font-semibold">Método de pago</h2>

                    <div class="rounded-lg border border-line p-4">
                        <input type="radio" id="metodo-tarjeta" name="metodo" value="tarjeta" class="peer" @checked(old('metodo', 'tarjeta') === 'tarjeta')>
                        <label for="metodo-tarjeta" class="ml-2">Tarjeta</label>

                        <div class="mt-4 hidden border-t border-line pt-4 peer-checked:block">
                            <label for="numero_tarjeta" class="text-sm font-semibold">Número de tarjeta</label>
                            <input type="text" id="numero_tarjeta" name="numero_tarjeta" value="{{ old('numero_tarjeta') }}" placeholder="0000 0000 0000 0000" class="fld mt-1">
                            <p class="mt-2 text-xs text-mute">Pago simulado, no se realiza ningún cobro.</p>
                        </div>
                    </div>

                    <div class="mt-3 rounded-lg border border-line p-4">
                        <input type="radio" id="metodo-billetera" name="metodo" value="billetera" class="peer" @checked(old('metodo') === 'billetera')>
                        <label for="metodo-billetera" class="ml-2">Billetera digital</label>

                        <div class="mt-4 hidden border-t border-line pt-4 text-center peer-checked:block">
                            <img src="{{ asset('images/qr_billetera_digital.jpeg') }}" alt="QR de la billetera digital" class="mx-auto w-48 rounded-lg">
                            <p class="mt-2 text-sm text-mute">Escanea el QR con tu billetera digital y confirma.</p>
                        </div>
                    </div>

                    <p class="mt-6 text-sm text-mute">Puedes cancelar sin costo hasta 24 horas antes del inicio.</p>

                    <button type="submit" class="btn-main mt-6 inline-block px-8 py-3">Confirmar y pagar</button>
                </form>
            @elseif ($reserva->estado === 'pendiente')
                <p class="mt-6 text-sm text-mute">Pago registrado. Tu reserva sigue pendiente de confirmación.</p>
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
