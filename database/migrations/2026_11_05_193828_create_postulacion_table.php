<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulacion', function (Blueprint $table) {
            $table->increments('post_cod');
            $table->integer('pos_cod');
            $table->integer('ofeAux_cod');
            $table->date('post_fechaPos');
            $table->integer('post_meritos')->nullable();
            $table->integer('post_notaExam')->nullable();
            $table->integer('post_notaFin')->nullable();
            $table->string('post_estado', 50)->nullable();

            $table->foreign('pos_cod')->references('pos_cod')->on('postulante')->onDelete('cascade');
            $table->foreign('ofeAux_cod')->references('ofeAux_cod')->on('ofertaauxiliatura')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulacion');
    }
};