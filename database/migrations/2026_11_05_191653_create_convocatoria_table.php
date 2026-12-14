<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('convocatoria', function (Blueprint $table) {
            $table->increments('conv_cod');
            $table->string('conv_nom', 255);
            $table->string('conv_gestion', 20);
            $table->string('conv_fechaPublicacion', 50)->nullable();
            $table->date('conv_fechaIniRecepcion');
            $table->date('conv_fechaFinRecepcion');
            $table->string('conv_estado', 30)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('convocatoria');
    }
};