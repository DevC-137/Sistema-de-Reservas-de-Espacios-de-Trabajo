@extends('layouts.app')

@section('title', 'Nueva ubicacione')

@section('content')
    @include('partials.admin-nav')
    <div>
        <h1>Nueva ubicación</h1>

        <form action="#" method="POST">
            @csrf

            <div>
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Sede Norte">
            </div>

            <div>
                <label for="direccion">Dirección</label>
                <input type="text" id="direccion" name="direccion" placeholder="Calle 100 # 15-20">
            </div>

            <div>
                <label for="ciudad">Ciudad</label>
                <input type="text" id="ciudad" name="ciudad" placeholder="Bogotá">
            </div>

            <div>
                <button type="submit">Guardar</button>
                <a href="{{ route('ubicaciones.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection