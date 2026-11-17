<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Espacio;
use App\Models\TipoEspacio;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class EspacioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $espacios = Espacio::with(['ubicacion', 'tipoEspacio'])
            ->orderBy('nombre')
            ->get();

        return view('admin.espacios.index', ['espacios' => $espacios]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.espacios.create', [
            'ubicaciones' => Ubicacion::orderBy('nombre')->get(),
            'tipos' => TipoEspacio::orderBy('nombre')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'ubicacion_id' => 'required|exists:ubicaciones,id',
            'tipo_espacio_id' => 'required|exists:tipo_espacios,id',
            'nombre' => 'required|max:255',
            'descripcion' => 'required',
            'capacidad' => 'required|integer|min:1',
            'precio_hora' => 'required|numeric|min:0',
            'precio_dia' => 'nullable|numeric|min:0',
            'estado' => 'required|in:borrador,publicado',
        ]);

        $datos['imagen'] = $request->imagen
            ? $request->imagen->store('espacios', 'public')
            : 'espacios/sin-imagen.jpg';

        Espacio::create($datos);

        return redirect()->route('espacios.index')->with('status', 'Espacio creado.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('admin.espacios.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
