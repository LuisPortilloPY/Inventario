<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\Impuesto;
use App\Models\SubCategoria;
use App\Models\Marca;
use App\Models\Medida;
class ProductoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $productos = Producto::factory()->count(30)->make();
        $impuesto = new Impuesto();
        $subCategoria = new SubCategoria();
        $marca = new Marca();
        $medida = new Medida();

        foreach ($productos as $producto) {
            $datosImpuesto = $impuesto->all()->random(1)->first()->toArray();
            $datosSubCategoria = $subCategoria->all()->random(1)->first()->toArray();
            $datosMarca = $marca->all()->random(1)->first()->toArray();
            $datosMedida = $medida->all()->random(1)->first()->toArray();

            $datosProducto = $producto->toArray();

            $datosProducto['impuesto_id'] = $datosImpuesto['id'];
            $datosProducto['marca_id'] = $datosSubCategoria['id'];
            $datosProducto['subcategoria_id'] = $datosMarca['id'];
            $datosProducto['medida_id'] = $datosMedida['id'];

            Producto::create($datosProducto);
        }
    }
}
