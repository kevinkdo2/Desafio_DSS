@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
    <div class="px-4 py-5 sm:px-6">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Tomar Asistencia</h3>
    </div>
    <div class="px-4 py-5 sm:px-6 bg-gray-50 border-t border-gray-200">
        <form action="{{ route('asistencias.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700">Materia</label>
                <select name="materia_id" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Seleccione una materia...</option>
                    @foreach($materias as $mat)
                        <option value="{{ $mat->id }}" {{ $materia_id == $mat->id ? 'selected' : '' }}>{{ $mat->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Fecha</label>
                <input type="date" name="fecha" value="{{ $fecha }}" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <button type="submit" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">Cargar Estudiantes</button>
            </div>
        </form>
    </div>
</div>

@if($materia_id)
<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <form action="{{ route('asistencias.store') }}" method="POST">
        @csrf
        <input type="hidden" name="materia_id" value="{{ $materia_id }}">
        <input type="hidden" name="fecha" value="{{ $fecha }}">
        
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estudiante</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">¿Presente?</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($estudiantes as $est)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $est->nombre }} {{ $est->apellido }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <input type="checkbox" name="asistencias[{{ $est->id }}]" value="1" 
                            class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded"
                            {{ (isset($asistenciasHoy[$est->id]) && $asistenciasHoy[$est->id] == 'Presente') ? 'checked' : '' }}>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="px-6 py-4 text-center text-sm text-gray-500">No hay estudiantes para mostrar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        @if($estudiantes->count() > 0)
        <div class="px-4 py-3 bg-gray-50 text-right sm:px-6 border-t border-gray-200">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">Guardar Asistencia</button>
        </div>
        @endif
    </form>
</div>
@endif
@endsection
