<?php

namespace App\Http\Controllers;

use App\Models\Espacio;
use App\Models\TipoEspacio;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    public function index()
    {
        $espacios = Espacio::with(['ubicacion', 'tipoEspacio'])
            ->where('estado', 'publicado')
            ->orderBy('nombre')
            ->get();

        return view('catalogo.index', [
            'espacios' => $espacios,
            'tipos' => TipoEspacio::orderBy('nombre')->get(),
        ]);
    }

    public function buscar(Request $request)
    {
        $espacios = Espacio::with(['ubicacion', 'tipoEspacio'])
            ->where('estado', 'publicado')
            ->when($request->filled('ciudad'), fn ($q) => $q->whereRelation('ubicacion', 'ciudad', 'like', "%{$request->ciudad}%"))
            ->when($request->filled('capacidad'), fn ($q) => $q->where('capacidad', '>=', $request->integer('capacidad')))
            ->when($request->filled('precio'), fn ($q) => $q->where('precio_hora', '<=', $request->integer('precio')))
            ->when($request->filled('tipo'), fn ($q) => $q->where('tipo_espacio_id', $request->integer('tipo')))
            ->orderBy('nombre')
            ->get();

        return view('catalogo.index', [
            'espacios' => $espacios,
            'tipos' => TipoEspacio::orderBy('nombre')->get(),
        ]);
    }

    public function show(Espacio $espacio)
    {
        abort_unless($espacio->estado === 'publicado', 404);

        $espacio->load(['ubicacion', 'tipoEspacio', 'horarios']);

        $dias = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];
        $horarios = [];

        foreach ($dias as $numero => $dia) {
            $horario = $espacio->horarios->firstWhere('dia_semana', $numero);

            $horarios[] = [
                'dia' => $dia,
                'apertura' => $horario ? substr($horario->hora_apertura, 0, 5) : null,
                'cierre' => $horario ? substr($horario->hora_cierre, 0, 5) : null,
            ];
        }

        return view('catalogo.show', [
            'espacio' => $espacio,
            'horarios' => $horarios,
        ]);
    }
}
