@extends('app')
@section('tittle', 'Sistema - Categorias')

@push('css')
    <link rel="stylesheet" href="{{ asset('css/mantenimiento.css') }}">
@endpush

@section('contenido')
    <h2>Categoria</h2>
    <p>Este es el contenido de la categoria</p>
@endsection

@push('scripts')
    <script src="{{ asset('js/mantenimiento.js') }}"></script>
@endpush