@extends('layouts.app')

@section('title', 'Tipos de espacio')

@section('content')
    @include('partials.admin-nav')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold md:text-3xl">Tipos de espacio</h1>
            <p class="text-mute">Clasificación de los espacios publicados.</p>
        </div>
        <a href="{{ route('tipos-espacio.create') }}" class="btn-main px-5 py-3 text-sm">+ Nuevo tipo</a>
    </div>

    <div class="overflow-x-auto rounded-xl border border-line">
        <table class="w-full text-left text-sm">
            <thead class="bg-soft">
                <tr>
                    <th class="p-3">Nombre</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tipos as $tipo)
                    <tr class="border-t border-line">
                        <td class="p-3 font-semibold">{{ $tipo->nombre }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="p-10 text-center text-mute">
                            Todavía no hay tipos de espacio. Crea el primero.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
