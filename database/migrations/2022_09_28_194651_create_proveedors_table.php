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
        Schema::create('proveedors', function (Blueprint $table) {
            $table->id();
            $table->string('razon_social', 100);
            $table->string('cedula', 20)->nullable();
            $table->string('ruc', 20)->nullable();
            $table->string('direccion', 100)->nullable();
            $table->string('telefono', 15)->nullable();
            $table->string('correo', 50)->nullable();
            $table->enum('tipo',['Fisico','Juridico'])->default('Juridico');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('proveedors');
    }
};
