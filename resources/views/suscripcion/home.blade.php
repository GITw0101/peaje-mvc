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
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="card border-top border-0 border-4 border-danger">
                <div class="card-body p-5">
                    <div class="card-title d-flex align-items-center">
                        <div><i class="bx bxs-user me-1 font-22 text-danger"></i>
                        </div>
                        <h5 class="mb-0 text-danger">Registrar Suscripción</h5>
                    </div>
                    <hr>
                    <form class="row g-3" onsubmit="event.preventDefault(); formCreateSusc(this.id)"
                        id="form_createSuscripcion">
                        <div class="col-md-12">
                            <label for="inputLastName1" class="form-label">Empresa</label>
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

                        <div class="col-6">
                            <label for="inputPhoneNo" class="form-label">Costo Total (expresado en Bolivianos)</label>
                            <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                        class='bx bx-money'></i></span>
                                <input type="number" class="form-control border-start-0" name="ms_costo_total" id="ms_costo_total"
                                    placeholder="##" />
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="inputPhoneNo" class="form-label">Costo individual (expresado en
                                Bolivianos)</label>
                            <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                        class='bx bx-money'></i></span>
                                <input type="number" class="form-control border-start-0" name="ms_costo_indiviaul" id="ms_costo_indiviaul"
                                    placeholder="##" />
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="inputEmailAddress" class="form-label">Pase por dia</label>
                            <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                        class='bx bx-sticker'></i></span>
                                <input type="number" class="form-control border-start-0" name="ms_paseDia"
                                    id="ms_paseDia" placeholder="Email Address" />
                            </div>
                        </div>
                        <div class="col-6">
                            <label for="inputEmailAddress" class="form-label"># Factura</label>
                            <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                        class='bx bx-sticker'></i></span>
                                <input type="number" class="form-control border-start-0" name="ms_Respaldo"
                                    id="ms_Respaldo" placeholder="F: ######" />
                            </div>
                        </div>
                        <br>
                        <div class="col-12">
                            <label for="inputChoosePassword" class="form-label">Fecha Inicio</label>
                            <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                        class='bx bx-calendar'></i></span>
                                <input type="date" class="form-control border-start-0" name="ms_fechaInicio"
                                    id="ms_fechaInicio" placeholder="Choose Password" />
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="inputConfirmPassword" class="form-label">Fecha Final</label>
                            <div class="input-group"> <span class="input-group-text bg-transparent"><i
                                        class='bx bx-calendar'></i></span>
                                <input type="date" class="form-control border-start-0" name="ms_fechaFinal"
                                    id="ms_fechaFinal" placeholder="Confirm Password" />
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="gridCheck2">
                                <label class="form-check-label" for="gridCheck2">Vigente</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-danger px-5">Register</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="Sys/js/Suscripcion.js"></script>
