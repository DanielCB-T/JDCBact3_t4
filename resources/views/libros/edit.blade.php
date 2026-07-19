@extends('layouts.app')

@section('titulo', 'Editar libro')

@section('contenido')
    <h1 class="text-2xl font-bold text-slate-800 mb-6">Editar libro</h1>

    <form action="{{ route('libros.update', $libro) }}" method="POST" class="bg-white rounded-xl shadow p-6 space-y-5 max-w-2xl">
        @csrf
        @method('PUT')
        @include('libros._form')

        <div class="pt-2 flex gap-3">
            <button class="bg-sky-600 hover:bg-sky-700 text-white text-sm font-medium px-5 py-2 rounded-lg">
                Actualizar
            </button>
            <a href="{{ route('libros.index') }}" class="text-sm text-slate-500 hover:text-slate-700 px-2 py-2">
                Cancelar
            </a>
        </div>
    </form>
@endsection
