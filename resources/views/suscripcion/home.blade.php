<div class="page-content">
    <!--breadcrumb-->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">

        <div class="ms-auto">
            <div class="btn-group">
                <button type="button" class="btn btn-primary">Listar Suscripciones en Peaje</button>
                <button type="button" class="btn btn-primary split-bg-primary dropdown-toggle dropdown-toggle-split"
                    data-bs-toggle="dropdown"> <span class="visually-hidden"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-right dropdown-menu-lg-end">
                    <a class="dropdown-item" href="#" onclick="newSusc()">Nueva Suscripción</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="javascript:;">--</a>
                </div>
            </div>
        </div>
    </div>
    <!--end breadcrumb-->
    <div class="row">
        <div class="col-xl-10 mx-auto">
            <h6 class="mb-0 text-uppercase">Suscripciones Registradas</h6>
            <hr />
            <div class="card">
                <div class="card-body">
                    <table class="table mb-0  table-hover">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">First</th>
                                <th scope="col">Last</th>
                                <th scope="col">Handle</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <th scope="row">1</th>
                                <td>Mark</td>
                                <td>Otto</td>
                                <td>@mdo</td>
                            </tr>
                            <tr>
                                <th scope="row">2</th>
                                <td>Jacob</td>
                                <td>Thornton</td>
                                <td>@fat</td>
                            </tr>
                            <tr>
                                <th scope="row">3</th>
                                <td colspan="2">Larry the Bird</td>
                                <td>@twitter</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
</div>
<div class="modal fade" id="md_newSusc" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content row">
            <div class="row">
                <div class=" col-md-6">
                    <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                            <div><i class="bx bxs-user me-1 font-22 text-danger"></i>
                            </div>
                            <h5 class="mb-0 text-danger">Registrar Suscripción</h5>
                        </div>
                        <hr>
                        <form class="row g-3" onsubmit="event.preventDefault(); formCreateSusc(this.id)"
                            id="form_createSuscripcion">


                            <div class="col-6">
                                <label for="inputPhoneNo" class="form-label">Costo Total (expresado en
                                    Bolivianos)</label>
                                <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                            class='bx bx-money'></i></span>
                                    <input type="number" class="form-control border-start-0" name="ms_costo_total"
                                        id="ms_costo_total" placeholder="##" required />
                                </div>
                            </div>
                            <div class="col-6">
                                <label for="inputPhoneNo" class="form-label">Costo individual (expresado en
                                    Bolivianos)</label>
                                <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                            class='bx bx-money'></i></span>
                                    <input type="number" class="form-control border-start-0" name="ms_costo_indiviaul"
                                        id="ms_costo_indiviaul" placeholder="##" required />
                                </div>
                            </div>
                            <div class="col-6">
                                <label for="inputEmailAddress" class="form-label">Pase por dia</label>
                                <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                            class='bx bx-sticker'></i></span>
                                    <input type="number" class="form-control border-start-0" name="ms_paseDia"
                                        id="ms_paseDia" placeholder="Email Address" required />
                                </div>
                            </div>
                            <div class="col-6">
                                <label for="inputEmailAddress" class="form-label"># Factura</label>
                                <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                            class='bx bx-sticker'></i></span>
                                    <input type="number" class="form-control border-start-0" name="ms_Respaldo"
                                        id="ms_Respaldo" placeholder="F: ######" required />
                                </div>
                            </div>
                            <br>
                            <div class="col-12">
                                <label for="inputChoosePassword" class="form-label">Fecha Inicio</label>
                                <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                            class='bx bx-calendar'></i></span>
                                    <input type="date" class="form-control border-start-0" name="ms_fechaInicio"
                                        id="ms_fechaInicio" placeholder="Choose Password" required />
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="inputConfirmPassword" class="form-label">Fecha Final</label>
                                <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                            class='bx bx-calendar'></i></span>
                                    <input type="date" class="form-control border-start-0" name="ms_fechaFinal"
                                        id="ms_fechaFinal" placeholder="Confirm Password" required />
                                </div>
                            </div>
                            {{-- <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="gridCheck2">
                                    <label class="form-check-label" for="gridCheck2">Vigente</label>
                                </div>
                            </div> --}}
                            <div class="col-12">
                                <button type="submit" class="btn btn-danger px-5">Registrar</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class=" col-md-6 card-body p-5">
                    <form class=" row g-3">
                        <div class="col-md-12">
                            <label for="inputLastName1" class="form-label">Listar vehiculos de empresa</label>
                            <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                        class='bx bxs-business'></i></span>
                                <select class="form form-control border-start-0" name="ms_idEmpresa" id="">
                                    @foreach ($empresas as $emp)
                                        <option value="{{ $emp->id }}">{{ $emp->em_codigo }} |
                                            {{ $emp->em_nombre }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="buscTextVehiculo" placeholder="Buscar Vehiculo | # de placa"
                                aria-label="Buscar Vehiculo | # de placa" aria-describedby="button-addon2">
                            <button class="btn btn-outline-secondary" type="button" id="button-addon2" onclick="searchVehiculo(document.querySelector('#buscTextVehiculo').value)"> <i
                                    class=" fa fa-search"></i> Buscar...</button>
                        </div>
                    </form>
                    <table class="table mb-0  table-hover">
                        <thead>
                            <tr>
                                <th scope="col">PLACA</th>
                                <th scope="col">CONDUCTOR</th>
                                <th scope="col">EMPRESA</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody id="tbodyListVehiculo_1">

                            <tr>
                                <th scope="row">---</th>
                                <td>---</td>
                                <td>---</td>
                                <td>---</td>
                            </tr>
                           
                        </tbody>
                    </table>
                    <hr>
                    <p>Vehiculos Seleccionados</p>
                    <table class="table mb-0  table-hover">
                        <thead>
                            <tr>
                                <th scope="col">PLACA</th>
                                <th scope="col">CONDUCTOR</th>
                                <th scope="col">EMPRESA</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody id="tableSelectVehiculo">

                            <tr>
                                <th scope="row">---</th>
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
</div>
<script src="Sys/js/Suscripcion.js"></script>
