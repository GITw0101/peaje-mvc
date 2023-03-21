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
                                <div class="text-primary ms-auto font-35"><i class='bx bxl-microsoft'></i>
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
                                <div class="text-danger ms-auto font-35"><i class='bx bxl-apple'></i>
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
                                <div class="text-success ms-auto font-35"><i class='bx bxl-python'></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <h6 class="mb-0 text-uppercase">Informacion Vehiculas</h6>
            <input type="text" class=" form-control" onkeyup="SearchVeiculo(event,this.value)">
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
                                                        <th scope="col">NAABOL</th>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="col">
                                                            PLACA</th>
                                                        <th scope="col">12RT</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">
                                                            Propietario</th>
                                                        <td>Mark</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">Tipo
                                                        </th>
                                                        <td>Jacob</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">
                                                            Marca</th>
                                                        <td colspan="2">Larry the Bird</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">
                                                            Modelo</th>
                                                        <td colspan="2">Larry the Bird</td>
                                                    </tr>
                                                    <tr>
                                                        <th style="text-align: right" width="10%" scope="row">
                                                            Color</th>
                                                        <td colspan="2">Larry the Bird</td>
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
        <div class="col-sm-4 col-md-4 col-xl-4">
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-1">
                <div class="col">
                    <div class="card radius-10 bg-gradient-burning">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-white">Vehiculo</p>
                                    <h4 class="my-1  text-white" id="cantVe">#</h4>
                                </div>
                                <div class="text-white ms-auto font-35"><i class='bx bx-car'></i>
                                </div>
                            </div>
                        </div>
                        <button class=" btn btn-block btn-primary" onclick="btn_emFac('A')" accesskey="Q">Imprimir ( Alt + Q)</button>
                    </div>
                </div>

                <div class="col">
                    <div class="card radius-10 bg-gradient-moonlit">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div>
                                    <p class="mb-0 text-white" id="cantMo">Moto</p>
                                    <h4 class="my-1 text-white">#</h4>
                                </div>
                                <div class="text-white ms-auto font-35"><i class='bx bx-cycling'></i>
                                </div>
                            </div>
                        </div>
                        <button class=" btn btn-block btn-primary" onclick="btn_emFac('B')" accesskey="W">Imprimir ( Alt + W)</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
</div>
<div class="modal fade" id="md_viewFact" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Visor de factura</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.</p>
                <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor.</p>
                <p>Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus auctor fringilla.</p>
                <p>Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.</p>
                <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor.</p>
                <p>Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus auctor fringilla.</p>
                <p>Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.</p>
                <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor.</p>
                <p>Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus auctor fringilla.</p>
                <p>Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.</p>
                <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor.</p>
                <p>Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus auctor fringilla.</p>
                <p>Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.</p>
                <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor.</p>
                <p>Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus auctor fringilla.</p>
                <p>Cras mattis consectetur purus sit amet fermentum. Cras justo odio, dapibus ac facilisis in, egestas eget quam. Morbi leo risus, porta ac consectetur ac, vestibulum at eros.</p>
                <p>Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Vivamus sagittis lacus vel augue laoreet rutrum faucibus dolor auctor.</p>
                <p>Aenean lacinia bibendum nulla sed consectetur. Praesent commodo cursus magna, vel scelerisque nisl consectetur et. Donec sed odio dui. Donec ullamcorper nulla non metus auctor fringilla.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
<script src="Sys/js/Peaje.js"></script>
