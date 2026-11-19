@extends('layouts.app')

@section('title', 'Editar espacio')

@section('content')
    @include('partials.admin-nav')

    <div class="mx-auto max-w-3xl">
        <h1 class="mb-6 text-2xl font-semibold md:text-3xl">Editar espacio</h1>

        <form action="{{ route('espacios.update', $espacio) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label for="ubicacion_id" class="text-sm font-semibold">Ubicación</label>
                    <select id="ubicacion_id" name="ubicacion_id" class="fld mt-1">
                        <option value="">Selecciona una sede</option>
                        @foreach ($ubicaciones as $ubicacion)
                            <option value="{{ $ubicacion->id }}" @selected(old('ubicacion_id', $espacio->ubicacion_id) == $ubicacion->id)>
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
                            <option value="{{ $tipo->id }}" @selected(old('tipo_espacio_id', $espacio->tipo_espacio_id) == $tipo->id)>
                                {{ $tipo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nombre" class="text-sm font-semibold">Nombre</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $espacio->nombre) }}" class="fld mt-1">
                </div>

                <div>
                    <label for="capacidad" class="text-sm font-semibold">Capacidad</label>
                    <input type="number" id="capacidad" name="capacidad" min="1" value="{{ old('capacidad', $espacio->capacidad) }}" class="fld mt-1">
                </div>

                <div class="md:col-span-2">
                    <label for="descripcion" class="text-sm font-semibold">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="3" class="fld mt-1">{{ old('descripcion', $espacio->descripcion) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="precio_hora" class="text-sm font-semibold">Precio por hora</label>
                    <input type="number" id="precio_hora" name="precio_hora" min="0" step="0.01" value="{{ old('precio_hora', $espacio->precio_hora) }}" class="fld mt-1">
                </div>
                <div>
                    <label for="precio_dia" class="text-sm font-semibold">Precio por día</label>
                    <input type="number" id="precio_dia" name="precio_dia" min="0" step="0.01" value="{{ old('precio_dia', $espacio->precio_dia) }}" class="fld mt-1">
                </div>
            </div>

            <div>
                <p class="mb-2 text-sm font-semibold">Servicios</p>
                <div class="flex flex-wrap gap-2">
                    @foreach ($servicios as $servicio)
                        <label>
                            <input type="checkbox" name="servicios[]" value="{{ $servicio->id }}" class="peer sr-only"
                                @checked(in_array($servicio->id, old('servicios', $espacio->servicios->pluck('id')->all())))>
                            <span class="chip inline-block cursor-pointer peer-checked:border-ink peer-checked:bg-ink peer-checked:text-surface">
                                {{ $servicio->nombre }}
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <p class="mb-2 text-sm font-semibold">Horario de apertura</p>
                <div class="overflow-x-auto rounded-lg border border-line">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-soft text-mute">
                            <tr>
                                <th class="p-3">Día</th>
                                <th class="p-3">Apertura</th>
                                <th class="p-3">Cierre</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dias as $dia)
                                @php($horario = $horarios->get($loop->iteration))
                                <tr class="border-t border-line">
                                    <td class="p-3">{{ $dia }}</td>
                                    <td class="p-3">
                                        <input type="time" name="apertura[{{ $loop->iteration }}]"
                                            value="{{ $horario ? substr($horario->hora_apertura, 0, 5) : '' }}" class="fld py-2">
                                    </td>
                                    <td class="p-3">
                                        <input type="time" name="cierre[{{ $loop->iteration }}]"
                                            value="{{ $horario ? substr($horario->hora_cierre, 0, 5) : '' }}" class="fld py-2">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <p class="mb-2 text-sm font-semibold">Imagen</p>
                <label class="block cursor-pointer rounded-xl border-2 border-dashed border-line p-10 text-center text-mute hover:bg-soft">
                    <input type="file" name="imagen" accept="image/*" class="sr-only">
                    Arrastra una foto o elige un archivo
                </label>
                <p class="mt-1 text-xs text-mute">Déjala vacía para mantener la imagen actual.</p>
            </div>

            <div class="md:w-1/2">
                <label for="estado" class="text-sm font-semibold">Estado</label>
                <select id="estado" name="estado" class="fld mt-1">
                    <option value="borrador" @selected(old('estado', $espacio->estado) === 'borrador')>Borrador</option>
                    <option value="publicado" @selected(old('estado', $espacio->estado) === 'publicado')>Publicado</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-main px-8 py-3">Guardar cambios</button>
                <a href="{{ route('espacios.index') }}" class="rounded-lg border border-line px-8 py-3 font-semibold hover:bg-soft">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
