<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
        <div class="ms-auto">
        </div>
    </div>
    <!--end breadcrumb-->
    <div class="container">
        <div class="main-body">
            <div class="row">
                <div class="col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-column align-items-center text-center">
                                <img src="images/avatars/user.png" alt="Admin" class="rounded-circle p-1 bg-primary"
                                    width="90">
                                <div class="mt-3">
                                    <h4>{{ Auth::User()->name }}</h4>
                                    <p class="text-secondary mb-1">
                                        Personal de Peaje <br>
                                        @if ($datos['estadoTuno'] == 0)
                                            <strong
                                                style="color:rgb(228, 7, 7)
                                            ">
                                                Turno no iniciado</strong>
                                        @else
                                            <strong
                                                style="color:rgb(13, 153, 3)
                                            ">
                                                Turno iniciado: {{ $datos['dataTuno']['created_at'] }} <br>
                                                Carril: {{ $datos['dataTuno']['t_carril'] }}</strong>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <hr class="my-4" />
                            <div class="input-group mb-3">
                                @if ($datos['estadoTuno'] == 0)
                                    <select class="form-select" id="turno_carril" aria-label="">
                                        <option disabled style="background-color: rgba(255, 0, 0, 0.615)" selected
                                            value="0">
                                            Peaje</option>
                                        @foreach (json_decode(env('ENT_PEAJE')) as $p)
                                            <option value="{{ $p }}">{{ $p }}</option>
                                        @endforeach

                                    </select>
                                @endif
                            </div>
                        </div>
                        @if ($datos['estadoTuno'] == 0)
                            <button class="btn btn-block btn-success" onclick="inicioTurno()">Iniciar Turno</button>
                        @else
                            <button class="btn btn-block btn-danger" onclick="cierreTurno()">Cerrar Turno </button>
                        @endif
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="d-flex align-items-center mb-3">Total Emiciones</h5>
                                    <p> Vehiculos: {{ $datos['Tv'] }}, Monto Bs.- {{ $datos['Bv'] }}
                                    </p>
                                    <div class="progress mb-3" style="height: 5px">
                                        <div class="progress-bar bg-primary" role="progressbar"
                                            style="width: {{ $datos['EST']['v_est'] }}%" aria-valuenow="80"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <p>Moto: {{ $datos['Tm'] }}, Monto Bs.- {{ $datos['Bm'] }}</p>
                                    <div class="progress mb-3" style="height: 5px">
                                        <div class="progress-bar bg-danger" role="progressbar"
                                            style="width: {{ $datos['EST']['m_est'] }}%" aria-valuenow="72"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-xl-12 mx-auto">
                            <div class="card">
                                <div class="card-body table-responsive-lg">
                                    <h6 class="mb-0 text-uppercase">Detalle Apertura y Cierre de turno.</h6>

                                    <table class="table mb-0 " id="example4" width="100%">
                                        <thead class="table-dark">
                                            <tr>
                                                <th scope="col">COD</th>
                                                <th scope="col">CARRIL</th>
                                                <th scope="col">INICIO</th>
                                                <th scope="col">CIERRE</th>
                                                <th scope="col">FACTURA</th>
                                                <th scope="col">DETALLE</th>
                                                <th scope="col">TOTAL</th>
                                                <th scope="col"></th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    showData2 = (tbody, table) => {
        $(tbody).on("click", "button.editar", function() {
            data = table.row($(this).parents("tr")).data();
            listaTurnos(data)
        })
    }
</script>
<script>
    table = $('#example4').DataTable({
        ajax: "turno/listaTurnos",
        lengthChange: true,
        dom: 'lBfrtip',
        order: [
            [0, 'desc']
        ],
        buttons: [{
                extend: 'excelHtml5',
                text: `<i class="bx bx-file"></i>`,
                titleAttr: 'Exportar a Excel',
                className: 'btn-dark btn-sm',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4]
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class=" bx bxs-file-pdf"></i> ',
                titleAttr: 'Exportar a PDF',
                className: 'btn-dark btn-sm',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4]
                }
            },
            {
                extend: 'print',
                text: '<i class="bx bx-printer"></i>',
                titleAttr: 'Imprimir',
                className: 'btn-dark btn-sm',
                exportOptions: {
                    columns: [0, 1, 2, 3, 4]
                }
            },
        ],
        language: idioma_espanol,
        columns: [{
                "render": function(data, type, full, meta) {
                    return codTurno = 'T-' + full.id
                },
            },
            {
                data: 't_carril',
            },
            {
                data: 'HORA'
            },
            {
                data: 'HORA_2'
            },

            {
                "render": function(data, type, full, meta) {
                    return ttbody =
                        'F/I:' + full.fac_i + '<br/> ' +
                        'F/F: ' + full.fac_f
                }
            },
            {
                "render": function(data, type, full, meta) {
                    return ttbody =
                        'VEHICULOS:' + full.vehiculo + '<br/> ' +
                        'MOTOS: ' + full.moto + '<br/> '+
                        'SINDICATO: ' + full.sind + '<br/> '
                }
            },
            {
                "render": function(data, type, full, meta) {
                    return ttbody =
                        'Total BS.- ' + full.t_Total + '<br/> '
                }
            },
            {
                "title": "RE.IMP.",
                "render": function(data, type, full, meta) {
                    if (full.RI == 'noData') {
                        return ttbody = '0'
                    }
                    return ttbody =
                        'RP: ' + full.RI
                }
            },
            {
                "title": "",

                "render": function(data, type, full, meta) {
                    if (full.t_estado == true || full.t_estado == 1) {
                        return h = 'Iniciado'
                    } else {
                        return h =
                            `<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                            <button type="button" class="editar btn btn-dark"><i class="bx bx-edit"></i>
                                            </button>
                            </div>`
                    }
                },
            }
        ]
    });
    table.buttons().container()
        .appendTo('#example4_wrapper .col-md-6:eq(0)');
    showData2("#example4", table);

    function cierreTurno() {
        // carril = document.querySelector('#turno_carril')
        // if (carril.value == 0) {
        //     notif(4, "Seleccione Carril !")
        //     return
        // }
        fetch('turno/cierreTurno/')
            .then((response) => response.json())
            .then((data) => {
                console.log(data);
                if (data.estado == 200) {
                    notif(3, 'Tuno Cerrado');
                    menuInicio('turno');
                } else {
                    notif(data.cod, "Error!," + data.mesage);
                }
            })
            .catch((error) => console.error(error))
    }

    function inicioTurno(param) {
        carril = document.querySelector('#turno_carril')
        if (carril.value == 0) {
            notif(4, "Seleccione Carril !")
            return
        }
        fetch('turno/inicioTurno/?carril=' + carril.value)
            .then((response) => response.json())
            .then((data) => {
                console.log(data);
                if (data.estado == 200) {
                    notif(3, 'Turno Iniciado');
                    menuInicio('turno');
                } else {
                    notif(data.cod, "Error!," + data.mesage);
                }
            })
            .catch((error) => console.error(error))
    }
</script>
<div id="contINformeUsu" class="" hidden>

</div>
<br>
<script>
    function listaTurnos(data) {
        fetch('turno/repor_1/' + data.id)
            .then((response) => response.text())
            .then((data) => showPDF(data))
            .catch((error) => console.log(error))


        // $('#contINformeUsu').html(' Sin datos, Contactese con el Administrador del sistema.');
        // nombre = $('.nombreUsuario').html() ?? '*****';
        // html = `
        // <p style="font-size: 11px">
        //   Fecha: ${data.HORA} <br> 
        //   ----------------------- <br>   
        //   - Primer Numero de Factura: <br> ======> ${data.t_idFacturaIncio} <br>    
        //   - Ultimo Numero de Factura: <br>  ======>  ${data.t_idFinal} <br>    
        //   ----------------------- <br>   

        //   - Total Vehiculos: <br> ======> # ${data.t_data_1.vehiculo} <br>    
        //   - Total Motos: <br>  ======> # ${data.t_data_1.moto} <br>    
        //   ----------------------- <br>   

        //   - Total en Bolivianos.-: <br> ======> BS.- ${data.t_Total}  <br>
        //   <br><br><br><br>
        //   ------------------------ <br>   
        //   - Usuario ${nombre} <br>    
        // </p>
        // `
        // $('#contINformeUsu').html(html);
        // var ficha = document.getElementById('contINformeUsu');
        // var ventimp = window.open(' ', 'popimpr');
        // ventimp.document.write(ficha.innerHTML);
        // ventimp.document.close();
        // ventimp.print();
        // ventimp.close();

    }
    showPDF = (pdf) => {
        try {
            const byteCharacters = atob(pdf);
            const byteNumbers = new Array(byteCharacters.length);
            for (let i = 0; i < byteCharacters.length; i++) {
                byteNumbers[i] = byteCharacters.charCodeAt(i);
            }
            const byteArray = new Uint8Array(byteNumbers);
            const facturaBlob = new Blob([byteArray], {
                type: 'application/pdf'
            });
            const printDocument = (doc) => {
                const blobURL = URL.createObjectURL(doc);
                const iframe = document.createElement('iframe');
                iframe.style.display = 'none';
                iframe.src = `${blobURL}`;
                // Agrega el iframe a la página actual
                document.body.appendChild(iframe);
                // Espera a que el iframe se cargue completamente antes de llamar a window.print()
                iframe.addEventListener('load', () => {
                    iframe.contentWindow?.focus();
                    iframe.contentWindow?.print();
                });
            };
            printDocument(facturaBlob);
        } catch (error) {
            // histFact(data.idFactura, data.nrofactura, tipo)
            notif(4, 'Error de visualización')
        }
    }
</script>
