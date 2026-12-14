<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['men_titulo' => 'Dashboard', 'men_ruta' => 'dashboard', 'men_icono' => 'home'],
            ['men_titulo' => 'Convocatorias', 'men_ruta' => 'convocatorias.index', 'men_icono' => 'document'],
            ['men_titulo' => 'Postulaciones', 'men_ruta' => 'postulaciones.index', 'men_icono' => 'users'],
            ['men_titulo' => 'Evaluaciones', 'men_ruta' => 'evaluaciones.index', 'men_icono' => 'check-circle'],
        ];

        foreach ($menus as $menu) {
            // Inserta el menú y recupera el ID generado (men_cod)
            $men_cod = DB::table('menu')->insertGetId([
                'men_titulo' => $menu['men_titulo'],
                'men_ruta'   => $menu['men_ruta'],
                'men_icono'  => $menu['men_icono'],
                'men_est'    => true,
            ], 'men_cod'); // Se especifica 'men_cod' para que PostgreSQL retorne el ID correcto
            
            // Asigna el menú al rol Vicedecanato
            DB::table('rol_menu')->insert([
                'men_cod'    => $men_cod,
                'rol_nombre' => 'Vicedecanato'
            ]);
        }
    }
}