@extends('layouts.app')

@section('title', 'Crear Producto')

@section('content')
<h1>Crear Nuevo Producto</h1>
<a href="{{ route('products.index') }}">Volver</a>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    
    <div>
        <label for="nombre">Nombre del Producto *</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
    </div>

    <div>
        <label for="precio">Precio (€) *</label>
        <input type="number" id="precio" name="precio" value="{{ old('precio') }}" step="0.01" min="0.01" required>
    </div>

    <div>
        <label for="stock">Stock *</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0" required>
    </div>

    <div>
        <button type="submit">Crear Producto</button>
        <a href="{{ route('products.index') }}">Cancelar</a>
    </div>
</form>
@endsection
