@extends('layouts.app')

@section('titulo', 'Autores')

@section('contenido')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Autores</h1>
        <a href="{{ route('autores.create') }}"
           class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow">
            + Nuevo autor
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3">Nacionalidad</th>
                    <th class="px-4 py-3"># Libros</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($autores as $autor)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $autor->nombre }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $autor->nacionalidad }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block bg-amber-100 text-amber-700 text-xs px-2 py-1 rounded-full">
                                {{ $autor->libros_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('autores.show', $autor) }}"
                                   class="text-slate-600 hover:text-slate-900 text-xs font-medium">Ver libros</a>
                                <a href="{{ route('autores.edit', $autor) }}"
                                   class="text-sky-600 hover:text-sky-800 text-xs font-medium">Editar</a>
                                <form action="{{ route('autores.destroy', $autor) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar este autor?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800 text-xs font-medium">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-400">No hay autores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $autores->links() }}
    </div>
@endsection
