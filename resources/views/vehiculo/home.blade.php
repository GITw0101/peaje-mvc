<div class="row">
    <div class="col-xl-10 mx-auto">
        <h6 class="mb-0 text-uppercase">Table head</h6>
        <hr />
        <div class="card">
            <div class="card-body">
                <table class="table mb-0" id="example2" width="100%">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">EMPRESA</th>
                            <th scope="col"># DE PLACA</th>
                            <th scope="col">DETALLE</th>
                            <th scope="col">Propietario</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="md_detalleVehiculo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle Vehiculo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <div class="main-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex flex-column align-items-center text-center">
                                            <img src="images/avatars/user.png" alt="Admin"
                                                class="rounded-circle p-1 bg-cyan" width="110">
                                            <div class="mt-3">
                                                <h4 id="text_propietario">---</h4>
                                                <p class="text-secondary mb-1" id="text_empresa">---</p>
                                                <button class="btn btn-sm btn-primary">Cargar Imagen Usuario</button>
                                                <button class="btn btn-sm btn-outline-primary">Cargar Imagen
                                                    Vehiculo</button>
                                            </div>
                                        </div>
                                        <hr class="my-4" />
                                        <ul class="list-group list-group-flush">
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg"
                                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="feather feather-globe me-2 icon-inline">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <line x1="2" y1="12" x2="22"
                                                            y2="12"></line>
                                                        <path
                                                            d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z">
                                                        </path>
                                                    </svg>Fecha Registro</h6>
                                                <span class="text-secondary" id="text_registro">dd/mm/yyyy</span>
                                            </li>
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg"
                                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="feather feather-globe me-2 icon-inline">
                                                        <circle cx="12" cy="12" r="10"></circle>
                                                        <line x1="2" y1="12" x2="22"
                                                            y2="12"></line>
                                                        <path
                                                            d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z">
                                                        </path>
                                                    </svg>Inicio Suscripción</h6>
                                                <span class="text-secondary">dd/mm/yyyy</span>
                                            </li>
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                                <h6 class="mb-0"><svg xmlns="http://www.w3.org/2000/svg"
                                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="feather feather-github me-2 icon-inline">
                                                        <path
                                                            d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22">
                                                        </path>
                                                    </svg>Fin Suscripción</h6>
                                                <span class="text-secondary">dd/mm/yyyy</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="card">
                                    <form onsubmit="event.preventDefault(); updateDatoVehiculo(this.id)"
                                        id="form_updateDatoVehiculo">
                                        <div class="card-body">
                                            <div class="row mb-3">
                                                <div class="col-sm-3">
                                                    <h6 class="mb-0">Propietario</h6>
                                                </div>
                                                <div class="col-sm-9 text-secondary">
                                                    <input type="text" class="form-control" value=""
                                                        id="vh_Propietario" name="vh_Propietario" />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-sm-3">
                                                    <h6 class="mb-0">Empresa</h6>
                                                </div>
                                                <div class="col-sm-9 text-secondary">
                                                    <input type="text" class="form-control" value=""
                                                        id="vh_Empresa" name="vh_Empresa" required />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-sm-3">
                                                    <h6 class="mb-0">Empresa</h6>
                                                </div>
                                                <div class="col-sm-9 text-secondary">
                                                    <input type="text" class="form-control" value=""
                                                        id="vh_Placa" name="vh_Placa" required />
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-sm-3">
                                                    <h6 class="mb-0">Descripción</h6>
                                                </div>
                                                <div class="col-sm-9 row mb-3">
                                                    <div class="col-sm-6 text-secondary">
                                                        <div class="input-group input-group-sm mb-3"> <span
                                                                class="input-group-text"
                                                                id="inputGroup-sizing-sm">Color</span>
                                                            <input type="text" class="form-control"
                                                                aria-label="Sizing example input"
                                                                aria-describedby="inputGroup-sizing-sm" id="vh_Color"
                                                                name="vh_Color" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 text-secondary">
                                                        <div class="input-group input-group-sm mb-3"> <span
                                                                class="input-group-text"
                                                                id="inputGroup-sizing-sm">Tipo</span>
                                                            <input type="text" class="form-control"
                                                                aria-label="Sizing example input"
                                                                aria-describedby="inputGroup-sizing-sm" id="vh_Tipo"
                                                                name="vh_Tipo" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 text-secondary">
                                                        <div class="input-group input-group-sm mb-3"> <span
                                                                class="input-group-text"
                                                                id="inputGroup-sizing-sm">Marca</span>
                                                            <input type="text" class="form-control"
                                                                aria-label="Sizing example input"
                                                                aria-describedby="inputGroup-sizing-sm" id="vh_Marca"
                                                                name="vh_Marca" required>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 text-secondary">
                                                        <div class="input-group input-group-sm mb-3"> <span
                                                                class="input-group-text"
                                                                id="inputGroup-sizing-sm">Modelo</span>
                                                            <select name="" class=" form-control "
                                                                id="vh_Modelo" required>
                                                                <option value="">2</option>
                                                                <option value="LAND CRUISER   ">LAND CRUISER </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-sm-3">
                                                    <h6 class="mb-0">CODIGO ###</h6>
                                                </div>
                                                <div class="col-sm-9 text-secondary">
                                                    <input type="text" class="form-control" minlength="8" maxlength="15" value=""
                                                        id="cv_codigo" name="cv_codigo" required />
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-3"></div>
                                                <div class="col-sm-9 text-secondary ">
                                                    <button type="submit" class="btn btn-primary px-4" />Guardar
                                                    Cambios</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class="d-flex align-items-center mb-3">Estado</h5>
                                                <p>Actividad</p>
                                                <div class="progress mb-3" style="height: 5px">
                                                    <div class="progress-bar bg-primary" role="progressbar"
                                                        style="width: 80%" aria-valuenow="80" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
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
    </div>
</div>
<script src="Sys/js/vehiculo.js"></script>
