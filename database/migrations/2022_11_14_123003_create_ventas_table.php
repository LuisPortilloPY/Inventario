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
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->enum('condicion', ['contado', 'credito']);
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->float('monto');
            $table->foreignId('moneda_id')->constrained('monedas');
            $table->enum('estado', ["activo", "anulado"])->default("activo");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ventas');
    }
};
