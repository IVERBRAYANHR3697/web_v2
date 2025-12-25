<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parte extends Model
{
    protected $fillable = [
        'departamento_id',
        'date',
        'staff_id',
        'image',
        'verify',
        'approved',
        'p_real',
        'p_forge',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function detalles()
    {
        return $this->hasMany(ParteDetalle::class);
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function configDepartamento()
    {
        return $this->hasOne(ConfigDepartamento::class, 'departamento_id', 'departamento_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    public function bitacoras()
    {
        return $this->hasMany(Bitacora::class);
    }

}
