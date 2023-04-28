<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body {
            margin-top: 20px;
            background-color: #f7f7ff;
        }

        #invoice {
            padding: 0px;
        }

        .invoice {
            position: relative;
            background-color: #FFF;
            min-height: 680px;
            padding: 15px
        }

        .invoice header {
            padding: 10px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid #0d6efd
        }

        .invoice .company-details {
            text-align: right
        }

        .invoice .company-details .name {
            margin-top: 0;
            margin-bottom: 0
        }

        .invoice .contacts {
            margin-bottom: 20px
        }

        .invoice .invoice-to {
            text-align: left
        }

        .invoice .invoice-to .to {
            margin-top: 0;
            margin-bottom: 0
        }

        .invoice .invoice-details {
            text-align: right
        }

        .invoice .invoice-details .invoice-id {
            margin-top: 0;
            color: #0d6efd
        }

        .invoice main {
            padding-bottom: 50px
        }

        .invoice main .thanks {
            margin-top: -100px;
            font-size: 2em;
            margin-bottom: 50px
        }

        .invoice main .notices {
            padding-left: 6px;
            border-left: 6px solid #0d6efd;
            background: #e7f2ff;
            padding: 10px;
        }

        .invoice main .notices .notice {
            font-size: 1.2em
        }

        .invoice table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 20px
        }

        .invoice table td,
        .invoice table th {
            color: white;
            padding: 15px;
            background: rgb(15, 36, 62);
            border-bottom: 1px solid #fff
        }

        .invoice table th {
            white-space: nowrap;
            font-weight: 400;
            font-size: 16px
        }

        .invoice table td h3 {
            margin: 0;
            font-weight: 400;
            color: #0d6efd;
            font-size: 1em
        }

        .invoice table .qty,
        .invoice table .total,
        .invoice table .unit {
            text-align: right;
            font-size: 1em
        }

        .invoice table .no {
            color: #fff;
            font-size: 1em;
            background: #0d6efd
        }

        .invoice table .unit {
            background: #ddd
        }

        .invoice table .total {
            background: #4b4e52;
            color: #fff
        }

        .invoice table tbody tr:last-child td {
            border: none
        }

        .invoice table tfoot td {
            background: 0 0;
            border-bottom: none;
            white-space: nowrap;
            text-align: right;
            padding: 10px 20px;
            font-size: 1em;
            border-top: 1px solid #aaa
        }

        .invoice table tfoot tr:first-child td {
            border-top: none
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #2f1313;
            background-clip: border-box;
            border: 0px solid rgba(0, 0, 0, 0);
            border-radius: .25rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 6px 0 rgb(218 218 253 / 65%), 0 2px 6px 0 rgb(206 206 238 / 54%);
        }

        .invoice table tfoot tr:last-child td {
            color: #000102;
            font-size: 1.4em;
            border-top: 1px solid #0d6efd
        }

        .invoice table tfoot tr td:first-child {
            border: none
        }

        .invoice footer {
            width: 100%;
            text-align: center;
            color: #777;
            border-top: 1px solid #aaa;
            padding: 0px 0
        }

        @media print {
            .invoice {
                font-size: 11px !important;
                overflow: hidden !important
            }

            .invoice footer {
                position: absolute;
                bottom: 10px;
                page-break-after: always
            }

            .invoice>div:last-child {
                page-break-before: always
            }
        }

        .invoice main .notices {
            padding-left: 6px;
            border-left: 6px solid #0d6efd;
            background: #e7f2ff;
            padding: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="card-body">
                <div id="invoice">
                    <div class="invoice overflow-auto">
                        <div style="min-width: 600px;">
                            <header>
                                <table>
                                    <tr>
                                        <td style="background-color: white">
                                            <p>
                                                <img src="{{ $img }}" alt="" width="150px"
                                                    height="120px">
                                            </p>
                                        </td>
                                        <td style="background-color: white; color:#000102">
                                            <div class="col company-details">
                                                <h2 class="name">
                                                    NAABOL
                                                </h2>
                                                <div>Calle Reyes Ortiz # 74 Edificio:Fedepetrol Piso 4</div>
                                                <div>Telf: 231-9686</div>
                                                <div>La Paz - Bolivia</div>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </header>
                        </div>
                        <div class="col invoice-to">
                            <h2 class="to">Informe de Recaudación:</h2>
                            <div class="address">Fecha: {{ $fecha }} </div>
                        </div>
                        <table style="width: 100%">
                            <thead >
                                <tr>
                                    <th class="text-left" rowspan="2">Hora <br> Cierre</th>
                                    <th class="text-left" rowspan="2">Nombre Operador</th>
                                    <th class="text-right" colspan="2"> Moto ({{ env('ENT_COSTO_MOTO') }} Bs.-)</th>
                                    <th class="text-right" colspan="2"> Auto ({{ env('ENT_COSTO_AUTO') }} Bs.-)</th>
                                    <th class="text-right" rowspan="2">Total </th>
                                </tr>
                                <tr>
                                    <th class="text-right" style="font-size: 12px">Cantidad</th>
                                    <th class="text-right" style="font-size: 12px">Bolivianos</th>
                                    <th class="text-right" style="font-size: 12px">Cantidad</th>
                                    <th class="text-right" style="font-size: 12px">Bolivianos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($turnos as $u)
                                    <tr style="border-top: 0px">
                                        <td class="text-left" style="font-size: 10px">{{ $u->hora }}</td>
                                        <td class="text-left">{{ $u->name }}</td>
                                        <td>
                                            # Fac. Ini. : <strong> {{ $u->dato_1['num'] }}</strong>
                                            <br>{{ $u->dato_1['fecha'] }}
                                            <hr>
                                            # Fac. Fin. : <strong> {{ $u->dato_2['num'] }}</strong>
                                            <br>{{ $u->dato_2['fecha'] }}
                                        </td>
                                        <td class="unit">
                                            Total Autos Bs.-
                                            <strong>{{ $u->data['vehiculo'] * env('ENT_COSTO_AUTO') }}</strong><br>
                                            Total Facturas: {{ $u->data['vehiculo'] }}
                                            <hr>
                                            Total Motos Bs.- <strong>
                                                {{ $u->data['moto'] * env('ENT_COSTO_MOTO') }}</strong><br>
                                            Total Facturas: {{ $u->data['moto'] }}
                                        </td>
                                        <td class="total">Bs.- {{ $u->t_Total }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2"></td>
                                    <td colspan="2">AUTO</td>
                                    <td>Bs.- {{ $ta }}</td>
                                </tr>
                                <tr>
                                    <td colspan="2"></td>
                                    <td colspan="2">MOTO</td>
                                    <td>Bs.- {{ $tm }}</td>
                                </tr>
                                <tr>
                                    <td colspan="2"></td>
                                    <td colspan="2">Total </td>
                                    <td>Bs.- {{ $tt }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
