<?php

namespace App\Http\Controllers;

use App\Models\Requerimiento;
use App\Models\Proyecto;
use Illuminate\Http\Request;

class RequerimientoController extends Controller
{
    // Listar requerimientos de un proyecto
    public function index(Proyecto $proyecto)
    {
        $requerimientos = $proyecto->requerimientos;
        return view('requerimientos.index', compact('proyecto', 'requerimientos'));
    }

    // Mostrar formulario de creación
    public function create(Proyecto $proyecto)
    {
        return view('requerimientos.create', compact('proyecto'));
    }

    // Guardar nuevo requerimiento
    public function store(Request $request, Proyecto $proyecto)
    {
        $proyecto->requerimientos()->create($request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
        ]));

        return redirect()->route('proyectos.show', $proyecto->id)
                         ->with('success', 'Requerimiento creado correctamente');
    }

    // Mostrar un requerimiento específico
    public function show(Requerimiento $requerimiento)
    {
        return view('requerimientos.show', compact('requerimiento'));
    }

    // Mostrar formulario de edición
    public function edit(Requerimiento $requerimiento)
    {
        return view('requerimientos.edit', compact('requerimiento'));
    }

    // Actualizar requerimiento
    public function update(Request $request, Requerimiento $requerimiento)
    {
        $requerimiento->update($request->validate([
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
        ]));

        return redirect()->route('proyectos.show', $requerimiento->proyecto_id)
                         ->with('success', 'Requerimiento actualizado correctamente');
    }

    // Eliminar requerimiento
    public function destroy(Requerimiento $requerimiento)
    {
        $proyectoId = $requerimiento->proyecto_id;
        $requerimiento->delete();

        return redirect()->route('proyectos.show', $proyectoId)
                         ->with('success', 'Requerimiento eliminado correctamente');
    }
}
