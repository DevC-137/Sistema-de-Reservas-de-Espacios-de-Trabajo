@extends('layouts.app')

@section('title', 'Espacios')

@section('content')
    @include('partials.admin-nav')

    <div>
        <div>
            <h1>Mis espacios</h1>
            <p>Espacios que administras y publicas.</p>
        </div>
        <a href="{{ route('espacios.create') }}">+ Nuevo espacio</a>
    </div>

@endsection
