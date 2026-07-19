@extends('layouts.app')

@section('titulo', $libro->titulo)

@section('contenido')
    <div class="mb-6">
        <a href="{{ route('libros.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Volver a libros</a>
    </div>

    <div class="bg-white rounded-xl shadow p-6 max-w-2xl">
        <h1 class="text-2xl font-bold text-slate-800 mb-1">{{ $libro->titulo }}</h1>
        <p class="text-sm text-slate-500 mb-6">ISBN: {{ $libro->isbn }}</p>

        <dl class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div>
                <dt class="text-slate-500">Año de publicación</dt>
                <dd class="font-medium text-slate-800">{{ $libro->anio_publicacion }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Precio</dt>
                <dd class="font-medium text-slate-800">${{ number_format($libro->precio, 2) }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Stock</dt>
                <dd class="font-medium text-slate-800">{{ $libro->stock }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Categoría</dt>
                <dd>
                    <a href="{{ route('categorias.show', $libro->categoria) }}"
                       class="inline-block bg-indigo-100 text-indigo-700 text-xs px-2 py-1 rounded-full">
                        {{ $libro->categoria->nombre }}
                    </a>
                </dd>
            </div>
        </dl>

        <div>
            <p class="text-sm font-semibold text-slate-700 mb-2">Autores</p>
            <div class="flex flex-wrap gap-2">
                @forelse ($libro->autores as $autor)
                    <a href="{{ route('autores.show', $autor) }}"
                       class="inline-block bg-amber-100 text-amber-700 text-xs px-3 py-1 rounded-full">
                        {{ $autor->nombre }}
                    </a>
                @empty
                    <p class="text-sm text-slate-400">Este libro no tiene autores asignados.</p>
                @endforelse
            </div>
        </div>

        <div class="mt-8 flex gap-3">
            <a href="{{ route('libros.edit', $libro) }}"
               class="bg-sky-600 hover:bg-sky-700 text-white text-sm px-4 py-2 rounded-lg">Editar</a>
            <form action="{{ route('libros.destroy', $libro) }}" method="POST"
                  onsubmit="return confirm('¿Eliminar este libro?');">
                @csrf
                @method('DELETE')
                <button class="bg-red-600 hover:bg-red-700 text-white text-sm px-4 py-2 rounded-lg">Eliminar</button>
            </form>
        </div>
    </div>
@endsection
