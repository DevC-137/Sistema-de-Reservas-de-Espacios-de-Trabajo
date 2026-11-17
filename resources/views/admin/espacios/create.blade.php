@extends('layouts.app')

@section('title', 'Nuevo espacio')

@section('content')
    @include('partials.admin-nav')

    <div class="mx-auto max-w-2xl rounded-xl border border-line p-8 shadow-sm">
        <h1 class="text-2xl font-semibold">Nuevo espacio</h1>

        @if ($errors->any())
            <div class="mt-5 rounded-lg b-wait p-3 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('espacios.store') }}" method="POST" class="mt-5 space-y-4">
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="ubicacion_id" class="text-sm font-semibold">Ubicación</label>
                    <select id="ubicacion_id" name="ubicacion_id" class="fld mt-1">
                        <option value="">Selecciona una sede</option>
                        @foreach ($ubicaciones as $ubicacion)
                            <option value="{{ $ubicacion->id }}" @selected(old('ubicacion_id') == $ubicacion->id)>
                                {{ $ubicacion->nombre }} &middot; {{ $ubicacion->ciudad }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tipo_espacio_id" class="text-sm font-semibold">Tipo de espacio</label>
                    <select id="tipo_espacio_id" name="tipo_espacio_id" class="fld mt-1">
                        <option value="">Selecciona un tipo</option>
                        @foreach ($tipos as $tipo)
                            <option value="{{ $tipo->id }}" @selected(old('tipo_espacio_id') == $tipo->id)>
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="nombre" class="text-sm font-semibold">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="fld mt-1" placeholder="Oficina privada Huánuco">
            </div>

            <div>
                <label for="descripcion" class="text-sm font-semibold">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" class="fld mt-1" placeholder="Describe el espacio...">{{ old('descripcion') }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="capacidad" class="text-sm font-semibold">Capacidad</label>
                    <input type="number" id="capacidad" name="capacidad" min="1" value="{{ old('capacidad') }}" class="fld mt-1" placeholder="4">
                </div>
                <div>
                    <label for="precio_hora" class="text-sm font-semibold">Precio por hora</label>
                    <input type="number" id="precio_hora" name="precio_hora" min="0" step="0.01" value="{{ old('precio_hora') }}" class="fld mt-1" placeholder="50">
                </div>
                <div>
                    <label for="precio_dia" class="text-sm font-semibold">Precio por día</label>
                    <input type="number" id="precio_dia" name="precio_dia" min="0" step="0.01" value="{{ old('precio_dia') }}" class="fld mt-1" placeholder="350">
                </div>
            </div>

            <div>
                <label for="imagen" class="text-sm font-semibold">Imagen</label>
                <input type="text" id="imagen" name="imagen" value="{{ old('imagen', 'espacios/sin-imagen.jpg') }}" class="fld mt-1">
            </div>

            <div>
                <label for="estado" class="text-sm font-semibold">Estado</label>
                <select id="estado" name="estado" class="fld mt-1">
                    <option value="borrador" @selected(old('estado') === 'borrador')>Borrador</option>
                    <option value="publicado" @selected(old('estado') === 'publicado')>Publicado</option>
                </select>
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="btn-main px-6 py-3">Guardar espacio</button>
                <a href="{{ route('espacios.index') }}" class="text-sm font-semibold underline">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
