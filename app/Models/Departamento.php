<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    protected $fillable = [
        'name',
        'status'
    ];

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    public function partes()
    {
        return $this->hasMany(Parte::class);
    }

    public function config()
    {
        return $this->hasOne(ConfigDepartamento::class);
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = strtoupper($value);
    }

    public function secciones()
    {
        return $this->hasMany(Seccion::class);
    }
}
