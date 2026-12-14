<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

// Importaciones necesarias para la bitácora
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Failed;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Request;
use App\Models\Bitacora;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        // 1. Registrar Logins Aceptados
        Event::listen(Login::class, function (Login $event) {
            Bitacora::create([
                'user_cod' => $event->user->user_cod,
                'bit_accion' => 'Login Aceptado',
                'bit_recurso' => 'Autenticación del Sistema',
                'bit_ip' => Request::ip(),
                'bit_fecha' => now(),
            ]);
        });

        // 2. Registrar Logins Fallidos
        Event::listen(Failed::class, function (Failed $event) {
            // Si el usuario existe pero puso mal la contraseña, capturamos su ID. 
            // Si intentó con un usuario que no existe, quedará en null.
            $userCod = $event->user ? $event->user->user_cod : null;

            Bitacora::create([
                'user_cod' => $userCod,
                'bit_accion' => 'Login Fallido',
                'bit_recurso' => 'Autenticación del Sistema',
                'bit_ip' => Request::ip(),
                'bit_fecha' => now(),
            ]);
        });
    }
}