    <div class="page-content">
        <h6 class="mb-0 text-uppercase">Conciliación de Facturas</h6>
        <hr />
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <form class="row g-3 needs-validation" id="form_conci_1"
                        onsubmit="event.preventDefault();query_data_1()">
                        <div class="col-md-2">
                            <label for="validationCustomUsername" class="form-label">Fecha inicio</label>
                            <div class="input-group has-validation"> <span class="input-group-text"
                                    id="inputGroupPrepend"><i class="bx bx-calendar-alt"></i></span>
                                <input type="date" class="form-control" id="f1" name="f1"
                                    aria-describedby="inputGroupPrepend" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label for="validationCustomUsername" class="form-label">Fecha Final</label>
                            <div class="input-group has-validation"> <span class="input-group-text"
                                    id="inputGroupPrepend"><i class="bx bx-calendar-alt"></i></span>
                                <input type="date" class="form-control" id="f2" name="f2"
                                    aria-describedby="inputGroupPrepend" required>
                            </div>
                        </div>
                        <div class="col-md-2" style="position:relative" id="sec_btn_1" >
                            <button class="btn btn-danger btn-sm" style="position:absolute; bottom:0;">Realizar
                                Conciliación</button>
                        </div>
                    </form>
                </div>
                <hr>
                <p id="p_response_conciliacion">
                    Total Facturas En DB-Facturador: <br>
                    Total Facturas En DB-Peaje: <br>
                    Total Facturas Observadas: <br>
                    Factura Inicial: ### | Factura Final: ###
                </p>
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th># FACTURA</th>
                                <th>Codigos</th>
                                <th>CODIGO PRODUCTO</th>
                                <th>MONTO</th>
                                <th>FECHA</th>
                            </tr>
                        </thead>
                        <tbody id="table_conciliacion">
                            <tr>
                                <td colspan="6" style="text-align: center">-------#------</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>ID</th>
                                <th>Codigos</th>
                                <th>CODIGO PRODUCTO</th>
                                <th>MONTO</th>
                                <th>FECHA</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    {{-- <script src="{{ asset('Sys/js/conciFac.js') }}"></script> --}}
