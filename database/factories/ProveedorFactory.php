<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Proveedor>
 */
class ProveedorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        $tipos = ['Fisico', 'Juridico'];
        return [
            'razon_social' => fake()->company(),
            'cedula' => rand(1000000, 5000000),
            'ruc' => rand(1000000, 5000000),
            'direccion' => fake()->address(),
            'telefono' => fake()->e164PhoneNumber(),
            'correo'   => fake()->email(),
            'tipo' => $tipos[rand(0,1)],
        ];
    }
}
