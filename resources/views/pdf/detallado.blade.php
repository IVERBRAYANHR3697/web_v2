<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Parte Detallado</title>
    <style>
        /* Fuente y tamaño general */
        body {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            margin: 0;
            padding: 0;
        }

        
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .header-table td {
            border: none;
            vertical-align: middle;
            padding: 0;
        }

        .header-left {
            text-align: left;
            width: 50%;
            font-size: 10pt;
        }

        .header-left p {
            margin: 2px 0;
            text-align: center;
            /* centra cada línea dentro de su celda */
            font-size: 10pt;
            font-weight: bold;
        }

        .header-right {
            text-align: right;
            width: 50%;
        }

        .header-right img {
            width: 60px;
            height: auto;
        }

        /* Encabezado principal */
        .encabezado-principal {
            text-align: center;
            margin-bottom: 20px;
        }
        .encabezado-principal h1 {
            margin: 0 0 6px 0;
            font-size: 12pt;
            font-weight:normal;
        }
        .encabezado-principal p {
            margin: 2px 0;
        }

        /* Título de cada estado */
        .estado h2 {
            font-family: Arial, sans-serif;
            font-size: 12pt;
            font-weight: bold;
            margin: 12px 0 6px 0;
        }

        /* Tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 12pt;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 4px 6px;
            text-align: left;
        }
        th {
            background-color: #f3f3f3;
            font-weight: bold;
        }

        .estado {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td class="header-left">
                <p>COMANDO GENERAL DEL EJÉRCITO</p>
                <p>{{ $departamentoName }}</p>
                <p style="text-decoration: underline;">BOLIVIA</p>
            </td>
            <td class="header-right">
                
            </td>
        </tr>
    </table>

    {{-- Encabezado centrado --}}
    <div class="encabezado-principal">
        <h1>{{ $tituloGeneral ?? 'Parte Detallado' }}</h1>
        <p style="text-decoration: underline;"><strong>PARTE DETALLADO DEL {{ $departamentoName }} </strong></p>

    </div>
    @php $letter = 'A'; @endphp
    @foreach($grouped as $estado)
        <div class="estado">
            <h2>{{ $letter }}. {{ strtoupper($estado['estado']) }}</h2>
            <table>
                <thead>
                    <tr>
                        <th>FECHA</th>
                        <th>UNIDAD MILITAR</th>
                        <th>GRADO</th>
                        <th>NOMBRES Y APELLIDOS</th>

                        @php
                            $allKeys = collect($estado['staff'])
                                ->pluck('extras')
                                ->flatten(1)
                                ->pluck('clave')
                                ->unique();
                        @endphp
                        @foreach($allKeys as $clave)
                            <th>{{ ucfirst($clave) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($estado['staff'] as $s)
                        <tr>
                            <td>{{ $parte->date->format('d/m/Y') }}</td>
                            <td>{{ $s['departamento'] }}</td>
                            <td>{{ $s['grade'] }}</td>
                            <td>{{ $s['name'] }} {{ $s['pat_surname'] }} {{ $s['mat_surname'] }}</td>
                            @foreach($allKeys as $clave)
                                @php
                                    $valor = collect($s['extras'])
                                        ->firstWhere('clave', $clave)['valor'] ?? '';
                                @endphp
                                <td>{{ $valor }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @php $letter++ @endphp
    @endforeach

</body>
</html>
