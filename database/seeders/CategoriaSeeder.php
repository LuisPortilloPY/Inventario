<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\SubCategoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Se agrega las relaciones de categoria y subcategoria
        // de forma tal que por cada categoria creada se agregue 3 subcategorias

        $categorias = Categoria::factory()->count(10)->create();

        foreach ($categorias as $categoria) {
            SubCategoria::factory()->count(3)->for($categoria)->create();
        }
    }
}
