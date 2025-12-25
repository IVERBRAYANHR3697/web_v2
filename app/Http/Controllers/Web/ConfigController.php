<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ConfigDepartamento;
use App\Models\Departamento;
use App\Models\Staff;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    public function index()
    {
        $departamentos = Departamento::orderBy('name')->get();
        return view('config_departamentos.index', compact('departamentos'));
    }

    public function show(Departamento $departamento)
    {

        $config = $departamento->config;
        return response()->json($config);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'departamento_id' => 'required|exists:departamentos,id',
            'titulo_general'  => 'nullable|string',
            'titulo_tabla_1'  => 'nullable|string',
            'titulo_tabla_2'  => 'nullable|string',
            'titulo_tabla_3'  => 'nullable|string',
            'staff_general'   => 'nullable|string',
        ]);

 
        ConfigDepartamento::updateOrCreate(
            ['departamento_id' => $data['departamento_id']],
            $data
        );

        return response()->json(['message' => 'Datos guardados correctamente.']);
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
