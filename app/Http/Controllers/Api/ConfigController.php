<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ConfigDepartamento;
use App\Models\Staff;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
     public function index(Request $request)
    {
        $depId = $request->query('departamento_id');

        if ($depId) {
            $cfg = ConfigDepartamento::where('departamento_id', $depId)->first();

            return response()->json([
                'departamento_id' => (int) $depId,
                'exists' => (bool) $cfg,
                'data' => [
                    'titulo_general' => $cfg->titulo_general ?? '',
                    'titulo_tabla_1' => $cfg->titulo_tabla_1 ?? '',
                    'titulo_tabla_2' => $cfg->titulo_tabla_2 ?? '',
                    'titulo_tabla_3' => $cfg->titulo_tabla_3 ?? '',
                    'codigo'         => $cfg->codigo ?? '',
                    'staffGeneral'         => $cfg->staff_general ?? '',
                ],
            ]);
        }

        $list = ConfigDepartamento::select('departamento_id', 'titulo_general', 'titulo_tabla_1', 'titulo_tabla_2', 'titulo_tabla_3','codigo', 'staff_general')
            ->orderBy('departamento_id', 'asc')
            ->get();

        return response()->json([
            'data' => $list,
        ]);
    }

    public function updateOrCreate(Request $request)
    {
        $validated = $request->validate([
            'departamento_id' => ['required', 'integer', 'exists:departamentos,id'],
            'titulo_general'  => ['nullable', 'string'],
            'titulo_tabla_1'  => ['nullable', 'string', 'max:255'],
            'titulo_tabla_2'  => ['nullable', 'string', 'max:255'],
            'titulo_tabla_3'  => ['nullable', 'string', 'max:255'],
            'codigo'          => ['nullable', 'string', 'max:255'],
            'staffGeneral'          => ['nullable', 'string', 'max:255'],
        ]);

        $cfg = ConfigDepartamento::updateOrCreate(
            ['departamento_id' => $validated['departamento_id']],
            [
                'titulo_general' => $validated['titulo_general'] ?? null,
                'titulo_tabla_1' => $validated['titulo_tabla_1'] ?? null,
                'titulo_tabla_2' => $validated['titulo_tabla_2'] ?? null,
                'titulo_tabla_3' => $validated['titulo_tabla_3'] ?? null,
                'codigo'         => $validated['codigo'] ?? null,
                'staff_general'         => $validated['staffGeneral'] ?? null,
            ]
        );

        return response()->json([
            'message' => 'Configuración guardada',
            'departamento_id' => $cfg->departamento_id,
            'data' => [
                'titulo_general' => $cfg->titulo_general ?? '',
                'titulo_tabla_1' => $cfg->titulo_tabla_1 ?? '',
                'titulo_tabla_2' => $cfg->titulo_tabla_2 ?? '',
                'titulo_tabla_3' => $cfg->titulo_tabla_3 ?? '',
                'codigo'         => $cfg->codigo ?? '',
                'staffGeneral'         => $cfg->staff_general ?? '',
            ],
        ]);
    }

    public function staffElegibles(Request $request)
    {
        $grades = ['GRAL. DIV.','GRAL. BRIG.','GRAL. EJTO.','GRAL.','CNL.','TCNL.'];
        $departamentoId = $request->integer('departamento_id');
        abort_if(!$departamentoId, 422, 'departamento_id es requerido');

        $staff = Staff::query()
            ->whereIn('staff.grade', $grades)
            ->where('staff.departamento_id', $departamentoId)
            ->leftJoin('especialidades', 'staff.especialidad_id', '=', 'especialidades.id')
            ->leftJoin('armas', 'staff.arma_id', '=', 'armas.id')
            ->orderByRaw("
                CASE staff.grade
                    WHEN 'GRAL. DIV.'  THEN 1
                    WHEN 'GRAL. BRIG.' THEN 2
                    WHEN 'GRAL. EJTO.' THEN 3
                    WHEN 'GRAL.'       THEN 4
                    WHEN 'CNL.'        THEN 5
                    WHEN 'TCNL.'       THEN 6
                    ELSE 999
                END
            ")
            ->orderBy('staff.name')
            ->orderBy('staff.pat_surname')
            ->orderBy('staff.mat_surname')
            ->get([
                'staff.grade',
                'staff.name',
                'staff.pat_surname',
                'staff.mat_surname',
                'armas.nombre as arma_nombre',
                'especialidades.nombre as especialidad_nombre',
            ]);

        return response()->json($staff->map(function ($s) {
            $full = trim("{$s->grade} {$s->arma_nombre} {$s->especialidad_nombre} {$s->name} {$s->pat_surname} {$s->mat_surname}");
            $full = preg_replace('/\s+/', ' ', $full);
            return ['id' => $full, 'text' => $full];
        }));
    }

}
