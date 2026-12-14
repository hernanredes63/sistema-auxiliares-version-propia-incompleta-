<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiacarrera', function (Blueprint $table) {
            $table->integer('mat_cod');
            $table->integer('carr_cod');
            $table->string('nivelSemestr', 20);
            $table->boolean('estado')->default(true);

            $table->primary(['mat_cod', 'carr_cod']);
            $table->foreign('mat_cod')->references('mat_cod')->on('materia')->onDelete('cascade');
            $table->foreign('carr_cod')->references('carr_cod')->on('carrera')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiacarrera');
    }
};