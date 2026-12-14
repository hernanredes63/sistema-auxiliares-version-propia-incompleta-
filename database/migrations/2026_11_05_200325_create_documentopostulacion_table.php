<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentopostulacion', function (Blueprint $table) {
            $table->date('docPost_cod')->primary(); // Clave primaria de tipo DATE según tu script
            $table->integer('pos_cod');
            $table->string('docPost_tipoDoc', 50);
            $table->string('docPost_estadoValidacion', 50)->nullable();
            $table->integer('docPost_fechaSubida')->nullable();

            $table->foreign('pos_cod')->references('pos_cod')->on('postulante')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentopostulacion');
    }
};