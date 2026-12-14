<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluacion', function (Blueprint $table) {
            $table->increments('eval_cod');
            $table->integer('post_cod');
            $table->integer('asigEva_cod');
            $table->integer('eval_calif');
            $table->date('eval_fecha');
            $table->string('eval_observaciones', 255)->nullable();
            $table->string('eval_estado', 50)->nullable();

            $table->foreign('post_cod')->references('post_cod')->on('postulacion')->onDelete('cascade');
            $table->foreign('asigEva_cod')->references('asigEva_cod')->on('asignacionevaluacion')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluacion');
    }
};