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
        Schema::create('apertura_cierre_cajas', function (Blueprint $table) {
            $table->id();
            $table->float('monto_incial');
            $table->float('monto_final')->nullable();
            $table->date('fecha_apertura');
            $table->date('fecha_cierre')->nullable();
            $table->enum('estado', ["activo", "anulado"])->default("activo");
            
            $table->foreignId('caja_id')->constrained('cajas');
            $table->foreignId('user_id')->constrained('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('apertura_cierre_cajas');
    }
};
