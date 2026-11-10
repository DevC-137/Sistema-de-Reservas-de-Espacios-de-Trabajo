@extends('layouts.app')

@section('title', 'Nuevo espacio')

@section('content')

<div>
    <h1>Nuevo espacio</h1>
        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <div>
                    <label for="ubicacion_id">Ubicación</label>
                    <select id="ubicacion_id" name="ubicacion_id">
                    </select>
                </div>

                <div>
                    <label for="tipo_espacio_id">Tipo de espacio</label>
                    <select id="tipo_espacio_id" name="tipo_espacio_id">
                    </select>
                </div>

                <div>
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" placeholder="Oficina privada Norte">
                </div>

                <div>
                    <label for="capacidad">Capacidad</label>
                    <input type="number" id="capacidad" name="capacidad" min="1" placeholder="4">
                </div>

                <div>
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="3" placeholder="Describe el espacio..."></textarea>
                </div>
            </div>

            <div>
                <div>
                    <label for="precio_hora">Precio por hora ($)</label>
                    <input type="number" id="precio_hora" name="precio_hora" min="0" step="0.01" placeholder="85000">
                </div>
                <div>
                    <label for="precio_dia">Precio por día ($)</label>
                    <input type="number" id="precio_dia" name="precio_dia" min="0" step="0.01" placeholder="480000">
                </div>
            </div>

            <div>
                <p>Servicios</p>
                <div>
                </div>
            </div>

            <div>
                <p>Horario de apertura</p>
                <div>
                    <table>
                        <thead>
                            <tr>
                                <th>Día</th>
                                <th>Apertura</th>
                                <th>Cierre</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <p>Imagen</p>
                <label>
                    <input type="file" name="imagen" accept="image/*">
                    Arrastra una foto o elige un archivo
                </label>
            </div>

            <div>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="borrador">Borrador</option>
                    <option value="publicado">Publicado</option>
                </select>
            </div>

            <div>
                <button type="submit">Guardar espacio</button>
                <a href="{{ route('espacios.index') }}">Cancelar</a>
            </div>
        </form>
    </div>
@endsection