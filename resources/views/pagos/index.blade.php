@extends('layouts.app')

@section('title', 'Historial de pagos')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold md:text-3xl">Historial de pagos</h1>
        <p class="text-mute">{{ auth()->user()->esAdministrador() ? 'Pagos de todos los clientes.' : 'Todos los movimientos de tus reservas.' }}</p>
    </div>

    @if ($pagos->isEmpty())
        <p class="text-mute">Aún no tienes pagos registrados.</p>
    @else
        <div class="overflow-x-auto rounded-xl border border-line">
            <table class="w-full text-left text-sm">
                <thead class="bg-soft text-mute">
                    <tr>
                        <th class="p-4">Referencia</th>
                        <th class="p-4">Reserva</th>
                        <th class="p-4">Método</th>
                        <th class="p-4 text-right">Monto</th>
                        <th class="p-4">Fecha</th>
                        <th class="p-4">Estado</th>
                        @if (auth()->user()->esAdministrador())
                            <th class="p-4">Acción</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pagos as $pago)
                        <tr class="border-t border-line">
                            <td class="p-4 font-semibold">{{ $pago->referencia }}</td>
                            <td class="p-4">RES-{{ str_pad($pago->reserva_id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td class="p-4">{{ ucfirst($pago->metodo) }}</td>
                            <td class="p-4 text-right">S/{{ number_format($pago->monto, 0) }}</td>
                            <td class="p-4">{{ $pago->created_at ? $pago->created_at->format('d/m/Y H:i') : '—' }}</td>
                            <td class="p-4">
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $estados[$pago->estado]['clase'] ?? 'b-off' }}">
                                    {{ $estados[$pago->estado]['texto'] ?? ucfirst($pago->estado) }}
                                </span>
                            </td>
                            @if (auth()->user()->esAdministrador())
                                <td class="p-4">
                                    @if ($pago->estado === 'pendiente')
                                        <form method="POST" action="{{ route('pagos.aprobar', $pago) }}">
                                            @csrf
                                            <button type="submit" class="btn-main px-4 py-2 text-sm">Confirmar</button>
                                        </form>
                                    @else
                                        —
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
