<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::withCount('libros')
            ->orderBy('nombre')
            ->paginate(10);

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:categorias,nombre'],
            'descripcion' => ['nullable', 'string'],
        ]);

        Categoria::create($datos);

        return redirect()
            ->route('categorias.index')
            ->with('exito', 'Categoría creada correctamente.');
    }

    public function show(Categoria $categoria)
    {
        // Relación uno a muchos: se muestran los libros de esta categoria, paginados.
        $libros = $categoria->libros()->orderBy('titulo')->paginate(10);

        return view('categorias.show', compact('categoria', 'libros'));
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'unique:categorias,nombre,' . $categoria->id],
            'descripcion' => ['nullable', 'string'],
        ]);

        $categoria->update($datos);

        return redirect()
            ->route('categorias.index')
            ->with('exito', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()
            ->route('categorias.index')
            ->with('exito', 'Categoría eliminada correctamente.');
    }
}
