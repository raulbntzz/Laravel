@extends('layouts.app')

@section('title', 'Editar Tarea')

@section('content')
<h1>Editar Tarea</h1>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Errores:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('tareas.update', $tarea) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="titulo">Título *</label>
        <input type="text" id="titulo" name="titulo" value="{{ old('titulo', $tarea->titulo) }}" required>
        @error('titulo')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion">{{ old('descripcion', $tarea->descripcion) }}</textarea>
        @error('descripcion')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="estado">Estado *</label>
        <select id="estado" name="estado" required>
            <option value="pendiente" {{ old('estado', $tarea->estado) === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="completada" {{ old('estado', $tarea->estado) === 'completada' ? 'selected' : '' }}>Completada</option>
        </select>
        @error('estado')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <p>Creada: {{ $tarea->created_at->format('d/m/Y H:i') }} | Actualizada: {{ $tarea->updated_at->format('d/m/Y H:i') }}</p>

    <button type="submit" class="btn">Actualizar Tarea</button>
    <a href="{{ route('tareas.index') }}" class="btn">Cancelar</a>
</form>
@endsection
