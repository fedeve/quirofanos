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
        Schema::table('cirugias', function (Blueprint $table) {
            $table->dropForeign('cirugias_id_obra_social_foreign');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->dropForeign('evaluaciones_anestesicas_id_obra_social_foreign');
        });

        Schema::table('valores', function (Blueprint $table) {
            $table->dropForeign('valores_id_obra_social_foreign');
        });

        Schema::rename('obras_sociales', 'convenios');

        Schema::table('pacientes', function (Blueprint $table) {
            $table->renameColumn('id_obra_social', 'id_convenio');
        });

        Schema::table('cirugias', function (Blueprint $table) {
            $table->renameColumn('id_obra_social', 'id_convenio');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->renameColumn('id_obra_social', 'id_convenio');
        });

        Schema::table('valores', function (Blueprint $table) {
            $table->renameColumn('id_obra_social', 'id_convenio');
        });

        Schema::table('cirugias', function (Blueprint $table) {
            $table->foreign('id_convenio')->references('id')->on('convenios')->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->foreign('id_convenio')->references('id')->on('convenios')->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('valores', function (Blueprint $table) {
            $table->foreign('id_convenio')->references('id')->on('convenios')->onDelete('restrict')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cirugias', function (Blueprint $table) {
            $table->dropForeign('cirugias_id_convenio_foreign');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->dropForeign('evaluaciones_anestesicas_id_convenio_foreign');
        });

        Schema::table('valores', function (Blueprint $table) {
            $table->dropForeign('valores_id_convenio_foreign');
        });

        Schema::table('pacientes', function (Blueprint $table) {
            $table->renameColumn('id_convenio', 'id_obra_social');
        });

        Schema::table('cirugias', function (Blueprint $table) {
            $table->renameColumn('id_convenio', 'id_obra_social');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->renameColumn('id_convenio', 'id_obra_social');
        });

        Schema::table('valores', function (Blueprint $table) {
            $table->renameColumn('id_convenio', 'id_obra_social');
        });

        Schema::rename('convenios', 'obras_sociales');

        Schema::table('cirugias', function (Blueprint $table) {
            $table->foreign('id_obra_social')->references('id')->on('obras_sociales')->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->foreign('id_obra_social')->references('id')->on('obras_sociales')->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('valores', function (Blueprint $table) {
            $table->foreign('id_obra_social')->references('id')->on('obras_sociales')->onDelete('restrict')->onUpdate('cascade');
        });
    }
};
