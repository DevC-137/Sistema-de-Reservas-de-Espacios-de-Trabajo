<?php

namespace App\Http\Controllers;

use App\Models\Espacio;

class ReservaController extends Controller
{
    public function index()
    {
        return view('reservas.index');
    }

    public function create(Espacio $espacio)
    {
        return view('reservas.create', ['espacio' => $espacio]);
    }
}
