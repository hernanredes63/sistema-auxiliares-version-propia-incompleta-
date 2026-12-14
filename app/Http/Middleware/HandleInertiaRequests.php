<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            // Tu menú dinámico anterior...
            'menuDinamico' => function () use ($request) {
                if (! $request->user()) return [];
                return \Illuminate\Support\Facades\DB::table('menu')
                    ->join('rol_menu', 'menu.men_cod', '=', 'rol_menu.men_cod')
                    ->where('rol_menu.rol_nombre', $request->user()->user_rol)
                    ->where('menu.men_est', true)
                    ->select('menu.men_titulo', 'menu.men_ruta', 'menu.men_icono')
                    ->get();
            },
            // NUEVO: Enviamos el total de visitas de la ruta actual
           'visitasActuales' => function () use ($request) {
                $ruta = $request->path();
                $visita = \Illuminate\Support\Facades\DB::table('visita_pagina')->where('vis_pagina', $ruta)->first();
                return $visita ? $visita->vis_contador : 1;
            }
        ];
    }
}
