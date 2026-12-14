<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ofertasalacomputo', function (Blueprint $table) {
            // La llave primaria es también la foránea de la tabla padre
            $table->integer('ofeAux_cod')->primary();
            $table->integer('tLab_cod');
            $table->integer('areaCon_cod')->nullable();
            $table->integer('ofeSala_horas')->nullable();
            $table->integer('ofeSala_plazas')->default(1);

            $table->foreign('ofeAux_cod')->references('ofeAux_cod')->on('ofertaauxiliatura')->onDelete('cascade');
            $table->foreign('tLab_cod')->references('tLab_cod')->on('tipolaboratorio')->onDelete('cascade');
            $table->foreign('areaCon_cod')->references('areaCon_cod')->on('areaconocimiento')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ofertasalacomputo');
    }
};