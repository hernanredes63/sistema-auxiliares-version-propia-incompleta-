<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Convocatoria extends Model
{
    // 1. Apuntar a la tabla exacta de tu script SQL
    protected $table = 'convocatoria';

    // 2. Definir tu llave primaria
    protected $primaryKey = 'conv_cod';

    // 3. Desactivar los timestamps automáticos (created_at / updated_at)
    public $timestamps = false;

    // 4. Campos que permitiremos guardar masivamente
    protected $fillable = [
        'conv_nom',
        'conv_gestion',
        'conv_fechaPublicacion',
        'conv_fechaIniRecepcion',
        'conv_fechaFinRecepcion',
        'conv_estado'
    ];
}