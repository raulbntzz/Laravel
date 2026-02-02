@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<h1>Detalle del Producto</h1>
<a href="{{ route('products.index') }}">Volver al Listado</a>

<div>
    <p><strong>ID:</strong> {{ $product->id }}</p>
    <p><strong>Nombre:</strong> {{ $product->nombre }}</p>
    <p><strong>Precio:</strong> {{ number_format($product->precio, 2) }} €</p>
    <p><strong>Stock:</strong> {{ $product->stock }} unidades</p>
    <p><strong>Fecha de Creación:</strong> {{ $product->created_at->format('d/m/Y H:i:s') }}</p>
    <p><strong>Última Actualización:</strong> {{ $product->updated_at->format('d/m/Y H:i:s') }}</p>
</div>

<div>
    <a href="{{ route('products.edit', $product) }}">Editar Producto</a>
    <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
        @csrf
        @method('DELETE')
        <button type="submit">Eliminar Producto</button>
    </form>
</div>
@endsection
