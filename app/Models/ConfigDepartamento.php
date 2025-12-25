<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConfigDepartamento extends Model
{
    use HasFactory;

    protected $table = 'config_departamentos';

    protected $fillable = [
        'departamento_id',
        'titulo_general',
        'titulo_tabla_1',
        'titulo_tabla_2',
        'titulo_tabla_3',
        'staff_general',
        'codigo',
    ];

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }


    public function setTituloGeneralAttribute($value)
    {
        $this->attributes['titulo_general'] = strtoupper($value);
    }

    public function setTituloTabla1Attribute($value)
    {
        $this->attributes['titulo_tabla_1'] = strtoupper($value);
    }

    public function setTituloTabla2Attribute($value)
    {
        $this->attributes['titulo_tabla_2'] = strtoupper($value);
    }

    public function setTituloTabla3Attribute($value)
    {
        $this->attributes['titulo_tabla_3'] = strtoupper($value);
    }

    public function setStaffGeneralAttribute($value)
    {
        $this->attributes['staff_general'] = strtoupper($value);
    }
}
