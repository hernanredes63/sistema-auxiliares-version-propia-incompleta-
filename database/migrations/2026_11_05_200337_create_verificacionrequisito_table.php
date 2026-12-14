<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verificacionrequisito', function (Blueprint $table) {
            $table->increments('vReq_cod');
            $table->integer('post_cod');
            $table->integer('req_cod');
            $table->string('vReq_nom', 150)->nullable();
            $table->boolean('vReq_cumple');
            $table->string('vReq_Observacion', 255)->nullable();
            $table->date('vReq_fechaVerif')->nullable();

            $table->foreign('post_cod')->references('post_cod')->on('postulacion')->onDelete('cascade');
            $table->foreign('req_cod')->references('req_cod')->on('requisito')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verificacionrequisito');
    }
};