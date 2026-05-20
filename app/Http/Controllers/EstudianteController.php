<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Materia;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $estudiantes = Estudiante::when($search, function ($query, $search) {
            return $query->where('nombre', 'like', "%{$search}%")
                         ->orWhere('apellido', 'like', "%{$search}%")
                         ->orWhere('numero_carnet', 'like', "%{$search}%");
        })->get();

        return view('estudiantes.index', compact('estudiantes', 'search'));
    }

    public function create()
    {
        $materias = Materia::all();
        return view('estudiantes.create', compact('materias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'numero_carnet' => 'nullable|unique:estudiantes',
            'materias' => 'array'
        ]);

        $estudiante = Estudiante::create($request->all());
        
        if ($request->has('materias')) {
            $estudiante->materias()->sync($request->input('materias'));
        }

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante registrado con éxito.');
    }

    public function show(Estudiante $estudiante)
    {
        return view('estudiantes.show', compact('estudiante'));
    }

    public function edit(Estudiante $estudiante)
    {
        $materias = Materia::all();
        return view('estudiantes.edit', compact('estudiante', 'materias'));
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'numero_carnet' => 'nullable|unique:estudiantes,numero_carnet,' . $estudiante->id,
            'materias' => 'array'
        ]);

        $estudiante->update($request->all());
        
        $estudiante->materias()->sync($request->input('materias', []));

        return redirect()->route('estudiantes.index')->with('success', 'Estudiante actualizado.');
    }

    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        return redirect()->route('estudiantes.index')->with('success', 'Estudiante eliminado.');
    }
}
