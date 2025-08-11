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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 255);
            $table->string('codigo_barra', 50);
            $table->float('stock', 16, 2);
            $table->float('stock_minimo', 16, 2);
            $table->date('fecha_vencimiento')->nullable();
            $table->float('precio_compra', 16, 2);
            $table->float('precio_venta', 16, 2);
            $table->enum('estado', ['activo', 'eliminado']);

            $table->unsignedBigInteger('impuesto_id');
            $table->unsignedBigInteger('marca_id')->nullable();
            $table->unsignedBigInteger('subcategoria_id')->nullable();
            $table->unsignedBigInteger('medida_id')->nullable();

            $table->foreign('impuesto_id')->references('id')->on('impuestos');
            $table->foreign('marca_id')->references('id')->on('marcas');
            $table->foreign('subcategoria_id')->references('id')->on('sub_categorias');
            $table->foreign('medida_id')->references('id')->on('medidas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('productos');
    }
};
