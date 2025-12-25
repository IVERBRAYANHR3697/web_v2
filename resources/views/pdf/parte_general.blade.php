<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Parte General</title>
    <style>
        #doc-title {
            page-break-inside: avoid;
            margin: 12px 0 8px;
            display: block;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 40px;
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
            font-size: 9pt;
            width: 70%;
        }

        .header-left p {
            margin: 0;
            text-align: center;
            font-size: 9pt;
            font-weight: bold;
        }

        .header-right {
            text-align: right;
            width: 30%;
        }

        .header-right img {
            width: 60px;
            height: auto;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
            font-size: 11pt;
        }

        table.data-table th,
        table.data-table td {
            padding: 6px;
            border: 1px solid #000000;
            text-align: center;
        }

        table.data-table th {
            background-color: #eee;
        }

        h2 {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            margin: 15px 0;
        }

        h3 {
            font-size: 14pt;
            text-align: center;
            margin-top: 20px;
            color: #333;
        }

        h4 {
            font-size: 12pt;
            margin-top: 15px;
        }

        .departamento {
            margin-top: 8px;
            font-weight: bold;
            text-decoration: underline;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5cm;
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
                <p>COMANDO DE INFORMACIÓN Y CIBERESPACIO DEL EJÉRCITO</p>
                <p style="text-decoration: underline;">BOLIVIA</p>

            </td>
            <td class="header-right">
                <img src="{{ public_path('logopdf.png') }}" alt="Logo CGE">
            </td>
        </tr>
    </table>

    @once
        <h2 id="doc-title" style="text-decoration: underline;">{{ $cfg_titulo }}</h2>
    @endonce

    @foreach ($resultado['tablas'] as $indice => $tabla)
        {{-- <h4>{{ $tabla['subtitulo'] }}</h4> --}}
        <table class="data-table">
            <thead>
                <tr>
                    <th>DETALLE</th>
                    @foreach ($categorias as $c)
                        <th>{{ $c }}</th>
                    @endforeach
                    <th>TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tabla['datos'] as $fila)
                    <tr>
                        <td>{{ $fila['detalle'] }}</td>
                        @foreach ($categorias as $c)
                            <td>{{ $fila[$c] }}</td>
                        @endforeach
                        <td>{{ $fila['TOTAL'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach
    <h3>DEMOSTRACIÓN</h3>

    @php
        $formatearFechaCorta = function ($fecha) {
            if (empty($fecha)) {
                return '';
            }
            try {
                $dt = \Carbon\Carbon::parse($fecha);
                $meses = [1 => 'ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];
                $dia = $dt->format('d');
                $mes = $meses[(int) $dt->format('n')];
                $anio = $dt->format('y');
                return "{$dia}-{$mes}-{$anio}";
            } catch (\Throwable $e) {
                return '';
            }
        };
    @endphp

    @foreach ($resultado['detalles_personal'] as $bloque)
        <h4 style="margin:10px 0 6px 0;">{{ $bloque['estado'] ?? 'SIN ESTADO' }}</h4>

        @foreach ($bloque['departamentos'] as $departamento => $personas)
            <h5 style="margin:6px 0 4px 0;">{{ $departamento }}</h5>

            <table style="width:100%; border-collapse:collapse; margin-bottom:8px;">
                <tbody style="font-size: 10pt">
                    @foreach ($personas as $index => $p)
                        @php
                            $fechas = [];
                            if (!empty($p['fecha_inicio'])) {
                                $fechas[] = 'DESDE: ' . $formatearFechaCorta($p['fecha_inicio']);
                            }
                            if (!empty($p['fecha_fin'])) {
                                $fechas[] = 'HASTA: ' . $formatearFechaCorta($p['fecha_fin']);
                            }
                        @endphp
                        <tr>
                            <td style="width:50%; text-align:left; padding:4px; border:none;">
                                {{ $index + 1 }}. {{ $p['nombre_completo'] }}
                            </td>
                            <td style="width:50%; text-align:right; padding:4px; border:none;">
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



    <table class="footer-table" width="100%" style="border-collapse:collapse; margin-top:5cm;">
        <tr>
            <td class="footer-left">

            </td>
            <td class="footer-center">
                <div class="firma-interna">
                    <p>{{ $cfg_comandante }}</p>
                    <p><strong>{{ $cfg_pie }}</strong></p>
                </div>
            </td>
            <td class="footer-right" align="right" valign="bottom">
            </td>
        </tr>
        <tr>
            <td class="footer-left"></td>
            <td class="footer-center">
            </td>
            <td class="footer-right" align="right" valign="bottom">
                {!! DNS2D::getBarcodeHTML($qr, 'QRCODE', 3, 3) !!}
            </td>
        </tr>
    </table>

</body>

</html>
