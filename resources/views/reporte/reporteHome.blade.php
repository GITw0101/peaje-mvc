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
                    </ul>
                    <div class="tab-content py-3">
                        <div class="tab-pane fade show active" id="dangerhome" role="tabpanel">
                            <div class="card">
                                <div class="card-body">
                                    <table class="table  table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col">CODIGO</th>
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
                        <div class="tab-pane fade" id="dangerprofile" role="tabpanel">
                            <div class="col-12 col-lg-8 col-xl-8 d-flex" style="width: 800px">
                                <div class="card radius-10 w-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div>
                                                <h5 class="mb-0">Trafico</h5>
                                            </div>
                                            <div class="dropdown options ms-auto">
                                                <div class="dropdown-toggle dropdown-toggle-nocaret"
                                                    data-bs-toggle="dropdown">
                                                    <i class='bx bx-dots-horizontal-rounded'></i>
                                                </div>
                                                <ul class="dropdown-menu">
                                                    <li><a class="dropdown-item" href="javascript:;">Action</a></li>
                                                    <li><a class="dropdown-item" href="javascript:;">Another
                                                            action</a></li>
                                                    <li><a class="dropdown-item" href="javascript:;">Something else
                                                            here</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center ms-auto font-13 gap-2 my-3">
                                            <span class="border px-1 rounded cursor-pointer"><i
                                                    class="bx bxs-circle me-1 text-primary"></i>Vehiculo</span>
                                            <span class="border px-1 rounded cursor-pointer"><i
                                                    class="bx bxs-circle me-1 text-success"></i>Moto</span>
                                        </div>
                                        <div class="chart-container-1">
                                            <canvas id="chart1"></canvas>
                                        </div>
                                    </div>
                                    <div
                                        class="row row-cols-1 row-cols-md-3 row-cols-xl-3 g-0 row-group text-center border-top">
                                        <div class="col">
                                            <div class="p-3">
                                                <h5 class="mb-0">45.87M</h5>
                                                <small class="mb-0">Vehiculo <span> <i
                                                            class="bx bx-up-arrow-alt align-middle"></i>
                                                    </span></small>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="p-3">
                                                <h5 class="mb-0">15:48</h5>
                                                <small class="mb-0">Moto <span> <i
                                                            class="bx bx-up-arrow-alt align-middle"></i>
                                                    </span></small>
                                            </div>
                                        </div>
                                    </div>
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
<script src="{{ asset('Sys/js/reporte_1.js') }}"></script>

{{-- <script src="js/index.js"></script> --}}

<script>
    $(function() {
        $(".knob").knob();
    });
</script>
