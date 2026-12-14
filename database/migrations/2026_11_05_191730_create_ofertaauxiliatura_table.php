<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ofertaauxiliatura', function (Blueprint $table) {
            $table->increments('ofeAux_cod');
            $table->integer('conv_cod');
            $table->string('ofeAux_nom', 255);

            $table->foreign('conv_cod')->references('conv_cod')->on('convocatoria')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ofertaauxiliatura');
    }
};