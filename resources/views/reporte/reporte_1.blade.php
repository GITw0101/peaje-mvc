<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        .doc_head {
            width: 100%;
        }

        .head_text {
            text-align: right;
        }

        .imagenhead {
            text-align: left;
        }

        .parrafo_1 {
            font-size: 10px;
        }

        #cont_tableHead2 td {
            background-color: red
        }

        .datos_1 tr td {
            font-size: 10px;
            border: 1px solid black;
            padding: 1px;
            font-family: Arial, Helvetica, sans-serif
        }

        .datos_1 tr:nth-child(even) {
            background-color: #79797a6c;
            /* Color de fondo para las filas pares */
        }

        .datos_1 tr:nth-child(odd) {
            background-color: #ffffff;
            /* Color de fondo para las filas impares */
        }

        .datos_cabezera tr th {
            border: 1px solid rgb(3, 3, 55);
            padding: 1px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: white;
            background-color: rgba(0, 0, 0, 0.664)
        }
    </style>
</head>

<body>
    <table class="doc_head">
        <tr>
            <td class="imagenhead">
                <img src="{{ $img }}" alt="">
            </td>
            <td class="head_text">
                <p class="parrafo_1">
                    Calle Reyes Ortiz # 74 Edificio:Fedepetrol
                    Telf:231-9686 <br>
                    LA PAZ - Bolivia <br>
                </p>
            </td>
        </tr>
    </table>
    <table class="doc_head">
        <tr>
            <td class="texto_1">
                <p>
                    {{ env('ENT_NOM_AERO') }} <br>
                    <strong style="font-size:12px ">REPORTE RECAUDACION - PEAJE <br>
                        De: {{ $fechaParametros }}
                    </strong>
                </p>
            </td>
            <td>
                <p class="parrafo_1">
                    Usuario: {{ Auth::user()->name }} <br>
                    Fecha: {{ $fecha }}<br>
                </p>
            </td>
        </tr>
    </table>
    <table style="width: 100%;border-collapse:collapse">
        <thead class="datos_cabezera">
            <tr class="cont_tableHead1">
                <th colspan="3"></th>
                <th colspan="2">MOTOS - Bs.- {{ env('ENT_COSTO_MOTO') }}</th>
                <th colspan="2">AUTOS - Bs.- {{ env('ENT_COSTO_AUTO') }}</th>
                <th colspan="2">SINDICATO - Bs.- {{ env('ENT_COSTO_SIND') }}</th>

            </tr>
            <tr>
                <th>CARRIL</th>
                <th>FECHA</th>
                <th>USUARIO</th>
                <th>CANTIDAD</th>
                <th>EFECTIVO</th>
                <th>CANTIDAD</th>
                <th>EFECTIVO</th>
                <th>CANTIDAD</th>
                <th>EFECTIVO</th>
            </tr>
        </thead>
        <tbody class="datos_1">
            <?php
            $ta1 = 0;
            $ta2 = 0;
            $tm1 = 0;
            $tm2 = 0;
            $ts1 = 0;
            $ts2 = 0;
            $usu = null;
            ?>

            @foreach ($Turnos as $t)
                @if ($usu != $t->ca_idUsu)
                    @if (!is_null($usu))
                        <tr style="background-color: black;color:white">
                            <td colspan="3">TOTAL BS.- </td>
                            <td>{{ $tm1 }}</td>
                            <td>Bs.- {{ $tm2 }}</td>
                            <td>{{ $ta1 }}</td>
                            <td>Bs.- {{ $ta2 }}</td>
                            <td>{{ $ts1 }}</td>
                            <td>Bs.- {{ $ts2 }}</td>
                        </tr>
                    @endif
                    <?php
                    $ta1 = 0;
                    $ta2 = 0;
                    $tm1 = 0;
                    $tm2 = 0;
                    $ts1 = 0;
                    $ts2 = 0;
                    $usu = $t->ca_idUsu;
                    ?>
                @endif
                <tr>
                    <td>{{ $t->t_carril }}</td>
                    <td>{{ $t->fecha_1 }}</td>
                    <td>{{ $t->name }}</td>
                    <td>{{ $t->motoCant }}</td>
                    <td>Bs.- {{ $t->motoTotal }}</td>
                    <td>{{ $t->autoCant }}</td>
                    <td>Bs.- {{ $t->autoTotal }}</td>
                    <td>{{ $t->sindCant }}</td>
                    <td>Bs.- {{ $t->sindTotal }}</td>
                </tr>

                <?php
                $ta1 += intval($t->autoCant);
                $ta2 += intval($t->autoTotal);
                $tm1 += intval($t->motoCant);
                $tm2 += intval($t->motoTotal);
                $ts1 += intval($t->sindCant);
                $ts2 += intval($t->sindTotal);
                
                ?>
            @endforeach
            @if (!is_null($usu))
                <tr style="background-color: black;color:white">
                    <td colspan="3">TOTAL BS.- </td>
                    <td>{{ $tm1 }}</td>
                    <td>Bs.- {{ $tm2 }}</td>
                    <td>{{ $ta1 }}</td>
                    <td>Bs.- {{ $ta2 }}</td>
                    <td>{{ $ts1 }}</td>
                    <td>Bs.- {{ $ts2 }}</td>
                </tr>
            @endif
        </tbody>
        <hr>
        <tfoot class="datos_1">
            <tr style="background-color: black;color:white">
                <td colspan="3" >RECAUDACIÓN TOTAL: </td>
                <td>{{ $TM_1 }}</td>
                <td>Bs.- {{ $TM_2 }}</td>
                <td>{{ $TA_1 }}</td>
                <td>Bs.- {{ $TA_2 }}</td>
                <td>{{ $TS_1 }}</td>
                <td>Bs.- {{ $TS_2 }}</td>
            </tr>
        </tfoot>
    </table>

</body>

</html>
