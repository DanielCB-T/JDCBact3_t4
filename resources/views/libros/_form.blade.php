@php
    $autoresSeleccionados = old('autores', isset($libro) ? $libro->autores->pluck('id')->toArray() : []);
@endphp

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Título</label>
    <input type="text" name="titulo" value="{{ old('titulo', $libro->titulo ?? '') }}"
           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">ISBN</label>
        <input type="text" name="isbn" value="{{ old('isbn', $libro->isbn ?? '') }}"
               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Año de publicación</label>
        <input type="number" name="anio_publicacion" value="{{ old('anio_publicacion', $libro->anio_publicacion ?? '') }}"
               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Precio</label>
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $libro->precio ?? '') }}"
               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $libro->stock ?? 0) }}"
               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Categoría</label>
    <select name="categoria_id"
            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
        <option value="">-- Selecciona una categoría --</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}"
                @selected(old('categoria_id', $libro->categoria_id ?? '') == $categoria->id)>
                {{ $categoria->nombre }}
            </option>
        @endforeach
    </select>
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-2">Autores</label>
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
        @foreach ($autores as $autor)
            <label class="flex items-center gap-2 text-base bg-gray-50 rounded-lg px-4 py-3 border border-gray-200">
                <input type="checkbox" name="autores[]" value="{{ $autor->id }}"
                       class="rounded w-5 h-5 border-gray-300 text-sky-600 focus:ring-sky-500"
                       @checked(in_array($autor->id, $autoresSeleccionados))>
                {{ $autor->nombre }}
            </label>
        @endforeach
    </div>
</div>
