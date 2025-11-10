@extends('layouts.app_rbm')

@section('title', 'Detalle de Categoría')
@section('header', 'Detalle de Categoría')

@section('content')
  <a href="{{ route('categorias-rbm.index') }}">← Volver al listado</a>

  <div class="detalle">
    <h2><strong>Nombre:</strong>{{ $categoria->nombre }}</h2>
    <p><strong>ID:</strong> {{ $categoria->id }}</p>
    <p><strong>Descripción:</strong> {{ $categoria->descripcion }}</p>
    <p><strong>Stock:</strong> {{ $categoria->stock }}</p>
    <p><strong>Precio:</strong> {{ $categoria->precio }} €</p>
  </div>
@endsection
