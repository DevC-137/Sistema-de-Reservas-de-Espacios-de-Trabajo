<?php

namespace App\Http\Controllers;

use App\Models\Espacio;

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
        ]);
    }
}
