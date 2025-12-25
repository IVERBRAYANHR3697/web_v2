<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Especialidad;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EspecialidadController extends Controller
{
     public function index()
    {
        return response()->json(
            Especialidad::orderBy('nombre')->get(['id','nombre'])
        );
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'nombre' => 'required|string|max:100|unique:especialidades,nombre'
        ]);
        return response()->json(Especialidad::create($data), 201);
    }

    public function update(Request $r, Especialidad $especialidad)
    {
        $data = $r->validate([
            'nombre' => [
                'required','string','max:100',
                Rule::unique('especialidades','nombre')->ignore($especialidad->id)
            ]
        ]);
        $especialidad->update($data);
        return response()->json($especialidad);
    }
}
