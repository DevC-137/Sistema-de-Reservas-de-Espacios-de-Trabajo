<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reserva;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Reserva::with(['user', 'espacio'])->latest('inicio')->get();

        return view('admin.reservas.index', ['reservas' => $reservas]);
    }
}
