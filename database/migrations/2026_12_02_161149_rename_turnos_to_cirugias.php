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
        Schema::table('turnos', function (Blueprint $table) {
            $table->dropForeign('turnos_id_paciente_foreign');
            $table->dropForeign('turnos_id_profesional_foreign');
            $table->dropForeign('turnos_id_institucion_foreign');
            $table->dropForeign('turnos_id_estado_turnos_foreign');
            $table->dropForeign('turnos_id_tipos_turno_foreign');
            $table->dropForeign('turnos_id_profesional_afin_foreign');
            $table->dropForeign('turnos_id_obra_social_foreign');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->dropForeign('evaluaciones_anestesicas_id_turno_foreign');
        });

        Schema::rename('turnos', 'cirugias');
        Schema::rename('estados_turnos', 'estados_cirugias');
        Schema::rename('tipos_turno', 'tipos_cirugia');

        Schema::table('cirugias', function (Blueprint $table) {
            $table->renameColumn('id_estado_turnos', 'id_estado_cirugias');
            $table->renameColumn('id_tipos_turno', 'id_tipos_cirugia');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->renameColumn('id_turno', 'id_cirugia');
        });

        Schema::table('cirugias', function (Blueprint $table) {
            $table->foreign('id_paciente')->references('id')->on('pacientes')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_profesional')->references('id')->on('profesionales')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_institucion')->references('id')->on('instituciones')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_estado_cirugias')->references('id')->on('estados_cirugias')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_tipos_cirugia')->references('id')->on('tipos_cirugia')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_profesional_afin')->references('id')->on('profesionales_afines')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_obra_social')->references('id')->on('obras_sociales')->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->foreign('id_cirugia')->references('id')->on('cirugias')->onDelete('restrict')->onUpdate('cascade');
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
            $table->dropForeign('cirugias_id_paciente_foreign');
            $table->dropForeign('cirugias_id_profesional_foreign');
            $table->dropForeign('cirugias_id_institucion_foreign');
            $table->dropForeign('cirugias_id_estado_cirugias_foreign');
            $table->dropForeign('cirugias_id_tipos_cirugia_foreign');
            $table->dropForeign('cirugias_id_profesional_afin_foreign');
            $table->dropForeign('cirugias_id_obra_social_foreign');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->dropForeign('evaluaciones_anestesicas_id_cirugia_foreign');
        });

        Schema::table('cirugias', function (Blueprint $table) {
            $table->renameColumn('id_estado_cirugias', 'id_estado_turnos');
            $table->renameColumn('id_tipos_cirugia', 'id_tipos_turno');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->renameColumn('id_cirugia', 'id_turno');
        });

        Schema::rename('cirugias', 'turnos');
        Schema::rename('estados_cirugias', 'estados_turnos');
        Schema::rename('tipos_cirugia', 'tipos_turno');

        Schema::table('turnos', function (Blueprint $table) {
            $table->foreign('id_paciente')->references('id')->on('pacientes')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_profesional')->references('id')->on('profesionales')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_institucion')->references('id')->on('instituciones')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_estado_turnos')->references('id')->on('estados_turnos')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_tipos_turno')->references('id')->on('tipos_turno')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_profesional_afin')->references('id')->on('profesionales_afines')->onDelete('restrict')->onUpdate('cascade');
            $table->foreign('id_obra_social')->references('id')->on('obras_sociales')->onDelete('restrict')->onUpdate('cascade');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->foreign('id_turno')->references('id')->on('turnos')->onDelete('restrict')->onUpdate('cascade');
        });
    }
};
