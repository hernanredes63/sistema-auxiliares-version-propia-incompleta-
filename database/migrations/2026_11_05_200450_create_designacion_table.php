<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('designacion', function (Blueprint $table) {
            $table->increments('des_cod');
            $table->integer('post_cod');
            $table->integer('tur_cod')->unique();
            $table->time('des_fechaIni');
            $table->time('des_fechaFin');
            $table->string('des_estado', 50)->nullable();

            $table->foreign('post_cod')->references('post_cod')->on('postulacion')->onDelete('cascade');
            $table->foreign('tur_cod')->references('tur_cod')->on('turno')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('designacion');
    }
};