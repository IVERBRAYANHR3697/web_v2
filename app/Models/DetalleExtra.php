<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleExtra extends Model
{
    protected $fillable = [
        'parte_detalle_id', 'clave', 'valor'
    ];

    public function parteDetalle()
    {
        return $this->belongsTo(ParteDetalle::class);
    }
}
