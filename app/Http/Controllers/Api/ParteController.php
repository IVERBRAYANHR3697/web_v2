<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Bitacora;
use App\Models\DetalleExtra;
use App\Models\Parte;
use App\Models\ParteDetalle;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ParteController extends Controller
{
      public function buscarPorFecha(Request $request)
    {
        $fecha = $request->query('fecha');
        $departamento = $request->query('departamentoId');

        if (!$fecha) {
            return response()->json(['error' => 'Se requiere una fecha'], 400);
        }
        if (!$departamento) {
            return response()->json(['error' => 'Se requiere un departamento'], 400);
        }

        try {
            $fechaParseada = Carbon::parse($fecha)->startOfDay();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Fecha no válida'], 400);
        }

        $partes = Parte::where('departamento_id', $departamento)
            ->whereDate('date', $fechaParseada)
            ->orderByDesc('date') 
            ->get(['id', 'date', 'approved', 'verify'])
            ->map(function ($parte) {
                return [
                    'id' => $parte->id,
                    'approved' => $parte->approved,
                    'verify' => $parte->verify,
                    'date' => $parte->date->format('Y-m-d H:i'),
                ];
            });

        return response()->json([
            'fecha' => $fechaParseada->toDateString(),
            'partes' => $partes,
        ]);
    }

    private function obtenerCategoriaPorGrado($grado)
    {
        $ooGral = ['GRAL. DIV.','GRAL. BRIG.','GRAL. EJTO.','GRAL.'];
        $ooSup = ['CNL.', 'TCNL.', 'MY.'];
        $ooSub = ['CAP.', 'TTE.', 'SBTTE.'];
        $sofs = ['SOF. MAESTRE', 'SOF. MY.','SOF. 1RO.', 'SOF. 2DO.', 'SOF. INCL.'];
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

    public function resumenPorParteYDepartamento($parteId)
    {
        $parte = Parte::with(
            'staff',
            'detalles.estado',
            'detalles.staff.seccion',
            'detalles.staff',
            'departamento',
            'configDepartamento'
        )->findOrFail($parteId);

        $departamentoId = $parte->departamento_id;
        $departamentoName = $parte->departamento->name;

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

            if ($estado->id == 1) continue; // "ASISTENTE"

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

            /* if (!isset($porTabla[$tabla][$nombreEstado])) {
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
                'grado'            => $staff->grade,
                'nombre_completo'  => trim(implode(' ', array_filter([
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
        $rubrica = $config?->codigo ?? null;
        $llamador = $parte->staff
            ? trim(implode(' ', array_filter([
                $parte->staff->grade ?? '',
                optional($parte->staff->arma)->nombre ?: '',
                optional($parte->staff->especialidad)->nombre ?: '',
                $parte->staff->name ?? '',
                $parte->staff->pat_surname ?? '',
                $parte->staff->mat_surname ?? '',
            ])))
            : null;

        $resultado = [
            'parte' => [
                'id'             => $parte->id,
                'fecha'          => optional($parte->date)->format('Y-m-d H:i'),
                'titulo_general' => $config?->titulo_general,
                'staff_general'  => $staffGeneralNombre,
                'llamador'       => $llamador,
                'rubrica'        => $rubrica,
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
                    $fila  = ['detalle' => $nombre];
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
                    'datos'     => $tablaArray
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
        
        $filaEfectivo  = ['detalle' => 'EFECTIVO REAL'];
        $totalEfectivo = 0;
        foreach ($categorias as $cat) {
            $filaEfectivo[$cat] = $efectivo[$cat];
            $totalEfectivo += $efectivo[$cat];
        }
        $filaEfectivo['TOTAL'] = $totalEfectivo;
        $tablaArray[] = $filaEfectivo;

        foreach ($porTabla['1'] as $nombre => $datosEstado) {
            $fila  = ['detalle' => $nombre];
            $total = 0;
            foreach ($categorias as $cat) {
                $fila[$cat] = $datosEstado[$cat];
                $total += $datosEstado[$cat];
            }
            $fila['TOTAL'] = $total;
            $tablaArray[] = $fila;
        }

        $filaNoForman = ['detalle' => 'NO FORMAN'];
        $filaForman   = ['detalle' => 'FORMAN'];
        $totalNoForman = 0;
        $totalForman   = 0;

        foreach ($categorias as $cat) {
            $nf = $noForman['1'][$cat];
            $forman = $efectivo[$cat] - $nf;
            $filaNoForman[$cat] = $nf;
            $filaForman[$cat]   = $forman;
            $totalNoForman += $nf;
            $totalForman   += $forman;
        }

        $filaNoForman['TOTAL'] = $totalNoForman;
        $filaForman['TOTAL']   = $totalForman;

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
            'datos'     => $tablaArray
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
        return response()->json($resultado);
    }


    public function store(Request $request)
    {
        
        DB::transaction(function () use ($request) {
            $parte = Parte::create([
                'departamento_id' => $request->departamento_id,
                'date'            => now(),
                'staff_id'        => $request->staff_id,
            ]);

            foreach ($request->oficiales as $oficial) {
                $detalle = ParteDetalle::create([
                    'parte_id' => $parte->id,
                    'staff_id' => $oficial['staff_id'],
                    'estado_id'=> $oficial['estado_id']
                ]);

                if (isset($oficial['extras'])) {
                    foreach ($oficial['extras'] as $clave => $valor) {
                        DetalleExtra::create([
                            'parte_detalle_id' => $detalle->id,
                            'clave'            => $clave,
                            'valor'            => $valor
                        ]);
                    }
                }
            }
            Bitacora::create([
                'parte_id' => $parte->id,
                'staff_id' => $request->staff_id, // o quien corresponda
                'tipo'     => 'CREACION',
            ]);
        });

        return response()->json(['message' => 'Parte registrado correctamente.']);
        /* DB::transaction(function () use ($request) {
            $parte = Parte::create([
                'departamento_id' => $request->departamento_id,
                'date' => $request->fecha,
                'staff_id' => $request->staff_id,
            ]);

            foreach ($request->oficiales as $oficial) {
                $detalle = ParteDetalle::create([
                    'parte_id' => $parte->id,
                    'staff_id' => $oficial['staff_id'],
                    'estado_id' => $oficial['estado_id']
                ]);

                if (isset($oficial['extras'])) {
                    foreach ($oficial['extras'] as $clave => $valor) {
                        DetalleExtra::create([
                            'parte_detalle_id' => $detalle->id,
                            'clave' => $clave,
                            'valor' => $valor
                        ]);
                    }
                }
            }
        }); */
    }
    public function update(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $parte = Parte::findOrFail($id);

            $parte->update([
                'departamento_id' => $request->departamento_id,
                'staff_id'        => $request->staff_id,
                'date'            => now(), 
            ]);
            $parte->detalles()->delete();

            foreach ($request->oficiales as $oficial) {
                $detalle = $parte->detalles()->create([
                    'staff_id'  => $oficial['staff_id'],
                    'estado_id' => $oficial['estado_id'],
                ]);

                if (isset($oficial['extras'])) {
                    foreach ($oficial['extras'] as $clave => $valor) {
                        $detalle->extras()->create([
                            'clave' => strtoupper($clave),
                            'valor' => strtoupper($valor),
                        ]);
                    }
                }
            }
            Bitacora::create([
                'parte_id' => $parte->id,
                'staff_id' => $request->staff_id,
                'tipo'     => 'EDICION',
            ]);
        });

        return response()->json(['message' => 'Parte actualizado correctamente.']);
    }






    public function actualizarFechasMasivo(Request $request)
    {
        $request->validate([
            '*.parte_detalle_id' => 'required|exists:parte_detalles,id',
            '*.fecha_inicio' => 'nullable|date',
            '*.fecha_fin' => 'nullable|date|after_or_equal:*.fecha_inicio',
        ]);

        foreach ($request->all() as $detalle) {
            ParteDetalle::where('id', $detalle['parte_detalle_id'])
                ->update([
                    'fecha_inicio' => $detalle['fecha_inicio'],
                    'fecha_fin' => $detalle['fecha_fin'],
                ]);
        }

        return response()->json([
            'message' => 'Fechas actualizadas correctamente'
        ]);
    }

    public function verificarYGuardarImagen(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image',
            'p_real' => 'nullable|numeric',
            'p_forge' => 'nullable|numeric',
        ]);

        $registro = Parte::findOrFail($id);

        if ($registro->image && Storage::disk('public')->exists($registro->image)) {
            Storage::disk('public')->delete($registro->image);
        }

        $path = $request->file('image')->store('images', 'public');

        $registro->update([
            'verify' => true,
            'image' => $path,
            'p_real' => $request->input('p_real'),
            'p_forge' => $request->input('p_forge'),
        ]);

        return response()->json([
            'message' => 'Registro verificado y datos guardados correctamente.',
            'data' => $registro
        ]);
    }

    public function updateApproved(Request $request, $id)
    {
        $validated = $request->validate([
            'approved' => 'required|boolean',
        ]);

        $parte = Parte::findOrFail($id);
        $parte->approved = $validated['approved'];
        $parte->save();

        return response()->json([
            'message' => 'Campo approved actualizado correctamente',
            'data' => $parte,
        ], 200);
    }


    public function showDetallado($id)
    {
        $parte = Parte::with([
            'departamento.config',
            'detalles' => function ($q) {
                $q->where('estado_id', '!=', 1);

            },
            'detalles.staff',
            'detalles.estado',
            'detalles.extras',
        ])->findOrFail($id);


        $grouped = $parte->detalles
            ->groupBy(fn ($d) => $d->estado->nombre)
            ->map(function ($items, $estadoNombre) {
                return [
                    'estado' => $estadoNombre,
                    'staff' => $items->map(function ($detalle) {
                        return [
                            'detalle_id'  => $detalle->id,     
                            'id'          => $detalle->staff->id,
                            'departamento' => $detalle->staff->departamento?->name ?? '',
                            'grade' => trim(implode(' ', array_filter([
                                $detalle->staff->grade ?? '',
                                $detalle->staff->rango ?? '',
                                optional($detalle->staff->arma)->nombre ?? '',
                                optional($detalle->staff->especialidad)->nombre ?? '',
                            ]))),
                            'name'        => $detalle->staff->name,
                            'pat_surname' => $detalle->staff->pat_surname,
                            'mat_surname' => $detalle->staff->mat_surname,
                            optional($detalle->staff->arma)->nombre ?? '',
                            'extras'      => $detalle->extras->map(fn ($ex) => [
                                'clave' => $ex->clave,
                                'valor' => $ex->valor
                            ])
                        ];
                    })->values()
                ];
            })->values();

        return response()->json([
            'parte_id' => $parte->id,
            'date' => $parte->date->format('Y-m-d H:i'),
            'departamento_id' => $parte->departamento_id,
            'departamento_name'=> $parte->departamento->name,  
            'titulo_general'   => optional($parte->departamento->config)->titulo_general, 
            'estados' => $grouped
        ]);
    }

    public function storeExtras(Request $request, $parte)
    {
        $validated = $request->validate([
            '*.parte_detalle_id' => 'required|exists:parte_detalles,id',
            '*.clave'            => 'required|string|max:100',
            '*.valor'            => 'nullable|string',
        ]);

        foreach ($validated as $extra) {
            DetalleExtra::updateOrCreate(
                [
                    'parte_detalle_id' => $extra['parte_detalle_id'],
                    'clave' => $extra['clave'],
                ],
                ['valor' => $extra['valor']]
            );
        }

        return response()->json(['message' => 'Extras guardados correctamente']);
    }

  
}
