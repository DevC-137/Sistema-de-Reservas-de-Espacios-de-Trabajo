<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $pagos = $request->user()->esAdministrador()
            ? Pago::latest('id')->get()
            : $request->user()->pagos()->latest('id')->get();

        return view('pagos.index', [
            'pagos' => $pagos,
            'estados' => [
                'pendiente' => ['clase' => 'b-wait', 'texto' => 'Pendiente'],
                'aprobado' => ['clase' => 'b-ok', 'texto' => 'Aprobado'],
                'rechazado' => ['clase' => 'b-off', 'texto' => 'Rechazado'],
            ],
        ]);
    }

    public function aprobar(Pago $pago)
    {
        if ($pago->estado === 'pendiente') {
            $pago->update(['estado' => 'aprobado']);
            $pago->reserva->update(['estado' => 'pagada']);
        }

        return redirect()->route('pagos.index')->with('status', 'Pago aprobado.');
    }
}
