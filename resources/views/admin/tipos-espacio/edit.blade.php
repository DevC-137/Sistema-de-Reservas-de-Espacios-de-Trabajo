@extends('layouts.app')

@section('title', 'Editar tipo de espacio')

@section('content')
    @include('partials.admin-nav')

    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-semibold md:text-3xl">Editar tipo de espacio</h1>

        @if ($errors->any())
            <div class="mb-4 rounded-lg b-wait p-3 text-sm">
                Revisa los campos del formulario.
            </div>
        @endif

        <form action="{{ route('tipos-espacio.update', $tipo) }}" method="POST" class="space-y-4 rounded-xl border border-line p-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nombre" class="text-sm font-semibold">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $tipo->nombre) }}" class="fld mt-1">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-main px-8 py-3">Guardar cambios</button>
                <a href="{{ route('tipos-espacio.index') }}" class="rounded-lg border border-line px-8 py-3 font-semibold hover:bg-soft">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
