<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Crear tabla persona (Tabla padre)
        Schema::create('persona', function (Blueprint $table) {
            $table->integer('per_ci')->primary();
            $table->string('per_nom', 100);
            $table->string('per_apell', 100);
            $table->string('per_email', 150)->unique()->nullable();
            $table->string('per_dir', 255)->nullable();
            $table->date('per_fNac')->nullable();
            $table->string('per_lNac', 100)->nullable();
            $table->string('per_prof', 100)->nullable();
            $table->string('per_tel', 20)->nullable();
            $table->boolean('per_est')->default(true);
            $table->timestamp('per_create')->nullable();
            $table->timestamp('per_update')->nullable();
        });

        // 2. Crear tabla usuario (Reemplaza a 'users')
        Schema::create('usuario', function (Blueprint $table) {
            $table->increments('user_cod');
            $table->integer('per_ci')->unique();
            $table->string('user_nom', 50)->unique();
            $table->string('user_pass', 255);
            $table->string('user_rol', 30);
            $table->boolean('user_est')->default(true)->nullable();
            $table->date('user_ult_aces')->nullable();

            $table->foreign('per_ci')->references('per_ci')->on('persona')->onDelete('cascade');
        });

        // 3. Tablas técnicas nativas de Laravel (Se mantienen para que Breeze funcione)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->integer('user_id')->nullable()->index(); 
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('usuario');
        Schema::dropIfExists('persona');
    }
};