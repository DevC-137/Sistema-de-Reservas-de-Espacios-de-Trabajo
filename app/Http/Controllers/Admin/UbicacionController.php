<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class UbicacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ubicaciones = Ubicacion::orderBy('nombre')->get();

        return view('admin.ubicaciones.index', ['ubicaciones' => $ubicaciones]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.ubicaciones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|max:255',
            'direccion' => 'required|max:255',
            'ciudad' => 'required|max:255',
        ]);

        $datos['user_id'] = auth()->id();

        Ubicacion::create($datos);

        return redirect()->route('ubicaciones.index')->with('status', 'Ubicación creada.');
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
        $ubicacion = Ubicacion::findOrFail($id);

        return view('admin.ubicaciones.edit', ['ubicacion' => $ubicacion]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $datos = $request->validate([
            'nombre' => 'required|max:255',
            'direccion' => 'required|max:255',
            'ciudad' => 'required|max:255',
        ]);

        Ubicacion::findOrFail($id)->update($datos);

        return redirect()->route('ubicaciones.index')->with('status', 'Ubicación actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $ubicacion = Ubicacion::findOrFail($id);

        if ($ubicacion->espacios()->exists()) {
            return redirect()->route('ubicaciones.index')->with('status', 'No puedes eliminar una ubicación que tiene espacios.');
        }

        $ubicacion->delete();

        return redirect()->route('ubicaciones.index')->with('status', 'Ubicación eliminada.');
    }
}
