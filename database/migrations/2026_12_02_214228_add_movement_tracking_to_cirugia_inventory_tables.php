<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        Schema::table('cirugia_medicamentos', function (Blueprint $table) {
            $table->dropForeign('cirugia_medicamentos_id_cirugia_foreign');
            $table->string('tipo_movimiento')->nullable()->after('id_cirugia');
            $table->text('notas')->nullable()->after('cantidad');
        });
        DB::statement('ALTER TABLE `cirugia_medicamentos` MODIFY `id_cirugia` INT UNSIGNED NULL');
        Schema::table('cirugia_medicamentos', function (Blueprint $table) {
            $table->foreign('id_cirugia')->references('id')->on('cirugias')->onDelete('cascade');
        });

        Schema::table('cirugia_insumos', function (Blueprint $table) {
            $table->dropForeign('cirugia_insumos_id_cirugia_foreign');
            $table->string('tipo_movimiento')->nullable()->after('id_cirugia');
            $table->text('notas')->nullable()->after('cantidad');
        });
        DB::statement('ALTER TABLE `cirugia_insumos` MODIFY `id_cirugia` INT UNSIGNED NULL');
        Schema::table('cirugia_insumos', function (Blueprint $table) {
            $table->foreign('id_cirugia')->references('id')->on('cirugias')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        foreach (['cirugia_medicamentos', 'cirugia_insumos'] as $tableName) {
            if (DB::table($tableName)->whereNull('id_cirugia')->exists()) {
                throw new RuntimeException(
                    "No se puede revertir el seguimiento de movimientos mientras existan movimientos en {$tableName}."
                );
            }
        }

        Schema::table('cirugia_medicamentos', function (Blueprint $table) {
            $table->dropForeign('cirugia_medicamentos_id_cirugia_foreign');
            $table->dropColumn(['tipo_movimiento', 'notas']);
        });
        DB::statement('ALTER TABLE `cirugia_medicamentos` MODIFY `id_cirugia` INT UNSIGNED NOT NULL');
        Schema::table('cirugia_medicamentos', function (Blueprint $table) {
            $table->foreign('id_cirugia')->references('id')->on('cirugias')->onDelete('cascade');
        });

        Schema::table('cirugia_insumos', function (Blueprint $table) {
            $table->dropForeign('cirugia_insumos_id_cirugia_foreign');
            $table->dropColumn(['tipo_movimiento', 'notas']);
        });
        DB::statement('ALTER TABLE `cirugia_insumos` MODIFY `id_cirugia` INT UNSIGNED NOT NULL');
        Schema::table('cirugia_insumos', function (Blueprint $table) {
            $table->foreign('id_cirugia')->references('id')->on('cirugias')->onDelete('cascade');
        });
    }
};
