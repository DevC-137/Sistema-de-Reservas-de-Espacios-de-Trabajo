<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ReservaController extends Controller
{
    public function index()
    {
        return view('admin.reservas.index');
    }
}
