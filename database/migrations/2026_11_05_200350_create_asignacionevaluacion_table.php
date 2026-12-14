<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asignacionevaluacion', function (Blueprint $table) {
            $table->increments('asigEva_cod');
            $table->integer('areaOfer_cod');
            $table->string('doc_cod', 50);
            $table->string('asigEva_rolTribunal', 50);
            $table->date('asigEva_fecha')->nullable();
            $table->boolean('asigEva_est')->default(true);

            $table->foreign('areaOfer_cod')->references('areaOfer_cod')->on('areaoferta')->onDelete('cascade');
            $table->foreign('doc_cod')->references('doc_cod')->on('docente')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asignacionevaluacion');
    }
};