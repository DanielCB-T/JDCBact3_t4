<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Categoria;
use App\Models\Libro;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    /**
     * Listado paginado de libros, con su categoría y autores cargados.
     */
    public function index(Request $request)
    {
        $libros = Libro::with(['categoria', 'autores'])
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $query->where('titulo', 'like', '%' . $request->input('buscar') . '%');
            })
            ->orderBy('titulo')
            ->paginate(10)
            ->withQueryString();

        return view('libros.index', compact('libros'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $autores = Autor::orderBy('nombre')->get();

        return view('libros.create', compact('categorias', 'autores'));
    }

    public function store(Request $request)
    {
        $datos = $this->validarDatos($request);

        $libro = Libro::create($datos);
        $libro->autores()->sync($request->input('autores', []));

        return redirect()
            ->route('libros.index')
            ->with('exito', 'Libro creado correctamente.');
    }

    public function show(Libro $libro)
    {
        $libro->load(['categoria', 'autores']);

        return view('libros.show', compact('libro'));
    }

    public function edit(Libro $libro)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $autores = Autor::orderBy('nombre')->get();
        $libro->load('autores');

        return view('libros.edit', compact('libro', 'categorias', 'autores'));
    }

    public function update(Request $request, Libro $libro)
    {
        $datos = $this->validarDatos($request, $libro->id);

        $libro->update($datos);
        $libro->autores()->sync($request->input('autores', []));

        return redirect()
            ->route('libros.index')
            ->with('exito', 'Libro actualizado correctamente.');
    }

    public function destroy(Libro $libro)
    {
        $libro->delete();

        return redirect()
            ->route('libros.index')
            ->with('exito', 'Libro eliminado correctamente.');
    }

    private function validarDatos(Request $request, ?int $idIgnorar = null): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:200'],
            'isbn' => [
                'required', 'string', 'max:20',
                'unique:libros,isbn' . ($idIgnorar ? ",{$idIgnorar}" : ''),
            ],
            'anio_publicacion' => ['required', 'integer', 'min:1400', 'max:' . (date('Y') + 1)],
            'precio' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'autores' => ['nullable', 'array'],
            'autores.*' => ['exists:autores,id'],
        ]);
    }
}
