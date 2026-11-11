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

        $espacio->load(['ubicacion', 'tipoEspacio']);

        return view('catalogo.show', ['espacio' => $espacio]);
    }
}
