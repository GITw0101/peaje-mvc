<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

</head>

<style>
    table {
        width: 100%;
    }

    .tabladatos thead {
        background-color: rgb(10, 13, 27);
        color: white;

    }
</style>

<body>
    <table>
        <tr>
            <td>
                <p>
                    <img src="{{ $img }}" alt="" width="150px" height="120px">
                </p>
            </td>
            <td style="text-align:right">
                <div class="col company-details">
                    <div>{{ env('ENT_INF_DIR') }}</div>
                    <div>Telf:{{ env('ENT_INF_TEL') }}</div>
                    <div>{{ env('ENT_INF_CIUDAD') }} - Bolivia</div>
                </div>
            </td>
        </tr>
    </table>
    <div>
        <p>
            <strong>INFORME RECAUDACION - PEAJE</strong><br>
            {{ Auth::user()->name }} <br>
            FECHA: {{ $fecha }}
        </p>
    </div>
    <hr>
    @foreach ($carriles as $c)
        <?php $TA = 0;
        $TM = 0; ?>
        <h4>{{ $c == null ? '---' : $c }}</h4>
        <table class="tabladatos">
            <thead>
                <tr>
                    <th class="text-left" rowspan="2" colspan="2">T. I/C </th>
                    <th class="text-left" rowspan="2">F: I/F</th>
                    <th class="text-left" rowspan="2">Nombre Operador</th>
                    <th class="text-right" colspan="2"> Moto ({{ env('ENT_COSTO_MOTO') }} Bs.-)</th>
                    <th class="text-right" colspan="2"> Auto ({{ env('ENT_COSTO_AUTO') }} Bs.-)</th>
                    <th class="text-right" rowspan="2">Total </th>
                </tr>
                <tr>
                    <th class="text-right" style="font-size: 12px">Cant.</th>
                    <th class="text-right" style="font-size: 12px">Bs.-</th>
                    <th class="text-right" style="font-size: 12px">Cant.</th>
                    <th class="text-right" style="font-size: 12px">Bs.-</th>
                </tr>
            </thead>
            <tbody style="border-color: black">
                @foreach ($turnos as $u)
                    @if ($u->t_carril == $c)
                        <?php
                        $TA = $TA + $u->data['vehiculo'];
                        $TM = $TM + $u->data['moto'];
                        ?>
                        <tr>
                            <td class="text-left" style="font-size: 10px">{{ $u->hora1 }}</td>
                            <td class="text-left" style="font-size: 10px">{{ $u->hora2 }}</td>
                            <td style="font-size: 8px">
                                <strong style="font-size: 9px">{{ $u->dato_1['num'] }}</strong> -
                                {{ $u->dato_1['fecha'] }}
                                <br>
                                <strong style="font-size: 9px"> {{ $u->dato_2['num'] }}</strong> -
                                {{ $u->dato_1['fecha'] }}
                            </td>
                            <td class="text-left">{{ $u->name }}</td>
                            <td class="text-center">{{ $u->data['moto'] }}</td>
                            <td class="text-center">Bs.- {{ $u->data['moto'] * env('ENT_COSTO_MOTO') }}</td>
                            <td class="text-center">{{ $u->data['vehiculo'] }}</td>
                            <td class="text-center">Bs.- {{ $u->data['vehiculo'] * env('ENT_COSTO_AUTO') }}</td>
                            <td class="total">Bs.- {{ $u->t_Total }}</td>
                        </tr>
                    @endif
                @endforeach


            </tbody>
            <tfoot style="background-color: rgb(213, 208, 208)">
                <tr>
                    <td colspan="4" style="text-align: right">TOTALES:</td>
                    <td>{{ $TM }}</td>
                    <td>Bs.-{{ $TM * env('ENT_COSTO_MOTO') }}</td>
                    <td>{{ $TA }}</td>
                    <td>Bs.-{{ $TA * env('ENT_COSTO_AUTO') }}</td>
                    <td>Bs.- {{ $TM * env('ENT_COSTO_MOTO') + $TA * env('ENT_COSTO_AUTO') }}</td>
                </tr>
            </tfoot>

        </table>
    @endforeach
    <hr>
    <p style="text-align:right">
        <strong>TOTAL RECAUDADO</strong><br>
        Autos: Bs.- {{ $ta }} <br>
        Motos: Bs.- {{ $tm }} <br>
        ---------------------- <br>
        TOTAL Bs.- {{ $tt }}
    </p>
</body>

</html>
