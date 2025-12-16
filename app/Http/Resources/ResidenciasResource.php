<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ResidenciasResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'asesor_externo' => $this->asesor_externo,
            'puesto_asesor_externo' => $this->puesto_asesor_externo,
            'asesor_interno' => $this->asesor_interno,
            'puesto_asesor_interno' => $this->puesto_asesor_interno,
            'correo' => $this->correo,
            'seguro' => $this->seguro,
            'no_seguro' => $this->no_seguro,
            'coordinador' => $this->coordinador,
            'aceptado' => $this->aceptado,
            'impreso' => $this->impreso,
            'revisor_1' => $this->revisor_1,
            'revisor_2' => $this->revisor_2,
            'acreditado' => $this->acreditado,
            'autoriza_asesor' => $this->autoriza_asesor,
            'intermediario' => $this->intermediario,
            'puesto_intermediario' => $this->puesto_intermediario,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}