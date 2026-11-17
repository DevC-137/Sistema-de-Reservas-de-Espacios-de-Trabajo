@extends('layouts.app')

@section('title', 'Nuevo tipo de espacio')

@section('content')
    @include('partials.admin-nav')

    <div class="mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-semibold md:text-3xl">Nuevo tipo de espacio</h1>

        @if ($errors->any())
            <div class="mb-4 rounded-lg b-wait p-3 text-sm">
                Revisa los campos del formulario.
            </div>
        @endif

        <form action="{{ route('tipos-espacio.store') }}" method="POST" class="space-y-4 rounded-xl border border-line p-6">
            @csrf

            <div>
                <label for="nombre" class="text-sm font-semibold">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" class="fld mt-1" placeholder="Sala de reuniones">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="btn-main px-8 py-3">Guardar</button>
                <a href="{{ route('tipos-espacio.index') }}" class="rounded-lg border border-line px-8 py-3 font-semibold hover:bg-soft">Cancelar</a>
            </div>
        </form>
    </div>
@endsection
