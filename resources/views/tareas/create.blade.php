@extends('layouts.app')

@section('title', 'Crear Nueva Tarea')

@section('content')
<h1>Crear Nueva Tarea</h1>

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

<form action="{{ route('tareas.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label for="titulo">Título *</label>
        <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
        @error('titulo')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" name="descripcion">{{ old('descripcion') }}</textarea>
        @error('descripcion')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label for="estado">Estado *</label>
        <select id="estado" name="estado" required>
            <option value="pendiente" {{ old('estado') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="completada" {{ old('estado') === 'completada' ? 'selected' : '' }}>Completada</option>
        </select>
        @error('estado')
            <div class="error-message">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn">Guardar Tarea</button>
    <a href="{{ route('tareas.index') }}" class="btn">Cancelar</a>
</form>
@endsection
