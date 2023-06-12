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

    .tabla-scroll_1 {
        max-height: 50vh;
        /* Altura máxima del 70% del viewport */
        overflow-y: scroll;
        /* Agrega desplazamiento vertical */
    }


    .table-list-factura tbody td {
        font-size: 12px;
    }

    .table-list-factura tbody td:first-child {
        font-weight: bold;
        color: rgb(8, 19, 81);
        font-size: 10px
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
    <div class="row">
        <div class=" col-sm-12 col-lg-12 col-xl-6">
            <div class="card">
                <div class=" card-header">
                    <select name="" id="" class=" form-control form-control-sm"
                        onchange="selct_turnos(this.value)">
                        <option selected disabled>Seleccione Personal</option>
                        @foreach ($data['users'] as $u)
                            <option value="{{ $u->id }}">Cod: {{ $u->CodUser }} |
                                <strong>{{ $u->name }}</strong>
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="card-body">
                    <ul class="nav nav-tabs nav-primary" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#primaryhome" role="tab"
                                aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-home font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">TURNOS</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#primaryprofile" role="tab"
                                aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-user-pin font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">GRAFICO</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="primaryhome" role="tabpanel"
                            style="overflow: auto; max-height: 300px;">
                            <table class="table ">
                                <thead>
                                    <tr>
                                        <th scope="col">COD</th>
                                        <th scope="col">CARRIL</th>
                                        <th scope="col">FECHA</th>
                                        <th scope="col">#F.:I/F</th>
                                        <th scope="col">TOTAL</th>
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
                        <div class="tab-pane fade" id="primaryprofile" role="tabpanel">
                            <div id="cabezeraTab1Grafico"></div>
                            <div id="grafico1"></div>
                        </div>
                        <div class="tab-pane fade" id="primarycontact" role="tabpanel">
                            <p>Etsy mixtape wayfarers, ethical wes anderson tofu before they sold out mcsweeney's
                                organic lomo retro fanny pack lo-fi farm-to-table readymade. Messenger bag gentrify
                                pitchfork tattooed craft beer, iphone skateboard locavore carles etsy salvia banksy
                                hoodie helvetica. DIY synth PBR banksy irony. Leggings gentrify squid 8-bit cred
                                pitchfork. Williamsburg banh mi whatever gluten-free, carles pitchfork biodiesel fixie
                                etsy retro mlkshk vice blog. Scenester cred you probably haven't heard of them, vinyl
                                craft beer blog stumptown. Pitchfork sustainable tofu synth chambray yr.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class=" col-sm-12 col-lg-12 col-xl-6">
            <div class=" card">
                <div class=" card-body">
                    <div class=" row">
                        <div class=" col-12 row">
                            <p>Reporte genral de turnos </p>
                            <div class="input-group">
                                <button class="btn btn-dark btn-sm btn-block" onclick="genReport()">Reporte de
                                    turnos</button>
                                <input type="date" aria-label="First name" id="inp_report_f1"
                                    class="form-control form-control-sm">
                                <input type="date" aria-label="First name" id="inp_report_f2"
                                    class="form-control form-control-sm">
                            </div>
                            <hr>
                            <p>Informa de Facturas Anuladas</p>
                            <div class="input-group">
                                <button class="btn btn-dark btn-sm" onclick="query_reportAnulacionFact()">R.
                                    F./Anuladas</button>
                                <input type="date" aria-label="First name" id="inp_report_A_f1"
                                    class="form-control form-control-sm">
                                <input type="date" aria-label="First name" id="inp_report_A_f2"
                                    class="form-control form-control-sm">
                            </div>
                            <hr>
                            <p style="color: red">Anulacion de Facturas</p>
                            <div class="input-group">
                                <button class="btn btn-danger btn-sm" onclick="BuscarFac()"><i
                                        class=" bx bx-search"></i>Buscar
                                    Facturas</button>
                                <input type="number" aria-label="First name" id="a_numFac"
                                    class="form-control form-control-sm">
                                <button class="btn btn-danger btn-sm" onclick="AnularFac()"><i
                                        class=" bx bx-band-aid"></i> Anular
                                    Factura</button>
                            </div>
                            <hr>
                            <p id="contFacAnulacion">
                                Numero de Factura: <strong>---</strong><br>
                                Fecha: <strong>---</strong><br>
                                Usuario: <strong>---</strong><br>
                                Turno: <strong>---</strong><br>
                                Detalle: <strong>---</strong><br>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row" hidden>
    <div class="col-12 col-lg-6  d-flex">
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
                    </div>
                </div>
            </div>
            <ul class="list-group list-group-flush review-list">
                @foreach ($data['users'] as $u)
                    <li class="list-group-item bg-transparent">
                        <div class="d-flex align-items-center">
                            <div class=" align-items-center" aling="rigth">
                                <button class="btn btn-facebook right" onclick="selct_turnos({{ $u->id }})"><i
                                        class="bx bx-arrow-to-right"></i></button>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0">Cod: {{ $u->CodUser }} <span style="font-size: 11px">|
                                        IdSis:{{ $u->id }}</span>
                                </h6>
                                <p class="mb-0 small-font" id="datU-{{ $u->id }}">{{ $u->name }}
                                </p>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="col-12 col-lg-6  d-flex">
        <div class="col">
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs nav-success" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#tab1" role="tab"
                                aria-selected="true">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-home font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Detalle de turnos</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab2" role="tab"
                                aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-user-pin font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Grafico</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab3" role="tab"
                                aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-user-pin font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Exportar / Imprimir</div>
                                </div>
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link" data-bs-toggle="tab" href="#tab4" role="tab"
                                aria-selected="false">
                                <div class="d-flex align-items-center">
                                    <div class="tab-icon"><i class='bx bx-microphone font-18 me-1'></i>
                                    </div>
                                    <div class="tab-title">Factura \ Anulacion</div>
                                </div>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="tab1" role="tabpanel">
                            <div id="cabezeraTab1Turno"></div>

                            <div class="tabla-scroll_1">
                                <table class=" table  table-striped ">

                                </table>

                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab2" role="tabpanel">

                        </div>
                        <div class="tab-pane fade" id="tab3" role="tabpanel">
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
                                    <button class=" btn btn-block btn-danger btn-sm"
                                        onclick="query_reportAnulacionFact()">Visualizar Reporte de FACTURAS
                                        ANULADAS</button>
                                </div>
                                <div class=" col-6">
                                    <input class=" form-control" type="date" id="inp_report_dia">
                                    <button class="btn btn-facebook" onclick="genReport(2)">Visualizar reporte de
                                        turnos diario</button>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab4" role="tabpanel">
                            <p>Ingrese la Fecha y Numero de Factura</p>
                            <div class=" row">
                                <div class="col-3">
                                    <input class=" form-control" type="number" id="a_numFac">
                                    {{-- <input class=" form-control" type="date" id="a_fechaFac"> --}}
                                    <hr>
                                    <button class="btn btn-block btn-danger btn-sm " onclick="BuscarFac()"><i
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
    <div class="col-12 col-lg-6  d-flex">
        <div class="card">
            <div class="card-body ">

            </div>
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
<div class="modal fade" id="md_facturas_list" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Facturas Emitidas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-list-factura" id="histFact">
                    <thead class="table-light">
                        <tr>
                            <th>FECHA</th>
                            <th>TIPO</th>
                            <th>URL</th>
                            <th>#</th>
                            <th>EST</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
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
