<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requisito', function (Blueprint $table) {
            $table->increments('req_cod');
            $table->integer('conv_cod');
            $table->string('req_descripcion', 255);
            $table->boolean('req_estado')->default(true);

            $table->foreign('conv_cod')->references('conv_cod')->on('convocatoria')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requisito');
    }
};