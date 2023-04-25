<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body {
            width: 290px;
            /* to centre page on screen*/
            margin-left: auto;
            margin-right: auto;
            border: 1px solid red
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
    </style>

</head>

<body>
    <p class="text">
        <strong>NAABOL </strong><br>
        <strong class="head"> AEROPUERTO INTERNACIONAL "VIRU VIRU" </strong> <br>
        <strong class="head"> DETALLE CIERRE DE TURNO </strong> <br>
        Usuario: {{$user}} <br>
        Fecha: {{$fecha}} <br>
        Peaje:  <br>
        <strong> {{$peaje}}</strong> <br>
    </p>
    <hr>
    <p class="text body-text">
    <div class="detalle">
        - AUTOS: <br>
        * Total Facturas: {{$ta}}<br>
        * Total Bs.- {{$ta * env('ENT_COSTO_AUTO')}}<br>
        <br>
        - MOTOS: <br>
        * Total Facturas: {{$tm}}<br>
        * Total Bs.- {{$tm * env('ENT_COSTO_MOTO')}}<br>
        TOTAL RECAUDADO: {{($ta * env('ENT_COSTO_AUTO'))+($tm * env('ENT_COSTO_MOTO'))}}<br>
    </div>
    </p>
    <hr>
    <p class="detalle">
        <strong>DETALLE CIERRE</strong> <br>
        # de Factura Inicial: {{$fi}}<br>
        # de Factura Final : {{$ff}}<br>
        Total Facutas Emitidas:
        <hr>
    </p>
</body>

</html>
