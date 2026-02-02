@extends('layouts.app')

@section('title', 'Listado de Productos RBM')

@section('content')
<h1>Gestión de Productos RBM</h1>
<a href="{{ route('products.create') }}">Nuevo Producto</a>

@if($products->count() > 0)
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio (€)</th>
                <th>Stock</th>
                <th>Fecha Creación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->nombre }}</td>
                    <td>{{ number_format($product->precio, 2) }} €</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('products.show', $product) }}">Ver</a>
                        <a href="{{ route('products.edit', $product) }}">Editar</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Está seguro de eliminar este producto?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No hay productos registrados</p>
@endif
@endsection
