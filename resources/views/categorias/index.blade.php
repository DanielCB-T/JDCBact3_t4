@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Categorías</h1>
        <a href="{{ route('categorias.create') }}"
           class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow">
            + Nueva categoría
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3"># Libros</th>
                    <th class="px-4 py-3">Descripción</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($categorias as $categoria)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $categoria->nombre }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded-full">
                                {{ $categoria->libros_count }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ Str::limit($categoria->descripcion, 60) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('categorias.show', $categoria) }}"
                                   class="text-slate-600 hover:text-slate-900 text-xs font-medium">Ver libros</a>
                                <a href="{{ route('categorias.edit', $categoria) }}"
                                   class="text-sky-600 hover:text-sky-800 text-xs font-medium">Editar</a>
                                <form action="{{ route('categorias.destroy', $categoria) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar esta categoría? Se eliminarán también sus libros.');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800 text-xs font-medium">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-slate-400">No hay categorías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $categorias->links() }}
    </div>
@endsection
