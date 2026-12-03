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
        Schema::create('cirugia_medicamentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_cirugia');
            $table->unsignedBigInteger('id_medicamento');
            $table->unsignedInteger('id_paciente')->nullable();
            $table->unsignedInteger('cantidad');
            $table->timestamps();

            $table->unique(['id_cirugia', 'id_medicamento']);
            $table->foreign('id_cirugia')->references('id')->on('cirugias')->onDelete('cascade');
            $table->foreign('id_medicamento')->references('id')->on('medicamentos')->onDelete('restrict');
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
        Schema::dropIfExists('cirugia_medicamentos');
    }
};
