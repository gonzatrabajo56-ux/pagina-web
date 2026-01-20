@extends('layouts.app')

@section('title', 'Crear Requerimiento')

@section('content')
<div class="container">
    <div class="row">
        <!-- Columna izquierda: formulario -->
        <div class="col-md-8">
            <h1 class="mb-4">Nuevo Requerimiento para {{ $proyecto->nombre }}</h1>

            <form action="{{ route('proyectos.requerimientos.store', $proyecto->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="titulo" class="form-label">Título</label>
                    <input type="text" name="titulo" id="titulo" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" rows="4" required></textarea>
                </div>

                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('proyectos.show', $proyecto->id) }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>

        <!-- Columna derecha: recuadro informativo -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Proyecto
                </div>
                <div class="card-body">
                    <h5>{{ $proyecto->nombre }}</h5>
                    <p>{{ $proyecto->descripcion }}</p>
                    <p class="small text-muted">Este requerimiento quedará asociado automáticamente a este proyecto.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
