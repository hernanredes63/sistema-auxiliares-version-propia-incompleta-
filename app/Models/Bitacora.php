<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    protected $table = 'bitacora';
    protected $primaryKey = 'bit_cod';
    public $timestamps = false; // Usamos tu propio campo bit_fecha

    protected $fillable = [
        'user_cod',
        'bit_accion',
        'bit_recurso',
        'bit_ip',
        'bit_fecha'
    ];
}