<?php

namespace App\Http\Controllers;

use App\Models\Estudiante;
use App\Models\Materia;
use App\Models\Asistencia;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEstudiantes = Estudiante::count();
        $totalMaterias = Materia::count();
        
        $hoy = date('Y-m-d');
        $presentesHoy = Asistencia::where('fecha', $hoy)->where('estado', 'Presente')->count();
        $ausentesHoy = Asistencia::where('fecha', $hoy)->where('estado', 'Ausente')->count();

        return view('dashboard', compact('totalEstudiantes', 'totalMaterias', 'presentesHoy', 'ausentesHoy'));
    }
}
