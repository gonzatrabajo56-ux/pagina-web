@extends('layouts.app')

@section('title', 'Crear Proyecto')

@section('content')
<div class="container">
    <div class="row">
        <!-- Columna izquierda: formulario de proyecto -->
        <div class="col-md-8">
            <h1 class="mb-4">Nuevo Proyecto</h1>

            <form action="{{ route('proyectos.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre del Proyecto</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <textarea name="descripcion" id="descripcion" class="form-control" rows="4"></textarea>
                </div>

                <button type="submit" class="btn btn-success">Guardar</button>
                <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>

        <!-- Columna derecha: recuadro de requerimientos -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Requerimientos
                </div>
                <div class="card-body">
                    <p class="text-muted">Aquí podrás agregar requerimientos una vez creado el proyecto.</p>
                    <p class="small">Después de guardar el proyecto, verás un botón para añadir requerimientos en la vista del proyecto.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

