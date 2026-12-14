<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    // 1. Apuntar a tu tabla exacta
    protected $table = 'usuario';

    // 2. Definir tu llave primaria personalizada
    protected $primaryKey = 'user_cod';

    // 3. Desactivar timestamps automáticos (created_at / updated_at)
    public $timestamps = false;

    // 4. Campos permitidos para inserción masiva
    protected $fillable = [
        'per_ci', 
        'user_nom', 
        'user_pass', 
        'user_rol', 
        'user_est', 
        'user_ult_aces'
    ];

    // 5. Ocultar la contraseña de los retornos JSON/Arrays
    protected $hidden = [
        'user_pass',
    ];

    // 6. Indicarle al sistema de Auth cuál es la columna de la contraseña
    public function getAuthPasswordName()
    {
        return 'user_pass';
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'per_ci', 'per_ci');
    }
}