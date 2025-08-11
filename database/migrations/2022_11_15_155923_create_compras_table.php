<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            $table->date('fecha')->required();
            $table->enum('condicion', ['Contado', 'Financiado'])->required();
            $table->foreignId('proveedor_id')->constrained('proveedors')->required();
            $table->foreignId('moneda_id')->constrained('monedas')->required();
            $table->enum('estado', ['Activo', 'Anulado']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('compras');
    }
};