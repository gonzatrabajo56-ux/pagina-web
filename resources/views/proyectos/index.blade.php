@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Lista de Proyectos</h1>

    <a href="{{ route('proyectos.create') }}" class="btn btn-primary mb-3">Nuevo Proyecto</a>

    <div class="row">
        @foreach($proyectos as $proyecto)
            <div class="col-md-4">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $proyecto->nombre }}</h5>
                        <p class="card-text">{{ $proyecto->descripcion }}</p>
                        <a href="{{ route('proyectos.show', $proyecto->id) }}" class="btn btn-success">
                            Ver Proyecto
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
