<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;


/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Producto>
 */
class ProductoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'descripcion'  => fake()->words(1, true),
            'codigo_barra' => fake()->ean8(),
            'stock' => fake()->numberBetween(0, 1000),
            'stock_minimo' => fake()->numberBetween(0, 10),
            'fecha_vencimiento' => fake()->date(),
            'precio_compra' => fake()->randomFloat(NULL, 0, 1000000),
            'precio_venta' => fake()->randomFloat(NULL, 0, 1000000),
            'estado' => fake()->randomElement(['activo', 'eliminado']),
        ];
    }
}
