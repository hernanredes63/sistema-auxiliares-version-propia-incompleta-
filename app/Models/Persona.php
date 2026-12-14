<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'persona';
    protected $primaryKey = 'per_ci';
    public $incrementing = false; 
    public $timestamps = false;

    protected $fillable = [
        'per_ci', 'per_nom', 'per_apell', 'per_email', 'per_dir', 
        'per_fNac', 'per_lNac', 'per_prof', 'per_tel', 'per_est', 
        'per_create', 'per_update'
    ];

    public function usuario()
    {
        return $this->hasOne(Usuario::class, 'per_ci', 'per_ci');
    }
}