@extends('layouts.app')

@section('title', 'Reservar')

@section('content')
    <div class="mx-auto max-w-xl rounded-xl border border-line p-8 shadow-sm">
        <h1 class="text-2xl font-semibold">Reserva tu espacio</h1>
        <p class="mt-1 text-mute">
            {{ $espacio->nombre }} &middot; S/{{ number_format($espacio->precio_hora, 0, ',', '.') }} por hora
            @if ($espacio->precio_dia)
                &middot; S/{{ number_format($espacio->precio_dia, 0, ',', '.') }} por día
            @endif
        </p>

        @if ($errors->any())
            <div class="mt-5 rounded-lg b-wait p-3 text-sm">
                Revisa los campos del formulario.
            </div>
        @endif

        <form action="{{ route('reservas.store', $espacio) }}" method="POST" class="mt-5 space-y-4">
            @csrf

            <div>
                <label for="fecha" class="text-sm font-semibold">Fecha</label>
                <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $fecha) }}" min="{{ today()->toDateString() }}" class="fld mt-1">
            </div>

            <label class="flex cursor-pointer items-center justify-between gap-4 rounded-lg border border-line p-4">
                <span>
                    <span class="block text-sm font-semibold">Alquilar todo el día</span>
                    <span class="block text-sm text-mute">
                        {{ sprintf('%02d:00', $apertura) }} a {{ sprintf('%02d:00', $cierre) }}
                        @if ($espacio->precio_dia)
                            &middot; S/{{ number_format($espacio->precio_dia, 0, ',', '.') }}
                        @endif
                    </span>
                </span>

                <input type="checkbox" name="todo_el_dia" value="1" class="peer sr-only" @checked(old('todo_el_dia'))
                       onchange="document.querySelectorAll('#inicio, #fin').forEach(s => s.disabled = this.checked)">
                <span class="relative h-6 w-11 shrink-0 rounded-full bg-line transition-colors after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition-transform after:content-[''] peer-checked:bg-rausch peer-checked:after:translate-x-5"></span>
            </label>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="inicio" class="text-sm font-semibold">Hora de inicio</label>
                    <select id="inicio" name="inicio" class="fld mt-1 disabled:cursor-not-allowed disabled:opacity-40" @disabled(old('todo_el_dia'))>
                        @foreach (range($apertura, $cierre) as $hora)
                            @php($valor = sprintf('%02d:00:00', $hora))
                            <option value="{{ $valor }}" @selected(old('inicio') === $valor)>{{ sprintf('%02d:00', $hora) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="fin" class="text-sm font-semibold">Hora de fin</label>
                    <select id="fin" name="fin" class="fld mt-1 disabled:cursor-not-allowed disabled:opacity-40" @disabled(old('todo_el_dia'))>
                        @foreach (range($apertura, $cierre) as $hora)
                            @php($valor = sprintf('%02d:00:00', $hora))
                            <option value="{{ $valor }}" @selected(old('fin') === $valor)>{{ sprintf('%02d:00', $hora) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <p class="text-sm text-mute">
                La reserva debe estar dentro del horario de apertura
            </p>

            <button type="submit" class="btn-main block w-full py-3">Continuar</button>

            <a href="{{ route('catalogo.show', $espacio) }}" class="block text-center text-sm font-semibold underline">Volver</a>
        </form>
    </div>
@endsection