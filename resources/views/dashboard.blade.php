@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">Dashboard de Asistencia</h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between transition transform hover:-translate-y-1 hover:shadow-lg">
            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Estudiantes</h3>
            <p class="mt-2 text-4xl font-extrabold text-indigo-600">{{ $totalEstudiantes }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between transition transform hover:-translate-y-1 hover:shadow-lg">
            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Materias</h3>
            <p class="mt-2 text-4xl font-extrabold text-indigo-600">{{ $totalMaterias }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between transition transform hover:-translate-y-1 hover:shadow-lg">
            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Presentes Hoy</h3>
            <p class="mt-2 text-4xl font-extrabold text-green-500">{{ $presentesHoy }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col justify-between transition transform hover:-translate-y-1 hover:shadow-lg">
            <h3 class="text-sm font-medium text-gray-500 uppercase tracking-wider">Ausentes Hoy</h3>
            <p class="mt-2 text-4xl font-extrabold text-red-500">{{ $ausentesHoy }}</p>
        </div>
    </div>
</div>
@endsection
