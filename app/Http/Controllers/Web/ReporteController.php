<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Departamento;
use Illuminate\Http\Request;
use App\Models\ParteDetalle;
use App\Models\Estado;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index($departamentoId)
    {
        $departamento = Departamento::findOrFail($departamentoId);

    
        return view('reportes.index', [
            'departamentoId' => $departamento->id,
            'departamentoNombre' => $departamento->name
        ]);
    }

    public function data(Request $request, $departamentoId)
    {   
        
        $request->validate([
            'fecha_inicio' => 'required|date',
            'fecha_fin'    => 'required|date|after_or_equal:fecha_inicio',
        ]);

        $estadisticas = ParteDetalle::select('estados.nombre', DB::raw('count(*) as total'))
        ->join('estados', 'parte_detalles.estado_id', '=', 'estados.id')
        ->join('partes', 'parte_detalles.parte_id', '=', 'partes.id')
        ->where('partes.departamento_id', $departamentoId)
        ->whereBetween('partes.date', [
            Carbon::parse($request->fecha_inicio)->startOfDay(),
            Carbon::parse($request->fecha_fin)->endOfDay(),
        ])
        ->groupBy('estados.nombre')
        ->get();

        return response()->json([
            'labels' => $estadisticas->pluck('nombre'),
            'data'   => $estadisticas->pluck('total'),
        ]);

    }
}
