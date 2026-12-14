<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areaconocimiento', function (Blueprint $table) {
            $table->increments('areaCon_cod');
            $table->string('areaCon_nom', 100);
            $table->string('areaCon_desc', 255)->nullable();
            $table->boolean('areaCon_est')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('areaconocimiento');
    }
};