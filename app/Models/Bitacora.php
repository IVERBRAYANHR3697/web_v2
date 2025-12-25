<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    protected $fillable = ['parte_id', 'staff_id', 'tipo'];

    public function parte()
    {
        return $this->belongsTo(Parte::class);
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }
}
