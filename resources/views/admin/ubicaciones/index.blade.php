@extends('layouts.app')

@section('title', 'Ubicaciones')

@section('content')
    @include('partials.admin-nav')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold md:text-3xl">Ubicaciones</h1>
            <p class="text-mute">Sedes que administras.</p>
        </div>
        <a href="{{ route('ubicaciones.create') }}" class="btn-main px-5 py-3 text-sm">+ Nueva ubicación</a>
    </div>

@endsection
