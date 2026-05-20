@extends('layouts.app')

@section('content')
<div class="bg-white shadow overflow-hidden sm:rounded-lg">
    <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
        <h3 class="text-lg leading-6 font-medium text-gray-900">Lista de Estudiantes</h3>
        <a href="{{ route('estudiantes.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded shadow">Registrar Estudiante</a>
    </div>
    <div class="px-4 py-3 border-t border-gray-200 bg-gray-50">
        <form method="GET" action="{{ route('estudiantes.index') }}" class="flex">
            <input type="text" name="search" value="{{ $search }}" placeholder="Buscar por nombre o carnet..." class="shadow-sm focus:ring-indigo-500 focus:border-indigo-500 block w-full sm:text-sm border-gray-300 rounded-md p-2 border">
            <button type="submit" class="ml-3 bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded shadow">Buscar</button>
        </form>
    </div>
    <table class="min-w-full divide-y divide-gray-200 border-t border-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Apellido</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nº Carnet</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($estudiantes as $est)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $est->nombre }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $est->apellido }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $est->numero_carnet ?? 'N/A' }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                    <a href="{{ route('estudiantes.edit', $est) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Editar</a>
                    <form action="{{ route('estudiantes.destroy', $est) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('¿Seguro que desea eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">No hay estudiantes registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
