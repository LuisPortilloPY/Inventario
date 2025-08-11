<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubCategoria>
 */
class SubCategoriaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'descripcion' => fake()->words(3, true),
            // El campo de categoria_id no se agrega en el factory por que se va a agregar
            // desde el seeder de categoria
        ];
    }
}
