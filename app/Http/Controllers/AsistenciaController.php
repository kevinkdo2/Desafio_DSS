<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Estudiante;
use App\Models\Materia;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $materias = Materia::all();
        $materia_id = $request->input('materia_id');
        $fecha = $request->input('fecha', date('Y-m-d'));

        $estudiantes = collect();
        $asistenciasHoy = [];

        if ($materia_id) {
            $materia = Materia::with('estudiantes')->find($materia_id);
            if ($materia) {
                $estudiantes = $materia->estudiantes;
                $asistencias = Asistencia::where('materia_id', $materia_id)
                                         ->where('fecha', $fecha)
                                         ->get()
                                         ->keyBy('estudiante_id');
                foreach($asistencias as $asistencia) {
                    $asistenciasHoy[$asistencia->estudiante_id] = $asistencia->estado;
                }
            }
        }

        return view('asistencias.index', compact('materias', 'materia_id', 'fecha', 'estudiantes', 'asistenciasHoy'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'materia_id' => 'required|exists:materias,id',
            'fecha' => 'required|date',
            'asistencias' => 'array',
        ]);

        $materia_id = $request->input('materia_id');
        $fecha = $request->input('fecha');
        $asistencias = $request->input('asistencias', []);

        $materia = Materia::find($materia_id);
        if (!$materia) {
            return back()->withErrors('Materia no encontrada');
        }

        $estudiantes = $materia->estudiantes;

        foreach ($estudiantes as $estudiante) {
            $estado = isset($asistencias[$estudiante->id]) ? 'Presente' : 'Ausente';

            Asistencia::updateOrCreate(
                [
                    'estudiante_id' => $estudiante->id,
                    'materia_id' => $materia_id,
                    'fecha' => $fecha
                ],
                ['estado' => $estado]
            );
        }

        return redirect()->route('asistencias.index', ['materia_id' => $materia_id, 'fecha' => $fecha])
                         ->with('success', 'Asistencia guardada correctamente.');
    }

    public function historial(Request $request)
    {
        $fecha = $request->input('fecha');
        
        $query = Asistencia::with(['estudiante', 'materia']);
        if ($fecha) {
            $query->where('fecha', $fecha);
        }

        $historial = $query->orderBy('fecha', 'desc')->get();

        return view('asistencias.historial', compact('historial', 'fecha'));
    }
}
