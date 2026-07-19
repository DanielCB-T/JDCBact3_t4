<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre', $autor->nombre ?? '') }}"
           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Nacionalidad</label>
    <input type="text" name="nacionalidad" value="{{ old('nacionalidad', $autor->nacionalidad ?? '') }}"
           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-sky-500 focus:ring-sky-500 text-base px-4 py-3">
</div>
