<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Staff extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'grade',
        'cimilitar',
        'name',
        'pat_surname',
        'mat_surname',
        'arma',
        'rango',
        'code',
        'departamento_id',
        'especialidad_id',
        'arma_id',
        'status',
    ];

    public function user()
    {
        return $this->hasOne(User::class, 'idStaff');
    }

    public function parteDetalles()
    {
        return $this->hasMany(ParteDetalle::class);
    }

    public function ultimoParteDetalle()
    {
        return $this->hasOne(ParteDetalle::class)->latestOfMany();
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function seccion()
    {
        return $this->belongsTo(Seccion::class);
    }

    public function getFullNameAttribute()
    {
        $parts = array_filter([$this->grade, optional($this->arma)->nombre, optional($this->especialidad)->nombre,$this->name, $this->pat_surname, $this->mat_surname]);
        return strtoupper(implode(' ', $parts));

    }

    public function getFullNameGradeAttribute()
    {

        $parts = array_filter([$this->name, $this->pat_surname, $this->mat_surname]);
        $full  = implode(' ', array_map(fn($p) => ucfirst(strtolower($p)), $parts));
        return $this->grade
            ? "{$this->grade} {$full}"
            : $full;
    }


    public function getNickAttribute()
    {
        $parts = array_filter([
            str_replace(' ', '', strtolower($this->name)),
            strtolower($this->pat_surname),
            strtolower($this->mat_surname)
        ]);

        return implode('.', $parts);
    }
    
    public function especialidad() { return $this->belongsTo(Especialidad::class); }
    public function arma() { return $this->belongsTo(Arma::class); }
    public function scopeOrderByGrade($query)
    {
        $gradesOrder = [
            "GRAL. DIV.",
            "GRAL. BRIG.",
            "GRAL. EJTO.",
            "GRAL.",
            "CNL.",
            "TCNL.",
            "MY.",
            "CAP.",
            "TTE.",
            "SBTTE.",
            "SOF. MAESTRE",
            "SOF. MY.",
            "SOF. 1RO.",
            "SOF. 2DO.",
            "SOF. INCL.",
            "SGTO. 1RO.",
            "SGTO. 2DO.",
            "SGTO. INCL.",
            "ADM. V",
            "ADM. IV",
            "ADM. III",
            "ADM. II",
            "ADM. I",
            "PROF. V",
            "PROF. IV",
            "PROF. III",
            "PROF. II",
            "PROF. I",
            "TEC. V",
            "TEC. IV",
            "TEC. III",
            "TEC. II",
            "TEC. I",
            "APAD. V",
            "APAD. IV",
            "APAD. III",
            "APAD. II",
            "APAD. I"
        ];

        $case = "CASE grade ";
        foreach ($gradesOrder as $index => $grade) {
            $case .= "WHEN '{$grade}' THEN {$index} ";
        }
        $case .= "END";

        return $query->orderByRaw($case . ' ASC');
    }

}
