<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materia', function (Blueprint $table) {
            $table->increments('mat_cod');
            $table->string('mat_sigla', 10)->unique();
            $table->string('mat_nom', 150);
            $table->boolean('mat_estado')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materia');
    }
};