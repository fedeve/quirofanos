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
        if (!Schema::hasTable('tipos_convenio')) {
            Schema::create('tipos_convenio', function (Blueprint $table) {
                $table->increments('id');
                $table->string('denominacion')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasColumn('convenios', 'id_tipo_convenio')) {
            Schema::table('convenios', function (Blueprint $table) {
                $table->integer('id_tipo_convenio')->unsigned()->nullable()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('convenios', 'id_tipo_convenio')) {
            Schema::table('convenios', function (Blueprint $table) {
                $table->dropColumn('id_tipo_convenio');
            });
        }

        Schema::dropIfExists('tipos_convenio');
    }
};
