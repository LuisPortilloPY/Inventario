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
        Schema::create('detalle_compras', function (Blueprint $table) {
            $table->foreignId('compra_id')->constrained('compras')->required();
            $table->foreignId('producto_id')->constrained('productos')->required();
            $table->float('cantidad', 8, 2)->required();
            $table->float('precio_compra', 8, 2)->required();
            $table->float('precio_venta', 8, 2)->required();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('detalle_compras');
    }
};