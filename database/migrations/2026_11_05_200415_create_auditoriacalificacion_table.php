<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auditoriacalificacion', function (Blueprint $table) {
            $table->increments('aud_cod');
            $table->integer('eval_cod');
            $table->integer('aud_califAnterior');
            $table->integer('aud_califNueva');
            $table->string('aud_causaModif', 255);
            $table->date('aud_fechaModif');

            $table->foreign('eval_cod')->references('eval_cod')->on('evaluacion')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoriacalificacion');
    }
};