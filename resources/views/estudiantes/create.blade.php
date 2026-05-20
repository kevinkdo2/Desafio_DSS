@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto bg-white shadow sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6">
        <h3 class="text-lg font-medium text-gray-900">Registrar Estudiante</h3>
    </div>
    <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
        <form action="{{ route('estudiantes.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Nombre</label>
                <input type="text" name="nombre" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Apellido</label>
                <input type="text" name="apellido" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Número de Carnet</label>
                <input type="text" name="numero_carnet" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            
            <div class="pt-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Inscribir en Materias</label>
                <div class="bg-gray-50 border border-gray-200 rounded-md p-4 space-y-2 max-h-48 overflow-y-auto">
                    @forelse($materias as $materia)
                        <div class="flex items-center">
                            <input id="materia_{{ $materia->id }}" name="materias[]" value="{{ $materia->id }}" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="materia_{{ $materia->id }}" class="ml-2 block text-sm text-gray-900">
                                {{ $materia->nombre }}
                            </label>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No hay materias disponibles en el sistema.</p>
                    @endforelse
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <a href="{{ route('estudiantes.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded mr-2">Cancelar</a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection
