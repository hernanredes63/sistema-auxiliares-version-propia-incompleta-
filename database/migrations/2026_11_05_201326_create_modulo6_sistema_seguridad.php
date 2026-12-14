<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu', function (Blueprint $table) {
            $table->increments('men_cod');
            $table->string('men_titulo', 100);
            $table->string('men_ruta', 150);
            $table->string('men_icono', 50)->nullable();
            $table->boolean('men_est')->default(true);
        });

        Schema::create('rol_menu', function (Blueprint $table) {
            $table->increments('rol_men_cod');
            $table->integer('men_cod');
            $table->string('rol_nombre', 30);

            $table->foreign('men_cod')->references('men_cod')->on('menu')->onDelete('cascade');
        });

        Schema::create('bitacora', function (Blueprint $table) {
            $table->increments('bit_cod');
            $table->integer('user_cod')->nullable();
            $table->string('bit_accion', 100);
            $table->string('bit_recurso', 255);
            $table->string('bit_ip', 45);
            $table->timestamp('bit_fecha')->useCurrent();

            $table->foreign('user_cod')->references('user_cod')->on('usuario')->onDelete('set null');
        });

        Schema::create('visita_pagina', function (Blueprint $table) {
            $table->increments('vis_cod');
            $table->string('vis_pagina', 150)->unique();
            $table->integer('vis_contador')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visita_pagina');
        Schema::dropIfExists('bitacora');
        Schema::dropIfExists('rol_menu');
        Schema::dropIfExists('menu');
    }
};