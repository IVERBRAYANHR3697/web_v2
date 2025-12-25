<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EstadoResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'departamento_id' => $this->departamento_id,   
            'nombre'         => $this->nombre,
            'grupo_tabla'    => $this->grupo_tabla,
        ];
    }
}
