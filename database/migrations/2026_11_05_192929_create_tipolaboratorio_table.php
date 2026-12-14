<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipolaboratorio', function (Blueprint $table) {
            $table->increments('tLab_cod');
            $table->string('tLab_nom', 100);
            $table->string('tLab_cap', 50)->nullable();
            $table->string('tLab_ubic', 100)->nullable();
            $table->boolean('tLab_est')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipolaboratorio');
    }
};