<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ConfigGeneral;
use App\Models\Departamento;
use App\Models\Parte;
use App\Models\Staff;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ParteController extends Controller
{
    public function buscarPorFecha(Request $request)
    {
        $departamentoId = $request->input('departamento_id');
        $fecha = $request->input('fecha');

        if (!$departamentoId) {
            return redirect()->back()->with('error', 'Debe seleccionar un departamento.');
        }

        $departamento = Departamento::find($departamentoId);
        if (!$departamento) {
            return redirect()->back()->with('error', 'El departamento seleccionado no existe.');
        }

        if (!$fecha) {
            $fechaParseada = Carbon::today();
        } else {
            try {
                $fechaParseada = Carbon::parse($fecha)->startOfDay();
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'La fecha no es válida.');
            }
        }

        $partes = Parte::with([
            'bitacoras' => fn($q) => $q->latest(),
            'bitacoras.staff',
        ])
        ->where('departamento_id', $departamentoId)
        ->whereDate('date', $fechaParseada)
        ->orderByDesc('date')   
        ->get();


        return view('partes.index', [
            'departamento' => $departamento,
            'fechaSeleccionada' => $fechaParseada->toDateString(),
            'departamentoSeleccionado' => $departamentoId,
            'partes' => $partes
        ]);
    }

    private function obtenerCategoriaPorGrado($grado)
    {
        $ooGral = ['GRAL. DIV.','GRAL. BRIG.','GRAL. EJTO.','GRAL.'];
        $ooSup = ['CNL.', 'TCNL.', 'MY.'];
        $ooSub = ['CAP.', 'TTE.', 'SBTTE.'];
        $sofs = ['SOF. MAESTRE','SOF. MY.','SOF. 1RO.', 'SOF. 2DO.', 'SOF. INCL.'];
        $sgtos = ['SGTO. 1RO.', 'SGTO. 2DO.', 'SGTO. INCL.'];
        $eecc = [
            'TEC. V',
            'TEC. IV',
            'TEC. III',
            'TEC. II',
            'TEC. I',
            'ADM. V',
            'ADM. IV',
            'ADM. III',
            'ADM. II',
            'ADM. I',
            'PROF. V',
            'PROF. IV',
            'PROF. III',
            'PROF. II',
            'PROF. I',
            'APAD. V',
            'APAD. IV',
            'APAD. III',
            'APAD. II',
            'APAD. I'
        ];

        if (in_array($grado, $ooGral)) return 'OO.GRAL.';
        if (in_array($grado, $ooSup)) return 'OO.SUP.';
        if (in_array($grado, $ooSub)) return 'OO.SUB.';
        if (in_array($grado, $sofs)) return 'SOFS.';
        if (in_array($grado, $sgtos)) return 'SGTOS.';
        if (in_array($grado, $eecc)) return 'EE.CC Y SERV.';
        return 'OTROS';
    }

    //prueba
    public function resumenPorParteYDepartamento($parteId)
{
    $parte = Parte::with(
        'staff',
        'detalles.estado',
        'detalles.staff.seccion', // ★ cargar la sección del staff
        'detalles.staff',
        'departamento',
        'configDepartamento'
    )->findOrFail($parteId);

    $departamentoId = $parte->departamento_id;
    $departamentoNombre = $parte->departamento->name;

    $staffTotal = Staff::where('departamento_id', $departamentoId)
        ->where('status', true)
        ->get();

    $categorias = ['OO.GRAL.', 'OO.SUP.', 'OO.SUB.', 'SOFS.', 'SGTOS.', 'EE.CC Y SERV.'];
    $efectivo = array_fill_keys($categorias, 0);

    foreach ($staffTotal as $s) {
        $cat = $this->obtenerCategoriaPorGrado($s->grade);
        if (isset($efectivo[$cat])) {
            $efectivo[$cat]++;
        }
    }

    $porTabla = ['1' => [], '2' => [], '3' => []];
    $noForman = [
        '1' => array_fill_keys($categorias, 0),
        '2' => array_fill_keys($categorias, 0),
        '3' => array_fill_keys($categorias, 0),
    ];


    $detallePorSeccion = [];

    foreach ($parte->detalles as $detalle) {
        $estado = $detalle->estado;
        $staff  = $detalle->staff;

        if (!$estado || !$staff) continue;

        $cat = $this->obtenerCategoriaPorGrado($staff->grade);

        if ($estado->id == 1) continue;

        $tabla = (string)(
            isset($estado->grupo_tabla) && $estado->grupo_tabla !== null && $estado->grupo_tabla !== ''
                ? $estado->grupo_tabla
                : '1'
        );
        $nombreEstado = $estado->nombre;

        if (in_array($cat, $categorias)) {

            $noForman[$tabla][$cat]++;

            $debeListarse = !($estado->id == 2 && $tabla === '1');
            if ($debeListarse) {
                if (!isset($porTabla[$tabla][$nombreEstado])) {
                    $porTabla[$tabla][$nombreEstado] = array_fill_keys($categorias, 0);
                }
                $porTabla[$tabla][$nombreEstado][$cat]++;
            }
        }

       /*  if (!isset($porTabla[$tabla][$nombreEstado])) {
            $porTabla[$tabla][$nombreEstado] = array_fill_keys($categorias, 0);
        }

        if (in_array($cat, $categorias)) {
            $porTabla[$tabla][$nombreEstado][$cat]++;
            $noForman[$tabla][$cat]++;
        } */

  
        $seccionId     = $staff->seccion_id ?? 0;
        $seccionNombre = optional($staff->seccion)->name ?? '';

        if (!isset($detallePorSeccion[$seccionId])) {
            $detallePorSeccion[$seccionId] = [
                'seccion' => [
                    'id'     => $seccionId ?: null, 
                    'nombre' => $seccionNombre,
                ],
                'estados' => [] 
            ];
        }

        if (!isset($detallePorSeccion[$seccionId]['estados'][$nombreEstado])) {
            $detallePorSeccion[$seccionId]['estados'][$nombreEstado] = [];
        }

        $detallePorSeccion[$seccionId]['estados'][$nombreEstado][] = [
            'parte_detalle_id' => $detalle->id,
            'grado' => $staff->grade,
            'nombre_completo' => trim(implode(' ', array_filter([
                $staff->grade ?? '',
                $staff->rango ?? '',
                optional($staff->arma)->nombre ?: '',
                optional($staff->especialidad)->nombre ?: '',
                $staff->name ?? '',
                $staff->pat_surname ?? '',
                $staff->mat_surname ?? '',
            ]))),
            'fecha_inicio' => $detalle->fecha_inicio,
            'fecha_fin'    => $detalle->fecha_fin,
        ];
    }

    $config = $parte->configDepartamento;
    $staffGeneralNombre = $config?->staff_general ?? null;
    $llamador = $parte->staff
        ? trim(implode(' ', array_filter([
            $parte->staff->grade ?? '',
            $parte->staff->rango ?? '',
            optional($parte->staff->arma)->nombre ?: '',
            optional($parte->staff->especialidad)->nombre ?: '',
            $parte->staff->name ?? '',
            $parte->staff->pat_surname ?? '',
            $parte->staff->mat_surname ?? '',
        ])))
        : null;

    $resultado = [
        'parte' => [
            'id' => $parte->id,
            'fecha' => optional($parte->date)->toDateString(),
            'titulo_general' => $config?->titulo_general ?? '',
            'codigo' => $config?->codigo ?? '',
            'staff_general' => $staffGeneralNombre,
            'llamador' => $llamador,
        ],
        'tablas' => [],
        'detalles_personal' => [],
    ];

    $totalNoFormanExtras = array_fill_keys($categorias, 0);

    foreach ($porTabla as $tabla => $estados) {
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
                'subtitulo' => $tabla == '2' ? $config?->titulo_tabla_2 : $config?->titulo_tabla_3,
                'datos' => $tablaArray
            ];

            continue;
        }
    }

    foreach ($categorias as $cat) {
        $noForman['1'][$cat] += $totalNoFormanExtras[$cat];
    }

    $tablaArray = [];

    //EFECTIVO ORGANICO
        $efectivoEstado2 = array_fill_keys($categorias, 0);
        foreach ($parte->detalles as $detalle) {
            $estado = $detalle->estado;
            $staff  = $detalle->staff;
            if (!$estado || !$staff) continue;

            if ($estado->id == 2) {
                $cat = $this->obtenerCategoriaPorGrado($staff->grade);
                if (isset($efectivoEstado2[$cat])) {
                    $efectivoEstado2[$cat]++;
                }
            }
        }

        $efectivoOrganico = [];
        $totalOrganico = 0;
        foreach ($categorias as $cat) {
            $valor = $efectivo[$cat] - $efectivoEstado2[$cat];
            $efectivoOrganico[$cat] = max($valor, 0);
            $totalOrganico += $efectivoOrganico[$cat];
        }

        

        $filaOrganico = ['detalle' => 'EFECTIVO ORGÁNICO'];
        foreach ($categorias as $cat) {
            $filaOrganico[$cat] = $efectivoOrganico[$cat];
        }
        $filaOrganico['TOTAL'] = $totalOrganico;
        $tablaArray[] = $filaOrganico;

        //LETRA E
        $estado2Nombre = null;
        foreach ($parte->detalles as $detalle) {
            if ($detalle->estado && $detalle->estado->id == 2) {
                $estado2Nombre = $detalle->estado->nombre;
                break;
            }
        }

        $totalEstado2 = 0;
        $filaEstado2 = [];

        if ($estado2Nombre) {
            $filaEstado2 = ['detalle' => mb_strtoupper($estado2Nombre)];
            foreach ($categorias as $cat) {
                $filaEstado2[$cat] = $efectivoEstado2[$cat];
                $totalEstado2 += $efectivoEstado2[$cat];
            }
            $filaEstado2['TOTAL'] = $totalEstado2;

            if ($totalEstado2 > 0) {
                $tablaArray[] = $filaEstado2;
            }
        }
//EFECTIVO REAL
    $filaEfectivo = ['detalle' => 'EFECTIVO'];
    $totalEfectivo = 0;
    foreach ($categorias as $cat) {
        $filaEfectivo[$cat] = $efectivo[$cat];
        $totalEfectivo += $efectivo[$cat];
    }
    $filaEfectivo['TOTAL'] = $totalEfectivo;
    $tablaArray[] = $filaEfectivo;

    foreach ($porTabla['1'] as $nombre => $datosEstado) {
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
        $nf = $noForman['1'][$cat];
        $forman = $efectivo[$cat] - $nf;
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
        'subtitulo' => $config?->titulo_tabla_1,
        'datos' => $tablaArray
    ];

    uksort($detallePorSeccion, function ($a, $b) use ($detallePorSeccion) {
        return strcmp($detallePorSeccion[$a]['seccion']['nombre'], $detallePorSeccion[$b]['seccion']['nombre']);
    });

    foreach ($detallePorSeccion as $sec) {
        $estadosOrdenados = $sec['estados'];
        ksort($estadosOrdenados);

        $estadosList = [];
        foreach ($estadosOrdenados as $estadoNombre => $personas) {
            $estadosList[] = [
                'estado'   => $estadoNombre,
                'personas' => $personas
            ];
        }

        $resultado['detalles_personal'][] = [
            'seccion' => $sec['seccion'], 
            'estados' => $estadosList
        ];
    }

    $verificationUrl = json_encode([
        'nro'       => strval($resultado['parte']['id']),
        'encargado' => $resultado['parte']['llamador'],
    ], JSON_UNESCAPED_UNICODE);

    $pdf = Pdf::loadView('pdf.parte', [
        'titulo' => $departamentoNombre,
        'qr' => $verificationUrl,
        'resultado' => $resultado,
        'categorias' => $categorias,
    ]);

    return $pdf->stream("resumen_parte_departamento_{$parteId}.pdf");
}


    //funcional
   /*  public function resumenPorParteYDepartamento($parteId)
    {
        $parte = Parte::with('staff', 'detalles.estado', 'detalles.staff', 'departamento', 'configDepartamento')->findOrFail($parteId);
        $departamentoId = $parte->departamento_id;
        $departamentoNombre = $parte->departamento->name;

        $staffTotal = Staff::where('departamento_id', $departamentoId)
            ->where('status', true)
            ->get();

        $categorias = ['OO.GRAL.', 'OO.SUP.', 'OO.SUB.', 'SOFS.', 'SGTOS.', 'EECC'];
        $efectivo = array_fill_keys($categorias, 0);

        foreach ($staffTotal as $s) {
            $cat = $this->obtenerCategoriaPorGrado($s->grade);
            if (isset($efectivo[$cat])) {
                $efectivo[$cat]++;
            }
        }

        $porTabla = ['1' => [], '2' => [], '3' => []];
        $noForman = [
            '1' => array_fill_keys($categorias, 0),
            '2' => array_fill_keys($categorias, 0),
            '3' => array_fill_keys($categorias, 0),
        ];
        $detallePorEstado = [];

        foreach ($parte->detalles as $detalle) {
            $estado = $detalle->estado;
            $staff = $detalle->staff;

            if (!$estado || !$staff) continue;

            $cat = $this->obtenerCategoriaPorGrado($staff->grade);

            if ($estado->id == 1) continue; 

            $tabla = (string)(isset($estado->grupo_tabla) && $estado->grupo_tabla !== null && $estado->grupo_tabla !== '' ? $estado->grupo_tabla : '1');
            $nombreEstado = $estado->nombre;

            if (!isset($porTabla[$tabla][$nombreEstado])) {
                $porTabla[$tabla][$nombreEstado] = array_fill_keys($categorias, 0);
            }

            if (in_array($cat, $categorias)) {
                $porTabla[$tabla][$nombreEstado][$cat]++;
                $noForman[$tabla][$cat]++;
            }

            $detallePorEstado[$nombreEstado][] = [
                'parte_detalle_id' => $detalle->id,
                'grado' => $staff->grade,
                'nombre_completo' => trim(implode(' ', array_filter([
                    $staff->grade ?? '',
                    $staff->rango ?? '',
                    $staff->arma ?: '',
                    optional($staff->especialidad)->nombre ?: '',
                    $staff->name ?? '',
                    $staff->pat_surname ?? '',
                    $staff->mat_surname ?? '',
                    
                ]))),

                'fecha_inicio' => $detalle->fecha_inicio,
                'fecha_fin' => $detalle->fecha_fin,
            ];
        }

        $config = $parte->configDepartamento;
        $staffGeneralNombre = $config?->staff_general ?? null;
        $llamador = $parte->staff
            ? trim(implode(' ', array_filter([
                $parte->staff->grade ?? '',
                $parte->staff->rango ?? '',
                $parte->staff->arma ?: '',
                optional($parte->staff->especialidad)->nombre ?: '',
                $parte->staff->name ?? '',
                $parte->staff->pat_surname ?? '',
                $parte->staff->mat_surname ?? '',
                
            ])))
            : null;




        $resultado = [
            'parte' => [
                'id' => $parte->id,
                'fecha' => optional($parte->date)->toDateString(),
                'titulo_general' => $config?->titulo_general ?? '',
                'codigo' => $config?->codigo ?? '',
                'staff_general' => $staffGeneralNombre,
                'llamador' => $llamador,
            ],
            'tablas' => [],
            'detalles_personal' => [],
        ];

        $totalNoFormanExtras = array_fill_keys($categorias, 0);

        foreach ($porTabla as $tabla => $estados) {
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
                    'subtitulo' => $tabla == '2' ? $config?->titulo_tabla_2 : $config?->titulo_tabla_3,
                    'datos' => $tablaArray
                ];

                continue;
            }
        }

        foreach ($categorias as $cat) {
            $noForman['1'][$cat] += $totalNoFormanExtras[$cat];
        }

        $tablaArray = [];

        $filaEfectivo = ['detalle' => 'EFECTIVO'];
        $totalEfectivo = 0;
        foreach ($categorias as $cat) {
            $filaEfectivo[$cat] = $efectivo[$cat];
            $totalEfectivo += $efectivo[$cat];
        }
        $filaEfectivo['TOTAL'] = $totalEfectivo;
        $tablaArray[] = $filaEfectivo;

        foreach ($porTabla['1'] as $nombre => $datosEstado) {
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
            $nf = $noForman['1'][$cat];
            $forman = $efectivo[$cat] - $nf;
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
            'subtitulo' => $config?->titulo_tabla_1,
            'datos' => $tablaArray
        ];

        foreach ($detallePorEstado as $estado => $personas) {
            $resultado['detalles_personal'][] = [
                'estado' => $estado,
                'personas' => $personas
            ];
        }

        $verificationUrl = json_encode([
            'nro'       => strval($resultado['parte']['id']),
            'encargado' => $resultado['parte']['llamador'],
        ], JSON_UNESCAPED_UNICODE);

        

        $pdf = Pdf::loadView('pdf.parte', [
            'titulo' => $departamentoNombre,
            'qr' => $verificationUrl,
            'resultado' => $resultado,
            'categorias' => $categorias,

        ]);

        return $pdf->stream("resumen_parte_departamento_{$parteId}.pdf");
    } */

    public function showDetallado($id)
    {
        $parte = Parte::with([
        'departamento.config',
        'detalles' => function ($q) {
            $q->whereNotNull('estado_id')
              ->where('estado_id', '!=', 1) 
              ->whereHas('estado');           
        },
        'detalles.staff',
        'detalles.estado',
        'detalles.extras'
    ])->findOrFail($id);

        $grouped = $parte->detalles
            ->groupBy(fn ($d) => $d->estado->nombre)
            ->map(function ($items, $estadoNombre) {
                return [
                    'estado' => $estadoNombre,
                    'staff' => $items->map(function ($detalle) {
                        return [
                            'id'          => $detalle->staff->id,
                            'departamento' => $detalle->staff->departamento?->name ?? '',
                            'grade' => trim(implode(' ', array_filter([
                                $detalle->staff->grade ?? '',
                                $detalle->staff->rango ?? '',
                                optional($detalle->staff->arma)->nombre ?? '',
                                optional($detalle->staff->especialidad)->nombre ?? '',
                            ]))),
                            'name'        => strtoupper($detalle->staff->name),
                            'pat_surname' => strtoupper($detalle->staff->pat_surname),   
                            'mat_surname' => strtoupper($detalle->staff->mat_surname), 
                            'extras'      => $detalle->extras->map(fn ($ex) => [
                                'clave' => $ex->clave,
                                'valor' => $ex->valor
                            ])
                        ];
                    })->values()
                ];
            })->values();

        $pdf = Pdf::loadView('pdf.detallado', [
            'parte'            => $parte,
            'grouped'          => $grouped,
            'departamentoName' => $parte->departamento->name,
            'tituloGeneral'    => optional($parte->departamento->config)->titulo_general,
        ])->setPaper('letter', 'landscape');

        return $pdf->stream('parte_detallado'.$parte->id.'.pdf');
    }
}
