<style>
    #WindowLoad {
        position: fixed;
        top: 0px;
        left: 0px;
        z-index: 3200;
        filter: alpha(opacity=65);
        -moz-opacity: 65;
        opacity: 0.65;
        background: #999;
    }
</style>
<div class="page-content">
    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">

        <div class="col">
            <div class="card radius-10 bg-gradient-moonlit">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-white">Total Bs.- {{ $data['total'] }}</h5>
                        <div class="ms-auto">
                            <i class='bx bxs-terminal fs-3 text-white'></i>
                        </div>
                    </div>
                    <div class="progress my-2 bg-white-transparent" style="height:4px;">
                        <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <p class="mb-0">Total recaudado.</p>
                        <p class="mb-0 ms-auto">+2.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-ohhappiness">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-white">Total Bs.-:{{ $data['auto'] }}</h5>
                        <div class="ms-auto">
                            <i class='bx bx-car fs-3 text-white'></i>
                        </div>
                    </div>
                    <div class="progress my-2 bg-white-transparent" style="height:4px;">
                        <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <p class="mb-0">Total Vehiculos</p>
                        <p class="mb-0 ms-auto">+1.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-ibiza">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-white">Total Bs.-:{{ $data['moto'] }}</h5>
                        <div class="ms-auto">
                            <i class='bx bx-cycling fs-3 text-white'></i>
                        </div>
                    </div>
                    <div class="progress my-2 bg-white-transparent" style="height:4px;">
                        <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <p class="mb-0">Total Moto</p>
                        <p class="mb-0 ms-auto">+5.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card radius-10 bg-gradient-deepblue">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0 text-white">Usuarios: </h5>
                        <div class="ms-auto">
                            <i class='bx bx-group fs-3 text-white'> </i>
                        </div>
                    </div>
                    <div class="progress my-2 bg-white-transparent" style="height:4px;">
                        <div class="progress-bar bg-white" role="progressbar" style="width: 55%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="d-flex align-items-center text-white">
                        <p class="mb-0">Usuarios registrados.</p>
                        <p class="mb-0 ms-auto">+4.2%<span><i class='bx bx-up-arrow-alt'></i></span></p>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!--end row-->
    <div class="row">

        <div class="col-12 col-lg-6 col-xl-4 d-flex">
            <div class="card radius-10 w-100">
                <div class="card-header border-bottom bg-transparent">
                    <div class="d-flex align-items-center">
                        <div>
                            <h5 class="mb-0">Personal Registrado</h5>
                        </div>
                        <div class="dropdown options ms-auto">
                            <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                <i class='bx bx-dots-horizontal-rounded'></i>
                            </div>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="javascript:;">Actualizar</a></li>
                                <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                                <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <ul class="list-group list-group-flush review-list">
                    @foreach ($data['users'] as $u)
                        <li class="list-group-item bg-transparent">
                            <div class="d-flex align-items-center">
                                <div class=" align-items-center" aling="rigth">
                                    <button class="btn btn-facebook right"
                                        onclick="selct_turnos({{ $u->id }})"><i
                                            class="bx bx-arrow-to-right"></i></button>
                                </div>
                                <img src="{{ asset('images/avatars/user.png') }}" alt="user avatar"
                                    class="rounded-circle" width="55" height="55">
                                <div class="ms-3">
                                    <h6 class="mb-0">Cod: {{ $u->CodUser }} <small class="ms-4">Monto Recaudado
                                            Bs.-: {{ $u->t_monto }}</small></h6>
                                    <p class="mb-0 small-font">{{ $u->name }}
                                    </p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="col-12 col-lg-6 col-xl-8 d-flex">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs nav-danger" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#dangerhome" role="tab"
                                aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-home font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Detalle de turnos</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#dangerprofile" role="tab"
                                aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-user-pin font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Grafica Estadistica</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#exportPrint" role="tab"
                                aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-printer font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Exportar / Imprimir</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#anulacion" role="tab"
                                aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-badge font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Anulacion</div>
                                </div>
                            </a>
                        </li>
                    </ul>

                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="dangerhome" role="tabpanel">
                            <div class="card">
                                <div class="card-body">
                                    <div class="list-group list-group-flush review-list">

                                        <table class="table  table-striped" style="width: 900px">
                                            <thead>
                                                <tr>
                                                    <th scope="col">CODIGO</th>
                                                    <th scope="col">CARRIL</th>
                                                    <th scope="col">FECHA</th>
                                                    <th scope="col"># FAC. INI.</th>
                                                    <th scope="col"># FAC. FIN.</th>
                                                    <th scope="col">TOTAL BS.-</th>
                                                    <th scope="col">DETALLE</th>
                                                </tr>
                                            </thead>
                                            <tbody id="selct_turnos">
                                                <tr>
                                                    <th scope="row">---</th>
                                                    <td>---</td>
                                                    <td>---</td>
                                                    <td>---</td>
                                                    <td>---</td>
                                                    <td>---</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="dangerprofile" role="tabpanel">
                            <div id="grafico1" style="width: 900px"></div>

                        </div>
                        <div class="tab-pane fade" id="exportPrint" role="tabpanel">
                            <div id="grafico1" style="width: 900px"></div>
                            <div class=" row">
                                <div class=" col-6 row">
                                    <div class=" col-6">
                                        <p>Fecha Inicial</p>
                                        <input class=" form-control" type="date" id="inp_report_f1">
                                    </div>
                                    <div class=" col-6">
                                        <p>Fecha Inicial</p>
                                        <input class=" form-control" type="date" id="inp_report_f2">
                                    </div>
                                    <button class=" btn btn-block btn-facebook btn-sm"
                                        onclick="genReport()">Visualizar</button>
                                </div>
                                <div class=" col-6">
                                    <input class=" form-control" type="date" id="inp_report_dia">
                                    <button class="btn btn-facebook" onclick="genReport(2)">Visualizar</button>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="anulacion" role="tabpanel">
                            <div id="grafico1" style="width: 900px"></div>
                            <p>Ingrese la Fecha y Numero de Factura</p>
                            <div class=" row">
                                <div class="col-3">
                                    <input class=" form-control" type="number" id="a_numFac">
                                    <input class=" form-control" type="date" id="a_fechaFac">
                                    <hr>
                                    <button class="btn btn-block btn-danger btn-sm" onclick="BuscarFac()"><i
                                            class="bx bx-search"></i>
                                        Buscar</button>
                                </div>
                                <div class="col-9">
                                    <p id="contFacAnulacion">
                                        Numero de Factura: <strong>---</strong><br>
                                        Fecha: <strong>---</strong><br>
                                        Usuario: <strong>---</strong><br>
                                        Turno: <strong>---</strong><br>
                                        Detalle: <strong>---</strong><br>
                                    </p>
                                    <hr>
                                    <button class="btn btn-danger btn-sm" onclick="AnularFac()">Confirmar
                                        Anulación</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div>
                    <h5 class="mb-0">Lista de Facturas Emitidas:</h5>
                </div>

                <div class="dropdown options ms-auto">
                    <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                        <i class='bx bx-dots-horizontal-rounded'></i>
                    </div>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                        <li><a class="dropdown-item" href="javascript:;">Another action</a></li>
                        <li><a class="dropdown-item" href="javascript:;">Something else here</a></li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table align-middle mb-0" id="histFact">
                    <thead class="table-light">
                        <tr>
                            <th>FECHA</th>
                            <th>SIAT VERIFICACIÓN</th>
                            <th>TIPO</th>
                            <th>URL SIAT</th>
                            <th>NUMERO FACTURA</th>
                            <th>ESTADO</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<div class="modal fade" id="md_pdf1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Visualizador</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="text-align:center">
                <embed id="emb_pdf_repor1" src="" type="" width="900px" height="900px"
                    type="application/pdf">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>
<script>
    function jsRemoveWindowLoad() {
        // eliminamos el div que bloquea pantalla
        $("#WindowLoad").remove();

    }

    function jsShowWindowLoad(mensaje) {
        //eliminamos si existe un div ya bloqueando
        jsRemoveWindowLoad();

        //si no enviamos mensaje se pondra este por defecto
        if (mensaje === undefined) mensaje = "Procesando la información<br>Espere por favor";

        //centrar imagen gif
        height = 20; //El div del titulo, para que se vea mas arriba (H)
        var ancho = 0;
        var alto = 0;

        //obtenemos el ancho y alto de la ventana de nuestro navegador, compatible con todos los navegadores
        if (window.innerWidth == undefined) ancho = window.screen.width;
        else ancho = window.innerWidth;
        if (window.innerHeight == undefined) alto = window.screen.height;
        else alto = window.innerHeight;

        //operación necesaria para centrar el div que muestra el mensaje
        var heightdivsito = alto / 2 - parseInt(height) / 2; //Se utiliza en el margen superior, para centrar

        //imagen que aparece mientras nuestro div es mostrado y da apariencia de cargando
        imgCentro = "<div style='text-align:center;height:" + alto + "px;'><div  style='color:#000;margin-top:" +
            heightdivsito + "px; font-size:20px;font-weight:bold'>" + mensaje +
            "</div><i class='icono bx bx-sync'></i></div>";

        //creamos el div que bloquea grande------------------------------------------
        div = document.createElement("div");
        div.id = "WindowLoad"
        div.style.width = ancho + "px";
        div.style.height = alto + "px";
        $("body").append(div);

        //creamos un input text para que el foco se plasme en este y el usuario no pueda escribir en nada de atras
        input = document.createElement("input");
        input.id = "focusInput";
        input.type = "text"

        //asignamos el div que bloquea
        $("#WindowLoad").append(input);

        //asignamos el foco y ocultamos el input text 
        $("#focusInput").focus();
        $("#focusInput").hide();

        //centramos el div del texto
        $("#WindowLoad").html(imgCentro);

    }
</script>

<script src="{{ asset('Sys/js/reporte_1.js') }}"></script>
