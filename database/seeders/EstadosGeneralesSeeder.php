<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EstadosGeneralesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $estados = [
            ['nombre' => 'ASISTEN', 'grupo_tabla' => null],
            ['nombre' => 'LETRA "E"', 'grupo_tabla' => null],
            ['nombre' => 'VACACIÓN', 'grupo_tabla' => null],
            ['nombre' => 'BAJA MÉDICA', 'grupo_tabla' => null],
            ['nombre' => 'PERMISO', 'grupo_tabla' => null],
            ['nombre' => 'PERMISO CUMPLEAÑOS', 'grupo_tabla' => null],
            ['nombre' => 'PERMISO PATERNIDAD', 'grupo_tabla' => null],
            ['nombre' => 'PERMISO MATRIMONIO', 'grupo_tabla' => null],
            ['nombre' => 'COMISION COMANDO', 'grupo_tabla' => null],
        ];

        foreach ($estados as $estado) {
            DB::table('estados')->insert([
                'nombre' => $estado['nombre'],
                'grupo_tabla' => $estado['grupo_tabla'],
                'departamento_id' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
