<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrera', function (Blueprint $table) {
            $table->increments('carr_cod');
            $table->string('carr_nom', 150);
            $table->string('carr_estado', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrera');
    }
};