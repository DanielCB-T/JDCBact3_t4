@extends('layouts.app')

@section('titulo', 'Libros')

@section('contenido')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Libros</h1>
        <a href="{{ route('libros.create') }}"
           class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium px-4 py-2 rounded-lg shadow">
            + Nuevo libro
        </a>
    </div>

    <form method="GET" action="{{ route('libros.index') }}" class="mb-6 flex gap-2">
        <input type="text" name="buscar" value="{{ request('buscar') }}"
               placeholder="Buscar por título..."
               class="w-full sm:w-72 rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-sm">
        <button class="bg-slate-700 hover:bg-slate-800 text-white text-sm px-4 py-2 rounded-lg">Buscar</button>
    </form>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Título</th>
                    <th class="px-4 py-3">ISBN</th>
                    <th class="px-4 py-3">Año</th>
                    <th class="px-4 py-3">Precio</th>
                    <th class="px-4 py-3">Stock</th>
                    <th class="px-4 py-3">Categoría</th>
                    <th class="px-4 py-3">Autores</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($libros as $libro)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-medium text-slate-800">{{ $libro->titulo }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $libro->isbn }}</td>
                        <td class="px-4 py-3">{{ $libro->anio_publicacion }}</td>
                        <td class="px-4 py-3">${{ number_format($libro->precio, 2) }}</td>
                        <td class="px-4 py-3">{{ $libro->stock }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded-full">
                                {{ $libro->categoria->nombre }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            @foreach ($libro->autores as $autor)
                                <span class="inline-block bg-amber-100 text-amber-700 text-xs px-2 py-1 rounded-full mb-1">
                                    {{ $autor->nombre }}
                                </span>
                            @endforeach
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('libros.show', $libro) }}"
                                   class="text-slate-600 hover:text-slate-900 text-xs font-medium">Ver</a>
                                <a href="{{ route('libros.edit', $libro) }}"
                                   class="text-sky-600 hover:text-sky-800 text-xs font-medium">Editar</a>
                                <form action="{{ route('libros.destroy', $libro) }}" method="POST"
                                      onsubmit="return confirm('¿Eliminar este libro?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-800 text-xs font-medium">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-slate-400">No hay libros registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $libros->links() }}
    </div>
@endsection
