<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arma extends Model
{
    protected $table = 'armas'; 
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
