<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Venta;
use App\Models\Cliente;
use App\Models\Moneda;

class VentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ventas = Venta::factory()->count(3)->make();
        $cliente = new Cliente();
        $moneda = new Moneda();

        foreach ($ventas as $venta) {    
            $datosCliente = $cliente->all()->random(1)->first()->toArray();
            $datosMoneda = $moneda->all()->random(1)->first()->toArray();
            $datosVenta = $venta->toArray();
            $datosVenta['cliente_id'] = $datosCliente['id'];
            $datosVenta['moneda_id'] = $datosMoneda['id'];
            Venta::create($datosVenta);
        }
    }
}
