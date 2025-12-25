<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seccion extends Model
{
    protected $table = 'secciones';
    protected $fillable = ['departamento_id', 'name', 'status'];

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }
}