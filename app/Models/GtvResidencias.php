<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GtvResidencias extends Model
{
    protected $table = 'gtv_residencias';

    protected $fillable = [
        'asesor_externo',
        'puesto_asesor_externo',
        'asesor_interno',
        'puesto_asesor_interno',
        'correo',
        'seguro',
        'no_seguro',
        'coordinador',
        'aceptado',
        'impreso',
        'revisor_1',
        'revisor_2',
        'acreditado',
        'autoriza_asesor',
        'intermediario',
        'puesto_intermediario'
    ];
}
