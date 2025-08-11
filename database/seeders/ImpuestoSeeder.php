<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Impuesto;

class ImpuestoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Impuesto::insert([
            [
                'descripcion' => 'IVA-5',
                'porcentaje' => 5
            ],
            [
                'descripcion' => 'IVA-10',
                'porcentaje' => 10
            ]
        ]);

    }
}
