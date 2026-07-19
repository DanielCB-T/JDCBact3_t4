<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AutorFactory extends Factory
{
    public function definition(): array
    {
        $nacionalidades = [
            'Mexicana', 'Colombiana', 'Argentina', 'Española',
            'Peruana', 'Chilena', 'Estadounidense', 'Francesa',
            'Británica', 'Japonesa',
        ];

        return [
            'nombre' => fake()->name(),
            'nacionalidad' => fake()->randomElement($nacionalidades),
        ];
    }
}
