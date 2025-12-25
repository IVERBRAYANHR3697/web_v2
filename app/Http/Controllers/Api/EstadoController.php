<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use App\Http\Resources\EstadoResource;
use App\Models\Estado;
use Illuminate\Http\Request;

class EstadoController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'departamento_id' => 'nullable|integer|exists:departamentos,id',
        ]);

        $departamentoId = $request->input('departamento_id');

        $estados = Estado::where(function ($query) use ($departamentoId) {
            $query->whereNull('departamento_id');

            if ($departamentoId) {
                $query->orWhere('departamento_id', $departamentoId);
            }
        })
            ->orderBy('nombre')
            ->get();

        return EstadoResource::collection($estados);
    }

    
    public function store(Request $request)
    {
        $request->merge(['nombre' => Str::upper($request->input('nombre'))]);

        $validated = $request->validate([
            'departamento_id' => ['nullable','exists:departamentos,id'],
            'nombre' => [
                'required','string','max:255',
                Rule::unique('estados', 'nombre')
                    ->where(fn($q) => $q->where('departamento_id', $request->input('departamento_id'))),
            ],
            'grupo_tabla' => ['required','in:1,2,3'],
        ], [
            'nombre.unique' => 'Ya existe un estado con ese nombre en este departamento.',
        ]);

        $nombre = $validated['nombre'];
        $depId  = $validated['departamento_id'] ?? null;

        if (is_null($depId)) {
            $existe = Estado::whereRaw('UPPER(nombre) = ?', [$nombre])->exists();
            if ($existe) {
                return response()->json([
                    'message' => 'El nombre ya está en uso',
                    'errors'  => ['nombre' => ['Ya existe un estado con ese nombre.']],
                ], 422);
            }
        } else {

            $hayGlobal = Estado::whereNull('departamento_id')
                ->whereRaw('UPPER(nombre) = ?', [$nombre])
                ->exists();

            if ($hayGlobal) {
                return response()->json([
                    'message' => 'El nombre ya está en uso',
                    'errors'  => ['nombre' => ['Ya existe un estado con ese nombre.']],
                ], 422);
            }
        }

        $estado = Estado::create($validated);
        return response()->json(['data' => new EstadoResource($estado)], 201);
    }

    public function update(Request $request, Estado $estado)
    {

        $request->merge(['nombre' => Str::upper($request->input('nombre'))]);

        $validated = $request->validate([
            'departamento_id' => ['nullable','exists:departamentos,id'],
            'nombre' => [
                'required','string','max:255',
                Rule::unique('estados', 'nombre')
                    ->ignore($estado->id)
                    ->where(fn($q) => $q->where('departamento_id', $request->input('departamento_id'))),
            ],
            'grupo_tabla' => ['sometimes','required','in:1,2,3'],
        ], [
            'nombre.unique' => 'Ya existe un estado con ese nombre en este departamento.',
        ]);

        $nombre = $validated['nombre'];
        $depId  = $validated['departamento_id'] ?? null;

        if (is_null($depId)) {
            $existe = Estado::whereRaw('UPPER(nombre) = ?', [$nombre])
                ->where('id', '!=', $estado->id)
                ->exists();

            if ($existe) {
                return response()->json([
                    'message' => 'El nombre ya está en uso',
                    'errors'  => ['nombre' => ['No puede convertirse en global: ya existe ese nombre.']],
                ], 422);
            }
        } else {

            $hayGlobal = Estado::whereNull('departamento_id')
                ->whereRaw('UPPER(nombre) = ?', [$nombre])
                ->where('id', '!=', $estado->id)
                ->exists();

            if ($hayGlobal) {
                return response()->json([
                    'message' => 'El nombre ya está en uso',
                    'errors'  => ['nombre' => ['Ya existe un estado global con ese nombre.']],
                ], 422);
            }
        }

        $estado->update($validated);
        return response()->json(['data' => new EstadoResource($estado)]);
    }

}
