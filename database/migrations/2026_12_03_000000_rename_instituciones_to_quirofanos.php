<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('cirugias', function (Blueprint $table) {
                $table->dropForeign('cirugias_id_institucion_foreign');
            });

            Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
                $table->dropForeign('evaluaciones_anestesicas_id_institucion_foreign');
            });
        }

        Schema::rename('instituciones', 'quirofanos');

        Schema::table('cirugias', function (Blueprint $table) {
            $table->renameColumn('id_institucion', 'id_quirofano');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->renameColumn('id_institucion', 'id_quirofano');
        });

        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('cirugias', function (Blueprint $table) {
                $table->foreign('id_quirofano')->references('id')->on('quirofanos')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            });

            Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
                $table->foreign('id_quirofano')->references('id')->on('quirofanos')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            });
        }
    }

    public function down()
    {
        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('cirugias', function (Blueprint $table) {
                $table->dropForeign('cirugias_id_quirofano_foreign');
            });

            Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
                $table->dropForeign('evaluaciones_anestesicas_id_quirofano_foreign');
            });
        }

        Schema::table('cirugias', function (Blueprint $table) {
            $table->renameColumn('id_quirofano', 'id_institucion');
        });

        Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
            $table->renameColumn('id_quirofano', 'id_institucion');
        });

        Schema::rename('quirofanos', 'instituciones');

        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('cirugias', function (Blueprint $table) {
                $table->foreign('id_institucion')->references('id')->on('instituciones')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            });

            Schema::table('evaluaciones_anestesicas', function (Blueprint $table) {
                $table->foreign('id_institucion')->references('id')->on('instituciones')
                    ->onDelete('restrict')
                    ->onUpdate('cascade');
            });
        }
    }
};
