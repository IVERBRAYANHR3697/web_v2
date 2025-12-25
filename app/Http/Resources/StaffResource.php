<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StaffResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'grade'        => $this->grade,
            'name'         => $this->name,
            'pat_surname'  => $this->pat_surname,
            'mat_surname'  => $this->mat_surname,
            'arma'         => $this->arma,
            'code'         => $this->code,
            'departamento_id' => $this->departamento_id,
            'estado' => $this->ultimoParteDetalle
                ? new EstadoResource($this->ultimoParteDetalle->estado)
                : [
                    'id' => 1, 
                    'nombre' => 'ASISTEN',
                    'grupo_tabla' => null,
                ],
        ];
    }
}