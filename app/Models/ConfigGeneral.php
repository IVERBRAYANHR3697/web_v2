<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfigGeneral extends Model
{
    protected $table = 'config_general';

    protected $fillable = [
        'titulo',
        'comandante',
        'pie_de_firma',
    ];
}
