<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Database\Seeders\UserSeeder;
use Database\Seeders\ClienteSeeder;
use Database\Seeders\MedidaSeeder;
use Database\Seeders\ImpuestoSeeder;
use Database\Seeders\ProveedorSeeder;
use Database\Seeders\SubcategoriaSeeder;
use Database\Seeders\CajaSeeder;
use Database\Seeders\MarcaSeeder;
use Database\Seeders\CategoriaSeeder;
use Database\Seeders\MonedaSeeder;
use Database\Seeders\ProductoSeeder;
use Database\Seeders\VentaSeeder;
use Database\Seeders\AdminUserSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            UserSeeder::class,
            ImpuestoSeeder::class,
            AdminUserSeeder::class,
            ClienteSeeder::class,
            MedidaSeeder::class,
            ProveedorSeeder::class,
            MarcaSeeder::class,
            CategoriaSeeder::class,
            MonedaSeeder::class,
            ProductoSeeder::class,
            VentaSeeder::class,
            DetalleventaSeeder::class,
            CajaSeeder::class
        ]);
    }
}
