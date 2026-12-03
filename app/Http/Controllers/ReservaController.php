<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index(Request $request)
    {
        $reservas = $request->user()->reservas()
            ->with('espacio')
            ->orderByDesc('inicio')
            ->get();

        return view('reservas.index', [
            'reservas' => $reservas,
            'estados' => [
                'pendiente' => ['clase' => 'b-wait', 'texto' => 'Pendiente'],
                'pagada' => ['clase' => 'b-ok', 'texto' => 'Pagada'],
                'cancelada' => ['clase' => 'b-off', 'texto' => 'Cancelada'],
            ],
            'gradientes' => ['ph1', 'ph2', 'ph3', 'ph4'],
        ]);
    }

    public function create(Request $request, Espacio $espacio)
    {
        $horario = $espacio->horarios()->first();

        return view('reservas.create', [
            'espacio' => $espacio,
            'apertura' => (int) $horario->hora_apertura,
            'cierre' => (int) $horario->hora_cierre,
            'fecha' => $request->input('fecha', date('Y-m-d')),
        ]);
    }

    public function store(Request $request, Espacio $espacio)
    {
        $horario = $espacio->horarios()->first();
        $todoElDia = $request->boolean('todo_el_dia');

        if ($todoElDia) {
            $request->merge([
                'inicio' => $horario->hora_apertura,
                'fin' => $horario->hora_cierre,
            ]);
        }

        $datos = $request->validate([
            'fecha' => 'required|date',
            'inicio' => 'required',
            'fin' => 'required',
        ]);

        $horas = (int) $datos['fin'] - (int) $datos['inicio'];

        $reserva = $espacio->reservas()->create([
            'inicio' => $datos['fecha'].' '.$datos['inicio'],
            'fin' => $datos['fecha'].' '.$datos['fin'],
            'total' => $todoElDia ? $espacio->precio_dia : $horas * $espacio->precio_hora,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('reservas.resumen', $reserva);
    }

    public function resumen(Reserva $reserva)
    {
        abort_unless($reserva->user_id === auth()->id(), 403);

        return view('reservas.resumen', [
            'reserva' => $reserva,
            'horas' => (int) ((strtotime($reserva->fin) - strtotime($reserva->inicio)) / 3600),
        ]);
    }

    public function pagar(Request $request, Reserva $reserva)
    {
        abort_unless($reserva->user_id === auth()->id(), 403);

        if ($reserva->pagos()->exists()) {
            return redirect()->route('reservas.resumen', $reserva);
        }

        $datos = $request->validate([
            'metodo' => 'required|in:tarjeta,billetera',
            'numero_tarjeta' => 'required_if:metodo,tarjeta',
        ], [
            'metodo.required' => 'Elige un método de pago.',
            'numero_tarjeta.required_if' => 'Ingresa el número de tarjeta.',
        ]);

        $reserva->pagos()->create([
            'monto' => $reserva->total,
            'metodo' => $datos['metodo'],
            'estado' => 'pendiente',
            'referencia' => 'PAGO-'.$reserva->id,
        ]);

        return redirect()->route('reservas.resumen', $reserva)
            ->with('status', 'Pago registrado con '.ucfirst($datos['metodo']).'. La reserva sigue pendiente de confirmación.');
    }

    public function cancelar(Reserva $reserva)
    {
        abort_unless($reserva->user_id === auth()->id(), 403);

        if (in_array($reserva->estado, ['pendiente', 'pagada'], true)) {
            $reserva->update(['estado' => 'cancelada']);
        }

        return redirect()->route('reservas.index')->with('status', 'Reserva cancelada.');
    }
}
