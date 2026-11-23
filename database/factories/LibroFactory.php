<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Libro>
 */
class LibroFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'isbn' => fake()->bothify('#############'),
            'titulo' => fake()->title(),
            'autor' => fake()->firstName(),
            'ejemplares' => fake()->numberBetween(1, 10)

        ];
    }
}
