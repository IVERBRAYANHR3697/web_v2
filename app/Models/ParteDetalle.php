<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParteDetalle extends Model
{
    protected $fillable = [
        'parte_id', 'staff_id', 'estado_id', 'fecha_inicio', 'fecha_fin'
    ];

    public function parte()
    {
        return $this->belongsTo(Parte::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function extras()
    {
        return $this->hasMany(DetalleExtra::class);
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }
}
