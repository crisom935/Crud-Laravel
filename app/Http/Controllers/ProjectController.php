<?php

namespace App\Http\Controllers;

use App\Models\Project; // <--- AGREGA ESTO ARRIBA
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
    {
        // 1. Pedir todos los registros a la BD
        $projects = Project::all(); 

        // 2. Retornar la vista y pasarle la variable $projects
        // compact('projects') es un truco de Laravel que crea un array ['projects' => $projects]
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // 1. Muestra el formulario
    public function create()
    {
        return view('projects.create');
    }

    // 2. Recibe los datos y guarda en la BD
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        Project::create($request->all());

        // TRUCO PRO: Redirigir + Enviar un mensaje "flash" (temporal)
        return redirect()->route('proyectos.index')
            ->with('success', '¡Proyecto creado correctamente!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    // 1. Muestra el formulario con los datos viejos
    public function edit($id)
    {
        // Buscamos el proyecto por su ID
        $project = Project::find($id);
        
        // Retornamos la vista de editar (que crearemos ahorita)
        return view('projects.edit', compact('project'));
    }

    // 2. Guarda los cambios
    public function update(Request $request, $id)
    {
        // Validamos igual que al crear
        $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        // Buscamos el proyecto
        $project = Project::find($id);

        // Actualizamos con los nuevos datos
        $project->update($request->all());

        // Redirigimos al index
        return redirect()->route('proyectos.index');
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id)
    {
        // 1. Buscamos el proyecto que queremos matar
        $project = Project::find($id);

        // 2. ¡Pum! Lo borramos
        $project->delete();

        // 3. Nos regresamos a la lista
        return redirect()->route('proyectos.index');
    }
}
