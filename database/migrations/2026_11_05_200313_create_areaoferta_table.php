<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areaoferta', function (Blueprint $table) {
            $table->increments('areaOfer_cod');
            $table->integer('ofeAux_cod');
            $table->integer('areaCon_cod');
            $table->string('areaOfer_temaEspec', 255)->nullable();
            $table->string('areaOfer_mod', 50)->nullable();
            $table->integer('areaOfer_puntMax');

            $table->foreign('ofeAux_cod')->references('ofeAux_cod')->on('ofertaauxiliatura')->onDelete('cascade');
            $table->foreign('areaCon_cod')->references('areaCon_cod')->on('areaconocimiento')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('areaoferta');
    }
};