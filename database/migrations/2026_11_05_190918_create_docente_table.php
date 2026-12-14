<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('docente', function (Blueprint $table) {
            $table->string('doc_cod', 50)->primary();
            $table->integer('per_ci')->unique();
            $table->string('doc_reg', 20)->unique();
            $table->string('doc_condLab', 50)->nullable();
            $table->string('doc_grado', 50)->nullable();

            $table->foreign('per_ci')->references('per_ci')->on('persona')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('docente');
    }
};