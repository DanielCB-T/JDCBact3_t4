@extends('layouts.app')

@section('titulo', $categoria->nombre)

@section('contenido')
    <div class="mb-6">
        <a href="{{ route('categorias.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Volver a categorías</a>
    </div>

    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <h1 class="text-2xl font-bold text-slate-800 mb-2">{{ $categoria->nombre }}</h1>
        <p class="text-sm text-slate-500">{{ $categoria->descripcion }}</p>
    </div>

    <h2 class="text-lg font-semibold text-slate-700 mb-3">
        Libros en esta categoría (relación uno a muchos)
    </h2>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="min-w-full text-sm text-left">
            <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Título</th>
                    <th class="px-4 py-3">ISBN</th>
                    <th class="px-4 py-3">Año</th>
                    <th class="px-4 py-3">Precio</th>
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
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('libros.show', $libro) }}"
                               class="text-slate-600 hover:text-slate-900 text-xs font-medium">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-400">Esta categoría aún no tiene libros.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $libros->links() }}
    </div>
@endsection
