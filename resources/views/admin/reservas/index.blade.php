@extends('layouts.app')

@section('title', 'Reservas de mis espacios')

@section('content')
    @include('partials.admin-nav')

    <h1 class="mb-6 text-2xl font-semibold md:text-3xl">Reservas de mis espacios</h1>

    <div class="overflow-x-auto rounded-xl border border-line">
        <table class="w-full text-left text-sm">
            <thead class="bg-soft text-mute">
                <tr>
                    <th class="p-4">Cliente</th>
                    <th class="p-4">Espacio</th>
                    <th class="p-4">Fecha</th>
                    <th class="p-4">Horario</th>
                    <th class="p-4">Total</th>
                    <th class="p-4">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reservas as $reserva)
                    <tr class="border-t border-line">
                        <td class="p-4">
                            <p class="font-semibold">{{ $reserva->user->name }}</p>
                            <p class="text-xs text-mute">RES-{{ $reserva->id }}</p>
                        </td>
                        <td class="p-4">{{ $reserva->espacio->nombre }}</td>
                        <td class="p-4">{{ date('d/m/Y', strtotime($reserva->inicio)) }}</td>
                        <td class="p-4">
                            {{ date('H:i', strtotime($reserva->inicio)) }} - {{ date('H:i', strtotime($reserva->fin)) }}
                        </td>
                        <td class="p-4">S/{{ number_format($reserva->total, 0, ',', '.') }}</td>
                        <td class="p-4">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $reserva->estado === 'pendiente' ? 'b-wait' : ($reserva->estado === 'pagada' ? 'b-ok' : 'b-off') }}">
                                {{ ucfirst($reserva->estado) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
