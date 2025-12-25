<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use App\Models\Seccion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeccionController extends Controller
{
    public function index(Departamento $departamento)
    {
        $secciones = $departamento->secciones()
            ->orderBy('name')
            ->get(['id','name','status','created_at']);

        return response()->json([
            'departamento' => ['id' => $departamento->id, 'name' => $departamento->name],
            'secciones' => $secciones,
        ]);
    }


    public function store(Request $request, Departamento $departamento)
    {
        $data = $request->validate([
            'name' => [
                'required','string','max:150',
                Rule::unique('secciones', 'name')->where(fn($q) =>
                    $q->where('departamento_id', $departamento->id)
                ),
            ],
        ]);

        $seccion = Seccion::create([
            'departamento_id' => $departamento->id,
            'name' => mb_strtoupper($data['name'], 'UTF-8'),
            'status' => true,
        ]);

        return response()->json($seccion, 201);
    }

    public function update(Request $request, Seccion $seccion)
    {
        $data = $request->validate([
            'name' => [
                'required','string','max:150',
                Rule::unique('secciones', 'name')
                    ->where(fn($q) => $q->where('departamento_id', $seccion->departamento_id))
                    ->ignore($seccion->id),
            ],
            'status' => ['nullable','boolean'],
        ]);

        $seccion->name = mb_strtoupper($data['name'], 'UTF-8');
        if (array_key_exists('status', $data)) {
            $seccion->status = $data['status'];
        }
        $seccion->save();

        return response()->json($seccion);
    }                                                                                                                                                                                                                                                                                 
}
