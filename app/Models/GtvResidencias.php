<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GtvResidencias extends Model
{
    protected $table = 'gtv_residencias';

    // Campos que se pueden llenar masivamente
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
        'acreditado',
        'autoriza_asesor',
        'revisor_1',
        'revisor_2',
        'intermediario',
        'puesto_intermediario',
    ];

    // Casts: convertir automáticamente a los tipos correctos
    protected $casts = [
        'seguro' => 'boolean',
        'aceptado' => 'boolean',
        'impreso' => 'boolean',
        'acreditado' => 'boolean',
        'autoriza_asesor' => 'boolean',
    ];
}