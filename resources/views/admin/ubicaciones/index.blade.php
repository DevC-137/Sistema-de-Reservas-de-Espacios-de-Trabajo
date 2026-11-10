@extends('layouts.app')

@section('title', 'Ubicaciones')

@section('content')
    @include('partials.admin-nav')

    <div>
        <div>
            <h1>Ubicaciones</h1>
            <p>Sedes que administras.</p>
        </div>
        <a href="{{ route('ubicaciones.create') }}">+ Nueva ubicación</a>
    </div>

@endsection
