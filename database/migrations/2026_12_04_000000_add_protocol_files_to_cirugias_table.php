<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('cirugias', function (Blueprint $table) {
            $table->string('protocolo_quirurgico_path')->nullable();
            $table->string('protocolo_quirurgico_nombre')->nullable();
            $table->string('protocolo_anestesico_path')->nullable();
            $table->string('protocolo_anestesico_nombre')->nullable();
        });
    }

    public function down()
    {
        Schema::table('cirugias', function (Blueprint $table) {
            $table->dropColumn([
                'protocolo_quirurgico_path',
                'protocolo_quirurgico_nombre',
                'protocolo_anestesico_path',
                'protocolo_anestesico_nombre',
            ]);
        });
    }
};
