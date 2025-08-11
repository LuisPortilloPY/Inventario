<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Detalleventa;
use App\Models\Venta;
use App\Models\Producto;

class DetalleventaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $detalles = Detalleventa::factory()->count(3)->make();
        $venta = new Venta();
        $producto = new Producto();
        foreach ($detalles as $detalle) {    
            $datosVenta = $venta->all()->random(1)->first()->toArray();
            $datosProducto = $producto->all()->random(1)->first()->toArray();
            $datosDetalle = $detalle->toArray();
            $datosDetalle['venta_id'] = $datosVenta['id'];
            $datosDetalle['producto_id'] = $datosProducto['id'];
            Detalleventa::create($datosDetalle);
        }
    }
}
