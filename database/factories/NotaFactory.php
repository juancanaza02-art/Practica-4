<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class NotaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(3),
            'contenido' => $this->faker->paragraph(),
            'categoria' => $this->faker->randomElement(['Personal', 'Trabajo', 'Estudio', 'Ideas']),
            'fijada' => $this->faker->boolean(),
        ];
    }
}
