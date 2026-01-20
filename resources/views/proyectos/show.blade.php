@extends('layouts.app')

@section('title', 'Detalle del Proyecto')

@section('content')
<div class="container">
    <div class="row">
        <!-- Columna izquierda: información del proyecto -->
        <div class="col-md-8">
            <h1>{{ $proyecto->nombre }}</h1>
            <p>{{ $proyecto->descripcion }}</p>
        </div>
        


        <!-- Columna derecha: recuadro de requerimientos -->
        <div class="col-md-4">
            <a href="{{ route('proyectos.pdf', $proyecto->id) }}" class="btn btn-danger mb-3">
            Descargar PDF de Requerimientos
        </a>
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    Requerimientos
                </div>
                <div class="card-body">
                    <a href="{{ route('proyectos.requerimientos.create', $proyecto->id) }}" class="btn btn-sm btn-success mb-3">
                        Nuevo Requerimiento
                    </a>

                    <ul class="list-group">
                        @forelse($proyecto->requerimientos as $req)
                            <li class="list-group-item">
                                <strong>{{ $req->titulo }}</strong><br>
                                {{ $req->descripcion }}
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No hay requerimientos aún.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
