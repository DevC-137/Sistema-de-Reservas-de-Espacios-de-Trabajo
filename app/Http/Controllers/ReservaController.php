<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index()
    {
        return view('reservas.index');
    }

    public function create(Espacio $espacio)
    {
        $horario = $espacio->horarios()->first();

        return view('reservas.create', [
            'espacio' => $espacio,
            'apertura' => (int) $horario->hora_apertura,
            'cierre' => (int) $horario->hora_cierre,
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

        $espacio->reservas()->create([
            'inicio' => $datos['fecha'].' '.$datos['inicio'],
            'fin' => $datos['fecha'].' '.$datos['fin'],
            'total' => $todoElDia ? $espacio->precio_dia : $horas * $espacio->precio_hora,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('reservas.index');
    }
}
