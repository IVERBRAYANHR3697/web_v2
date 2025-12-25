<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartamentoSeeder extends Seeder
{
    public function run(): void
    {
        $departamentos = [
            'DEPARTAMENTO I - PERSONAL',//3                                                        
            'DEPARTAMENTO II - INTELIGENCIA',   //1
            'DEPARTAMENTO III - OPERACIONES',   //1   
            'DEPARTAMENTO IV - LOGÍSTICA',      //1
            'DEPARTAMENTO V - AC/OC Y PART. DES.',                  //1     
            'DEPARTAMENTO VI - TRANSFORMACIÓN DE LA FUERZA',        //1
            'DIRECCIÓN GENERAL DE OPERACIONES DE PAZ DEL EJÉRCITO',     //2
            'DGBPIE',                                               //1
            'COMANDO DE PROD. Y ECOL.',         //2
            'COMANDO DE INSTITUTOS MILITARES DEL EJÉRCITO',     //2
            'CMDO. DE INGENIEROS DEL EJTO.',                        //1
            'DIRECCIÓN GENERAL ADMINISTRATIVA Y FINANCIERA DEL EJÉRCITO',   //1
            'DGJURE',                                                       //1            
            'DIRECCIÓN GENERAL DE COMUNICACIÓN SOCIAL Y RADIOEMISORAS MILITARES DEPENDIENTES',//1
            'DIRECCIÓN GENERAL DE OPERACIONES AÉREAS DEL EJÉRCITO',  //2
            'CMDO. UU. DD. EJTO.',              //1
            'COMANDO DE ARTILLERIA',            //1
            'COMANDO DE COMUNICACIONES',        //1
            'DIRECCIÓN DE BIENESTAR Y SEGURIDAD SOCIAL DEL EJÉRCITO',               //1
            'JEFATURA DEL ESTADO MAYOR GENERAL DEL EJÉRCITO',                       //1     
            'PERSONAL DEL COMANDO GENERAL DEL EJÉRCITO Y UNIDADES DEPENDIENTES',    //1
            'IGE',  //1
            'CICE', //1
        ];


        foreach ($departamentos as $nombre) {
            DB::table('departamentos')->insert([
                'name' => $nombre,
            ]);
        }
    }
}
