<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Especialidad extends Model
{
    protected $table = 'especialidades'; 
    protected $fillable = ['nombre'];

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }
    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = $value === null
            ? null
            : mb_strtoupper(trim($value));
    }
}

