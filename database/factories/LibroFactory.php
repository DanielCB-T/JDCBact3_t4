<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;

class LibroFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titulo' => ucfirst(fake()->words(4, true)),
            'isbn' => fake()->unique()->numerify('978-#-###-#####-#'),
            'anio_publicacion' => fake()->numberBetween(1950, 2025),
            'precio' => fake()->randomFloat(2, 5, 80),
            'stock' => fake()->numberBetween(0, 100),
            // Si no se pasa una categoria_id explícita, crea/usa una existente.
            'categoria_id' => Categoria::factory(),
        ];
    }
}
