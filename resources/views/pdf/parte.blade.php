<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Parte</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h3 {
            font-size: 14pt;
            margin-top: 20px;
            color: #333;
            text-align: center;
        }


        /* ======= HEADER ======= */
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

        /* ======= TABLAS DE DATOS ======= */
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
            font-size: 11pt;
        }

        table.data-table th,
        table.data-table td {
            text-align: center;
            padding: 6px;
            font-size: 10pt;
            border: 1px solid #000000;
        }

        table.data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table.data-table tr:hover {
            background-color: #f1f1f1;
        }

        h2 {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            margin: 15px 0;
        }

        h3 {
            font-size: 14pt;
            margin-top: 20px;
            color: #333;
        }

        h4 {
            font-size: 12pt;
            margin-top: 15px;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 3cm;
        }

        .footer-table td {
            border: none;
            vertical-align: bottom;
            padding: 0;
        }

        .footer-left {
            width: 12%;
        }

        .footer-center {
            width: 86%;
            text-align: center;
        }

        .footer-left p {
            font-size: 12pt;
        }

        .footer-center p {
            margin: 5px 0;
            font-size: 12pt;
        }

        .footer-center p {
            font-size: 10pt;
        }

        .footer-right {
            width: 2%;
            text-align: right;
        }

        .footer-right img {
            width: 120px;
            height: auto;
        }

        .firma-interna {
            width: 80%;
            margin: 0 auto;
            text-align: center;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td class="header-left">
                <p>COMANDO GENERAL DEL EJÉRCITO</p>
                <p>{{ $titulo }}</p>
                <p style="text-decoration: underline;">BOLIVIA</p>

            </td>
            <td class="header-right">
                <img src="{{ public_path('logopdf.png') }}" alt="Logo CGE">
            </td>
        </tr>
    </table>


    <h2 style="text-decoration: underline;">PARTE DIARIO DEL {{ $titulo }}</h2>

    @foreach ($resultado['tablas'] as $tabla)
        <h4>{{ $tabla['subtitulo'] }}</h4>
        <table class="data-table">
            <thead>
                <tr>
                    <th>DETALLE</th>
                    @foreach (array_keys($tabla['datos'][0]) as $col)
                        @if ($col !== 'detalle')
                            <th>{{ $col }}</th>
                        @endif
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($tabla['datos'] as $fila)
                    <tr>

                        <td>{{ $fila['detalle'] }}</td>
                        @foreach ($fila as $key => $val)
                            @if ($key !== 'detalle')
                                <td>{{ $val }}</td>
                            @endif
                        @endforeach

                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    <p style="text-align:right; margin:0;">
        La Paz, {{ \Carbon\Carbon::now('America/La_Paz')->locale('es')->translatedFormat('j \d\e F \d\e Y') }}
    </p>


    <h3>DEMOSTRACIÓN</h3>

    @foreach ($resultado['detalles_personal'] as $bloque)

        <h4 style="margin:10px 0 6px 0;">
            {{ $bloque['seccion']['nombre'] ?? '' }}
        </h4>

        @foreach ($bloque['estados'] as $estado)
            <h5 style="margin:6px 0 4px 0;">{{ $estado['estado'] }}</h5>

            <table style="width:100%; border-collapse:collapse; margin-bottom:8px;">
                <tbody style="font-size: 10pt">
                    @foreach ($estado['personas'] as $index => $p)
                        <tr>
                            <td style="width:55%; text-align:left; padding:4px; border:none;">
                                {{ $index + 1 }}. {{ $p['nombre_completo'] }}
                            </td>

                            <td style="width:45%; text-align:right; padding:4px; border:none;">
                                @php
                                    // Función local para formatear a 22-OCT-25 (abreviatura en español)
                                    $formatearFechaCorta = function ($fecha) {
                                        if (empty($fecha)) {
                                            return '';
                                        }
                                        try {
                                            $dt = \Carbon\Carbon::parse($fecha);
                                            $meses = [
                                                1 => 'ENE',
                                                'FEB',
                                                'MAR',
                                                'ABR',
                                                'MAY',
                                                'JUN',
                                                'JUL',
                                                'AGO',
                                                'SEP',
                                                'OCT',
                                                'NOV',
                                                'DIC',
                                            ];
                                            $dia = $dt->format('d');
                                            $mes = $meses[(int) $dt->format('n')];
                                            $anio = $dt->format('y');
                                            return "{$dia}-{$mes}-{$anio}";
                                        } catch (\Throwable $e) {
                                            return '';
                                        }
                                    };

                                    $fechas = [];
                                    if (!empty($p['fecha_inicio'])) {
                                        $fechas[] = 'DESDE: ' . $formatearFechaCorta($p['fecha_inicio']);
                                    }
                                    if (!empty($p['fecha_fin'])) {
                                        $fechas[] = 'HASTA: ' . $formatearFechaCorta($p['fecha_fin']);
                                    }
                                @endphp

                                @if (!empty($fechas))
                                    {{ implode(' | ', $fechas) }}
                                @endif
                            </td>


                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

    @endforeach
    <table class="footer-table" width="100%" style="border-collapse:collapse; margin-top:3cm;">
        <tr>
            <td class="footer-left">
            </td>
            <td class="footer-center">
                <div class="firma-interna">
                    <p>{{ $resultado['parte']['staff_general'] ?? 'NOMBRE DE COMANDANTE' }}</p>
                    <p><strong>COMANDANTE {{ $titulo }}</strong></p>
                </div>
            </td>
            <td class="footer-right" align="right" valign="bottom">
            </td>
        </tr>
        <tr>
            <td class="footer-left">
                <p>{{ $resultado['parte']['codigo'] ?? 'RUBRICA' }}</p>
            </td>
            <td class="footer-center">

            </td>
            <td class="footer-right" align="right" valign="bottom">
                {!! DNS2D::getBarcodeHTML($qr, 'QRCODE', 3, 3) !!}
            </td>
        </tr>
    </table>



</body>

</html>
