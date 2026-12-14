<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ContadorVisitas
{
    public function handle(Request $request, Closure $next): Response
    {
        // Solo contamos las peticiones GET (visitas a páginas), ignorando las de sistema
        if ($request->isMethod('get') && !$request->wantsJson()) {
            $ruta = $request->path(); // Obtiene la URL actual (ej: "usuarios" o "dashboard")

            // Evitamos contar rutas internas de desarrollo de Laravel/Vite
            // Reemplaza 'tu_columna_ruta' y 'tu_columna_contador' por los tuyos
            if (!str_starts_with($ruta, 'build') && !str_starts_with($ruta, '_')) {
                
                $visita = DB::table('visita_pagina')->where('vis_pagina', $ruta)->first();

                if ($visita) {
                    DB::table('visita_pagina')->where('vis_pagina', $ruta)->increment('vis_contador');
                } else {
                    DB::table('visita_pagina')->insert([
                        'vis_pagina' => $ruta,
                        'vis_contador' => 1
                    ]);
                }
            }
        }

        return $next($request);
    }
}