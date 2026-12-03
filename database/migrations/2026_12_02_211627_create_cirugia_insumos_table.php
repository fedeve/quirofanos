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
        Schema::create('cirugia_insumos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_cirugia');
            $table->unsignedBigInteger('id_insumo');
            $table->unsignedInteger('id_paciente')->nullable();
            $table->unsignedInteger('cantidad');
            $table->timestamps();

            $table->unique(['id_cirugia', 'id_insumo']);
            $table->foreign('id_cirugia')->references('id')->on('cirugias')->onDelete('cascade');
            $table->foreign('id_insumo')->references('id')->on('insumos')->onDelete('restrict');
            $table->foreign('id_paciente')->references('id')->on('pacientes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cirugia_insumos');
    }
};
