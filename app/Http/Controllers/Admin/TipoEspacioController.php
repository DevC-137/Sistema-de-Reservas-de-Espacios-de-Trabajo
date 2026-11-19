<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TipoEspacio;
use Illuminate\Http\Request;

class TipoEspacioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tipos = TipoEspacio::orderBy('nombre')->get();

        return view('admin.tipos-espacio.index', ['tipos' => $tipos]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tipos-espacio.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|max:255',
        ]);

        TipoEspacio::create($datos);

        return redirect()->route('tipos-espacio.index')->with('status', 'Tipo de espacio creado.');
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
        $tipo = TipoEspacio::findOrFail($id);

        return view('admin.tipos-espacio.edit', ['tipo' => $tipo]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $datos = $request->validate([
            'nombre' => 'required|max:255',
        ]);

        TipoEspacio::findOrFail($id)->update($datos);

        return redirect()->route('tipos-espacio.index')->with('status', 'Tipo de espacio actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tipo = TipoEspacio::findOrFail($id);

        if ($tipo->espacios()->exists()) {
            return redirect()->route('tipos-espacio.index')->with('status', 'No puedes eliminar un tipo que tiene espacios.');
        }

        $tipo->delete();

        return redirect()->route('tipos-espacio.index')->with('status', 'Tipo de espacio eliminado.');
    }
}
