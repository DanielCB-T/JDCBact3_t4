<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre ?? '') }}"
           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Descripción</label>
    <textarea name="descripcion" rows="3"
              class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>
</div>
