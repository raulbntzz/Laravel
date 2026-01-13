@extends('layouts.app')

@section('title', 'Lista de Tareas Personales')

@section('content')
<h1>Lista de Tareas Personales</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div>
    <a href="{{ route('tareas.create') }}" class="btn">Nueva Tarea</a>
</div>

@if($tasks->count() > 0)
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $index => $task)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $task->titulo }}</td>
                <td>{{ $task->descripcion ? Str::limit($task->descripcion, 50) : 'Sin descripción' }}</td>
                <td>{{ $task->estado === 'pendiente' ? 'Pendiente' : 'Completada' }}</td>
                <td>{{ $task->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('tareas.edit', $task) }}" class="btn">Editar</a>
                    <form action="{{ route('tareas.destroy', $task) }}" method="POST" style="display: inline;" onsubmit="return confirm('¿Eliminar esta tarea?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endif

<p>Total: {{ $tasks->count() }} | Pendientes: {{ $tasks->where('estado', 'pendiente')->count() }} | Completadas: {{ $tasks->where('estado', 'completada')->count() }}</p>
@endsection
