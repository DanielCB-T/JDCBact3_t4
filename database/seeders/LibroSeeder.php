<?php

namespace Database\Seeders;

use App\Models\Autor;
use App\Models\Categoria;
use App\Models\Libro;
use Illuminate\Database\Seeder;

class LibroSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaIds = Categoria::pluck('id');
        $autorIds = Autor::pluck('id');

        Libro::factory()
            ->count(20)
            ->create()
            ->each(function (Libro $libro) use ($categoriaIds, $autorIds) {
                // Asigna una categoria existente aleatoria (relación uno a muchos).
                $libro->update([
                    'categoria_id' => $categoriaIds->random(),
                ]);

                // Asigna entre 1 y 3 autores aleatorios (relación muchos a muchos).
                $libro->autores()->attach(
                    $autorIds->random(rand(1, 3))->all()
                );
            });
    }
}
