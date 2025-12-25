<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ConfigGeneral;
use Illuminate\Http\Request;
use App\Models\Parte;
use App\Models\Staff;
use Illuminate\Support\Facades\DB;
use App\Models\Departamento;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;


class DashboardController extends Controller
{
     public function index()
    {
        $hoy = Carbon::today();

        $estadisticasGlobal = DB::table('parte_detalles')
            ->select('estados.nombre', DB::raw('COUNT(*) as total'))
            ->join('estados', 'parte_detalles.estado_id', '=', 'estados.id')
            ->join('partes', 'parte_detalles.parte_id', '=', 'partes.id')
            ->whereDate('partes.date', '=', now()->toDateString())
            ->groupBy('estados.nombre')
            ->get();


        return view('dashboard', [
            'partesHoy'      => Parte::whereDate('date', $hoy)->count(),
            'partesVerif'    => Parte::where('verify', true)->count(),
            'partesAprob'    => Parte::where('approved', true)->count(),
            'partesPend'     => Parte::where('verify', false)->count(),
            'totalStaff'     => Staff::count(),
            'totalDeptos'    => Departamento::count(),
            'totalUsers'     => User::count(),


            'labelsGlobal'  => $estadisticasGlobal->pluck('nombre'),
            'dataGlobal'    => $estadisticasGlobal->pluck('total'),
        ]);

        
    }

    private function obtenerCategoriaPorGrado($grado)
    {
        $ooGral = ['GRAL.'];
        $ooSup = ['CNL.', 'TCNL.', 'MY.'];
        $ooSub = ['CAP.', 'TTE.', 'SBTTE.'];
        $sofs = ['SOF. MAESTRE', 'SOF. MY.','SOF. 1RO.', 'SOF. 2DO.', 'SOF. INCL.'];
        $sgtos = ['SGTO. 1RO.', 'SGTO. 2DO.', 'SGTO. INCL.'];
        $eecc = [
            'TEC. V', 'TEC. IV', 'TEC. III', 'TEC. II', 'TEC. I',
            'ADM. V', 'ADM. IV', 'ADM. III', 'ADM. II', 'ADM. I',
            'PROF. V', 'PROF. IV', 'PROF. III', 'PROF. II', 'PROF. I',
            'APAD. V', 'APAD. IV', 'APAD. III', 'APAD. II', 'APAD. I'
        ];

        if (in_array($grado, $ooGral)) return 'OO.GRAL.';
        if (in_array($grado, $ooSup)) return 'OO.SUP.';
        if (in_array($grado, $ooSub)) return 'OO.SUB.';
        if (in_array($grado, $sofs)) return 'SOFS.';
        if (in_array($grado, $sgtos)) return 'SGTOS.';
        if (in_array($grado, $eecc)) return 'EE.CC. Y SERV.';
        return 'OTROS';
    }


    public function resumenGeneralPorFecha($fecha)
    {
        $partes = Parte::with('staff', 'detalles.estado', 'detalles.staff', 'departamento', 'configDepartamento')
            ->whereDate('date', $fecha)
            ->orderBy('departamento_id')
            ->get()
            ->groupBy('departamento_id');

        if ($partes->isEmpty()) {
            abort(404, 'No se encontraron partes para la fecha indicada.');
        }

        $categorias = ['OO.GRAL.', 'OO.SUP.', 'OO.SUB.', 'SOFS.', 'SGTOS.', 'EE.CC. Y SERV.'];
        $efectivoGlobal = array_fill_keys($categorias, 0);
        $porTablaGlobal = ['1' => [], '2' => [], '3' => []];
        $noFormanGlobal = [
            '1' => array_fill_keys($categorias, 0),
            '2' => array_fill_keys($categorias, 0),
            '3' => array_fill_keys($categorias, 0),
        ];
        $detallePorEstado = [];

        foreach ($partes as $departamentoId => $listaPartes) {
            $parte = $listaPartes->sortByDesc('id')->first(); 
            $departamentoNombre = $parte->departamento->name ?? 'SIN DEPTO';
            $config = $parte->configDepartamento;
            $staffTotal = Staff::where('departamento_id', $departamentoId)->where('status', true)->get();

            $efectivo = array_fill_keys($categorias, 0);
            foreach ($staffTotal as $s) {
                $cat = $this->obtenerCategoriaPorGrado($s->grade);
                if (isset($efectivo[$cat])) {
                    $efectivo[$cat]++;
                    $efectivoGlobal[$cat]++;
                }
            }

            foreach ($parte->detalles as $detalle) {
                $estado = $detalle->estado;
                $staff = $detalle->staff;

                if (!$estado || !$staff) continue;

                $cat = $this->obtenerCategoriaPorGrado($staff->grade);

                if ($estado->id == 1) continue;

                $tabla = (string)($estado->grupo_tabla ?? '1');
                $nombreEstado = $estado->nombre;

                if (!isset($porTablaGlobal[$tabla][$nombreEstado])) {
                    $porTablaGlobal[$tabla][$nombreEstado] = array_fill_keys($categorias, 0);
                }

                if (in_array($cat, $categorias)) {
                    $porTablaGlobal[$tabla][$nombreEstado][$cat]++;
                    $noFormanGlobal[$tabla][$cat]++;
                }

                $detallePorEstado[$nombreEstado][$departamentoNombre][] = [
                    'grado' => $staff->grade,
                    'nombre_completo' => $staff->grade . ' ' . $staff->name . ' ' . $staff->pat_surname . ' ' . $staff->mat_surname,
                    'fecha_inicio' => $detalle->fecha_inicio,
                    'fecha_fin' => $detalle->fecha_fin,
                ];
            }
        }

        $resultado = [
            'parte' => [
                'fecha' => $fecha,
                'titulo_general' => 'PARTE GENERAL',
                'staff_general' => 'COMANDANTE GENERAL',
                'llamador' => 'OF. DE DÍA',
            ],
            'tablas' => [],
            'detalles_personal' => [],
        ];

        $totalNoFormanExtras = array_fill_keys($categorias, 0);
        foreach ($porTablaGlobal as $tabla => $estados) {
            if (empty($estados)) continue;

            $tablaArray = [];

            if ($tabla == '2' || $tabla == '3') {
                foreach ($estados as $nombre => $datosEstado) {
                    $fila = ['detalle' => $nombre];
                    $total = 0;
                    foreach ($categorias as $cat) {
                        $fila[$cat] = $datosEstado[$cat];
                        $total += $datosEstado[$cat];
                    }
                    $fila['TOTAL'] = $total;
                    $tablaArray[] = $fila;
                }

                $filaTotal = ['detalle' => 'TOTAL'];
                $sumaTotal = 0;
                foreach ($categorias as $cat) {
                    $catTotal = 0;
                    foreach ($estados as $estado) {
                        $catTotal += $estado[$cat];
                    }
                    $filaTotal[$cat] = $catTotal;
                    $totalNoFormanExtras[$cat] += $catTotal;
                    $sumaTotal += $catTotal;
                }
                $filaTotal['TOTAL'] = $sumaTotal;
                $tablaArray[] = $filaTotal;

                $resultado['tablas'][$tabla] = [
                    'subtitulo' => $tabla == '2' ? 'PERMISOS Y COMISIONES' : 'SERVICIOS',
                    'datos' => $tablaArray
                ];

                continue;
            }
        }

        foreach ($categorias as $cat) {
            $noFormanGlobal['1'][$cat] += $totalNoFormanExtras[$cat];
        }

        $tablaArray = [];

        $filaEfectivo = ['detalle' => 'EFECTIVO'];
        $totalEfectivo = 0;
        foreach ($categorias as $cat) {
            $filaEfectivo[$cat] = $efectivoGlobal[$cat];
            $totalEfectivo += $efectivoGlobal[$cat];
        }
        $filaEfectivo['TOTAL'] = $totalEfectivo;
        $tablaArray[] = $filaEfectivo;

        foreach ($porTablaGlobal['1'] as $nombre => $datosEstado) {
            $fila = ['detalle' => $nombre];
            $total = 0;
            foreach ($categorias as $cat) {
                $fila[$cat] = $datosEstado[$cat];
                $total += $datosEstado[$cat];
            }
            $fila['TOTAL'] = $total;
            $tablaArray[] = $fila;
        }

        $filaNoForman = ['detalle' => 'NO FORMAN'];
        $filaForman = ['detalle' => 'FORMAN'];
        $totalNoForman = 0;
        $totalForman = 0;

        foreach ($categorias as $cat) {
            $nf = $noFormanGlobal['1'][$cat];
            $forman = $efectivoGlobal[$cat] - $nf;
            $filaNoForman[$cat] = $nf;
            $filaForman[$cat] = $forman;
            $totalNoForman += $nf;
            $totalForman += $forman;
        }

        $filaNoForman['TOTAL'] = $totalNoForman;
        $filaForman['TOTAL'] = $totalForman;
        $tablaArray[] = $filaNoForman;
        $tablaArray[] = $filaForman;

        $filaTotal = ['detalle' => 'TOTAL'];
        $sumaTotal = 0;
        foreach ($categorias as $cat) {
            $catTotal = $filaNoForman[$cat] + $filaForman[$cat];
            $filaTotal[$cat] = $catTotal;
            $sumaTotal += $catTotal;
        }
        $filaTotal['TOTAL'] = $sumaTotal;
        $tablaArray[] = $filaTotal;

        $resultado['tablas']['1'] = [
            'subtitulo' => 'RESUMEN GENERAL',
            'datos' => $tablaArray
        ];
        foreach ($detallePorEstado as $estado => $deptos) {
            $resultado['detalles_personal'][] = [
                'estado' => $estado,
                'departamentos' => $deptos
            ];
        }

        $config = ConfigGeneral::first();

        $verificationUrl = json_encode([
            'comandante' => $config->comandante ?? ''
        ], JSON_UNESCAPED_UNICODE);

        $pdf = Pdf::loadView('pdf.parte_general', [
            'titulo' => 'PARTE GENERAL',
            'qr' => $verificationUrl,
            'resultado' => $resultado,
            'categorias' => $categorias,
            
            'cfg_titulo'     => $config->titulo ?? '',
            'cfg_comandante' => $config->comandante ?? '',
            'cfg_pie'        => $config->pie_de_firma ?? '',
        ])->setPaper('a4', 'portrait');

        return $pdf->stream("parte_general_{$fecha}.pdf");
    }


    public function showConfig()
        {
            $config = ConfigGeneral::firstOrCreate(['id' => 1], [
                'titulo' => null,
                'comandante' => null,
                'pie_de_firma' => null,
            ]);

            return response()->json([
                'titulo'       => $config->titulo ?? '',
                'comandante'   => $config->comandante ?? '',
                'pie_de_firma' => $config->pie_de_firma ?? '',
            ]);
        }


        public function updateConfig(Request $request)
        {
            $data = $request->validate([
                'titulo'        => ['nullable','string','max:255'],
                'comandante'    => ['nullable','string','max:255'],
                'pie_de_firma'  => ['nullable','string','max:255'],
            ]);

            
            $data = array_map(function ($value) {
                return $value ? mb_strtoupper($value, 'UTF-8') : null;
            }, $data);

            $config = ConfigGeneral::firstOrCreate(['id' => 1]);
            $config->update($data);


            return response()->json(['ok' => true, 'message' => 'Configuración actualizada']);
        }

    }
