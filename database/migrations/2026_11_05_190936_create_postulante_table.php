<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulante', function (Blueprint $table) {
            $table->increments('pos_cod');
            $table->integer('per_ci')->unique();
            $table->integer('pos_reg')->unique();
            $table->string('pos_semestAct', 20)->nullable();

            $table->foreign('per_ci')->references('per_ci')->on('persona')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulante');
    }
};