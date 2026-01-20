<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class ProyectoController extends Controller
{
    // Listar todos los proyectos
    public function index()
    {
        $proyectos = Proyecto::all();
        return view('proyectos.index', compact('proyectos'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('proyectos.create');
    }

    // Guardar nuevo proyecto
    public function store(Request $request)
    {
        Proyecto::create($request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]));

        return redirect()->route('proyectos.index')
                         ->with('success', 'Proyecto creado correctamente');
    }

    // Mostrar un proyecto específico
    public function show(Proyecto $proyecto)
    {
        return view('proyectos.show', compact('proyecto'));
    }

    // Mostrar formulario de edición
    public function edit(Proyecto $proyecto)
    {
        return view('proyectos.edit', compact('proyecto'));
    }

    // Actualizar proyecto
    public function update(Request $request, Proyecto $proyecto)
    {
        $proyecto->update($request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]));

        return redirect()->route('proyectos.index')
                         ->with('success', 'Proyecto actualizado correctamente');
    }

    // Eliminar proyecto
    public function destroy(Proyecto $proyecto)
    {
        $proyecto->delete();
        return redirect()->route('proyectos.index')
                         ->with('success', 'Proyecto eliminado correctamente');
    }
        public function exportPdf(Proyecto $proyecto)
    {
        $pdf = Pdf::loadView('proyectos.pdf', compact('proyecto'));
        return $pdf->download('proyecto_'.$proyecto->id.'_requerimientos.pdf');
    }


}
