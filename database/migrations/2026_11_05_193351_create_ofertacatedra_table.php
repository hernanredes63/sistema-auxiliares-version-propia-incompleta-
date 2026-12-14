<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ofertacatedra', function (Blueprint $table) {
            // La llave primaria es también la foránea de la tabla padre
            $table->integer('ofeAux_cod')->primary();
            $table->integer('mat_cod');
            $table->integer('ofeCat_horas')->nullable();
            $table->integer('ofeCat_plazas')->default(1);

            $table->foreign('ofeAux_cod')->references('ofeAux_cod')->on('ofertaauxiliatura')->onDelete('cascade');
            $table->foreign('mat_cod')->references('mat_cod')->on('materia')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ofertacatedra');
    }
};