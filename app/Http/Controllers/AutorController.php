<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index()
    {
        $autores = Autor::withCount('libros')
            ->orderBy('nombre')
            ->paginate(10);

        return view('autores.index', compact('autores'));
    }

    public function create()
    {
        return view('autores.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'nacionalidad' => ['nullable', 'string', 'max:100'],
        ]);

        Autor::create($datos);

        return redirect()
            ->route('autores.index')
            ->with('exito', 'Autor creado correctamente.');
    }

    public function show(Autor $autor)
    {
        // Relación muchos a muchos: libros escritos por este autor.
        $libros = $autor->libros()->with('categoria')->orderBy('titulo')->paginate(10);

        return view('autores.show', compact('autor', 'libros'));
    }

    public function edit(Autor $autor)
    {
        return view('autores.edit', compact('autor'));
    }

    public function update(Request $request, Autor $autor)
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'nacionalidad' => ['nullable', 'string', 'max:100'],
        ]);

        $autor->update($datos);

        return redirect()
            ->route('autores.index')
            ->with('exito', 'Autor actualizado correctamente.');
    }

    public function destroy(Autor $autor)
    {
        $autor->delete();

        return redirect()
            ->route('autores.index')
            ->with('exito', 'Autor eliminado correctamente.');
    }
}
