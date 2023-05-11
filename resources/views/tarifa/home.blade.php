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
    <!--breadcrumb-->
    <h6 class="mb-0 text-uppercase">Esto de Pases</h6>
    <hr />
    <div class="row">
        <div class="col-sm-8 col-md-8 col-xl-8">
            <div class="row row-cols- row-cols-md-2 row-cols-xl-3">
                <div class="col">
                    <div class="card radius-10 border-4 border-start border-0 border-primary">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-secondary">Asignación Diária</p>
                                    <h4 class="my-1" id="rest_1">--</h4>
                                </div>
                                <div class="text-primary ms-auto font-35"><i class='bx bx-traffic-cone'></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card radius-10 border-4 border-start border-0 border-danger">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-secondary">USADOS</p>
                                    <h4 class="my-1" id="rest_2">--</h4>
                                </div>
                                <div class="text-danger ms-auto font-35"><i class='bx bx-traffic-cone'></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card radius-10 radius-10 border-4 border-start border-0 border-success">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-secondary">LIBRES</p>
                                    <h4 class="my-1" id="rest_3">--</h4>
                                </div>
                                <div class="text-success ms-auto font-35"><i class='bx bx-traffic-cone'></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <h6 class="mb-0 text-uppercase">Informacion Vehiculas</h6>
            <input type="number" class=" form-control form-control-sm" onkeyup="SearchVeiculo(event,this.value)"
                id="inp_searchVehiculo">
            <hr />
            <div class="row">

                <div class="col-12 col-lg-12 mx-auto">
                    <div class="row row-cols-1 row-cols-md-1 row-cols-lg-2 row-cols-xl-1">
                        <div class="col">
                            <div class="card">
                                <div class="row g-1">
                                    <div class="col-md-4">
                                        <img src="{{ asset('images/gallery/v1.jpg') }}" alt="..." class="card-img">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body">
                                            <table class="table table-sm mb-0" id="cont_detVehi">
                                                <thead>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="col">
                                                            Empresa</th>
                                                        <th scope="col">---</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="col">
                                                            PLACA</th>
                                                        <th scope="col">---</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">
                                                            Propietario</th>
                                                        <td>---</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">Tipo
                                                        </th>
                                                        <td>---</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">
                                                            Marca</th>
                                                        <td colspan="2">---</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">
                                                            Modelo</th>
                                                        <td colspan="2">---</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">
                                                            Color</th>
                                                        <td colspan="2">---</td>
                                                    </tr>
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
        <style>
            .icono {
                display: inline-block;
                animation: girar 2s infinite linear;
            }

            @keyframes girar {
                from {
                    transform: rotate(0deg);
                }

                to {
                    transform: rotate(360deg);
                }
            }
        </style>
        <div class="col-sm-4 col-md-4 col-xl-4">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-1">
                <div class="col">
                    <div class="card radius-10 bg-gradient-burning">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-white">Vehiculo</p>
                                    <h4 class="my-1  text-white" id="text_fact_auto" style="font-size: 1em">
                                        <strong style="font-size: 2em"> Total: {{ $vehiCant }} </strong><br>
                                        NRO.FAC.: {{ $vehiFacNum }}
                                    </h4>
                                </div>

                                <div class="text-white ms-auto font-35"><i class='bx bx-car' id="ico_car"></i>
                                </div>
                            </div>
                        </div>
                        <button class=" btn btn-block btn-facebook" onclick="btn_emFac('A')" id="btn_fac_auto"
                            accesskey="Q">FACTURAR AUTO</button>
                    </div>
                </div>

                <div class="col">
                    <div class="card radius-10 bg-gradient-moonlit">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-white" id="cantMo">Moto</p>
                                    <h4 class="my-1 text-white" id="text_fact_moto" style="font-size: 1em">
                                        <strong style="font-size: 2em"> Total: {{ $motoCant }} </strong><br>
                                        NRO.FAC.: {{ $motoFacNum }}
                                    </h4>
                                </div>
                                <div class="text-white ms-auto font-35"><i class='bx bx-cycling' id="ico_mot"></i>
                                </div>
                            </div>
                        </div>
                        <button class=" btn btn-block btn-facebook" onclick="btn_emFac('B')" id="btn_fac_moto"
                            accesskey="W">FACTURAR MOTO</button>
                    </div>
                </div>
                <div class="col" id="miDiv">
                    <div class="card-body">
                        <h5 class="card-title">Ultimas Facturas Emitidas</h5>
                        <p class=" text-bg-danger">
                            Estas opciones deben ser usadas en caso de no imprimirse <br>
                            Su uso es monitorizado por sistema.

                        </p>
                        <hr />
                        <div class="row row-cols-auto g-3" id="contSecFac">
                            @foreach ($ultimas as $u)
                                <div class="col">
                                    <button type="button" class="btn btn-dark"
                                        onClick="recuperaFac({{ $u->fc_idDoc }})">{{ $u->fc_numFac }} <span
                                            class="badge bg-secondary"><i class=" bx bx-traffic-cone "></i></span>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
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
<iframe id="visualizadorPDf" src="" type="application/pdf"></iframe>
<script src="Sys/js/Peaje.js"></script>
