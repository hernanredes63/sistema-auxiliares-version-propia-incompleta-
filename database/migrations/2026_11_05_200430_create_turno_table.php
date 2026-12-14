<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('turno', function (Blueprint $table) {
            $table->increments('tur_cod');
            $table->string('tur_descripcion', 50);
            $table->string('tur_diasAsignados', 50);
            $table->time('tur_horaIni');
            $table->time('tur_horaFin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('turno');
    }
};