<?php

namespace App\Http\Controllers;

use App\Models\Espacio;

class HomeController extends Controller
{
    public function index()
    {
        $espacios = Espacio::with(['ubicacion', 'tipoEspacio'])
            ->where('estado', 'publicado')
            ->orderBy('nombre')
            ->take(3)
            ->get();

        return view('welcome', ['espacios' => $espacios]);
    }
}
