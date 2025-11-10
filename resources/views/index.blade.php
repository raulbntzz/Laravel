@extends('layouts.app_rbm')

@section('title', 'Listado de categorías')
@section('header', 'Listado de categorías')

@section('content')
  @if(session('status'))
    <p style="color: green">{{ session('status') }}</p>
  @endif

  <form method="POST" action="{{ route('categorias-rbm.store') }}">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="text" name="descripcion" placeholder="Descripción" required>
    <input type="number" name="stock" placeholder="Stock" required>
    <input type="number" step="0.1" name="precio" placeholder="Precio" required>
    <button type="submit">Crear categoría</button>
  </form>

  <h2>Listado</h2>
  <ul>
    @foreach($categorias as $cat)
      <li>
        <strong> ID: </strong>{{ $cat->id }} -
        <strong> Nombre: </strong>{{ $cat->nombre }} -
        <strong> Stock: </strong> {{ $cat->stock }} -
        <strong> Precio: </strong> {{ $cat->precio }}
        <a href="{{ route('categorias-rbm.show', $cat->id) }}" class="btn btn-primary btn-sm">Ver Detalle</a>
      </li>
    @endforeach
  </ul>
@endsection
