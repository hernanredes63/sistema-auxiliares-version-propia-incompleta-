<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsuarioAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Insertar la Persona (Hernán)
        DB::table('persona')->insert([
            'per_ci'    => 1234567,
            'per_nom'   => 'Hernán',
            'per_apell' => 'Administrador',
            'per_email' => 'admin@ficct.uagrm.bo',
            'per_est'   => true,
        ]);

        // 2. Insertar el Usuario vinculado a la persona
        DB::table('usuario')->insert([
            'per_ci'    => 1234567,
            'user_nom'  => 'admin',
            'user_pass' => Hash::make('12345678'),
            'user_rol'  => 'Vicedecanato', // Rol con mayores privilegios en tu dominio
            'user_est'  => true,
        ]);
    }
}