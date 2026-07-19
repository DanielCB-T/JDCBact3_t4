<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Ficción',
            'Ciencia',
            'Historia',
            'Tecnología',
            'Poesía',
            'Infantil',
        ];

        foreach ($categorias as $nombre) {
            Categoria::firstOrCreate(
                ['nombre' => $nombre],
                ['descripcion' => "Libros del género {$nombre}."]
            );
        }
    }
}
