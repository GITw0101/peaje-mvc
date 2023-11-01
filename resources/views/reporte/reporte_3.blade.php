<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>NAABOL</title>
    <style>
        body {
            /* width: 0px; */
            /* to centre page on screen*/
            margin-left: auto;
            margin-right: auto;
            /* border: 1px solid red */
        }

        .detalle {
            text-align: left;
            padding-left: 20px;
            font-size: 16px;
        }

        .text {
            text-align: center;
        }

        .body-text {
            margin-right: 10px;
        }

        .head {
            font-size: 18px;
        }

        @page {
            margin-left: 0cm;
            margin-right: 0;
        }       
    </style>

</head>

<body>
    <p class="text">
        <strong class="head">NAABOL </strong><br>
        <strong class=""> AEROPUERTO <br> "{{ env('ENT_NOM_AERO') }}" </strong> <br><br>
        <strong class=""> DETALLE CIERRE DE TURNO </strong> <br>
        Usuario: {{ $user }} <br>
        Fecha: {{ $fecha }} <br>
        Carril:
        <strong> {{ $cr }}</strong> <br>
    </p>
    <hr>
    <p class="text body-text">
    <div class="detalle">
        - AUTOS: <br>
        * Total Facturas: {{ $ta }}<br>
        * Total Bs.- {{ $ta * env('ENT_COSTO_AUTO') }}<br>
        <br>
        - MOTOS: <br>
        * Total Facturas: {{ $tm }}<br>
        * Total Bs.- {{ $tm * env('ENT_COSTO_MOTO') }}<br>
        <br>
        -SINDICATO: <br>
        * Total Facturas: {{ $ts }}<br>
        * Total Bs.- {{ $ts * env('ENT_COSTO_SIND') }}<br>

        TOTAL RECAUDADO: {{ ($ta * env('ENT_COSTO_AUTO')) + ($tm * env('ENT_COSTO_MOTO'))+($ts*env('ENT_COSTO_SIND')) }}<br>
    </div>
    </p>
    <hr>
    <p class="detalle">
        <strong>DETALLE CIERRE</strong> <br>
        # de Factura Inicial: {{ $fi }}<br>
        # de Factura Final : {{ $ff }}<br>
        Total Facutas Emitidas:{{ $ta + $tm }}
        <hr>
    </p>
    <p class="detalle">
        <strong>Observación: </strong> <br>
        # de Factura Reimpresas: {{ $RI }}<br>
        Listado : <br>
        @if ($LRI != "noData")
            @foreach ($LRI as $l)
                - {{ $l->fc_numFac }} {{$l->tipoFac}} {{ $l->hora }} <br>
            @endforeach
        @endif
        <hr>
    </p>
</body>

</html>
