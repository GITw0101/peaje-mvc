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
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-column align-items-center text-center">
                                <img src="images/avatars/user.png" alt="Admin" class="rounded-circle p-1 bg-primary"
                                    width="110">
                                <div class="mt-3">
                                    <h4>Usuario</h4>
                                    <p class="text-secondary mb-1">Personal de Peaje</p>

                                </div>
                            </div>
                            <hr class="my-4" />
                            <button class="btn btn-block btn-danger" onclick="cierreTurno()">Realizar el Cierre de
                                Turno</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="d-flex align-items-center mb-3">Resumen de Eventos</h5>
                                    <p>Facturas Vehiculos: Cantidad: {{ $datos['Tv'] }}, Monto Bs.- {{ $datos['Bv'] }}
                                    </p>
                                    <div class="progress mb-3" style="height: 5px">
                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 80%"
                                            aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <p>Facturas Moto Cantidad: {{ $datos['Tm'] }}, Monto Bs.- {{ $datos['Bm'] }}</p>
                                    <div class="progress mb-3" style="height: 5px">
                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 72%"
                                            aria-valuenow="72" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <p>Vehiculos con Suscripción Cantidad: 10</p>
                                    <div class="progress mb-3" style="height: 5px">
                                        <div class="progress-bar bg-success" role="progressbar" style="width: 89%"
                                            aria-valuenow="89" aria-valuemin="0" aria-valuemax="100"></div>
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
<script>
    function cierreTurno() {
        fetch('turno/cierreTurno')
            .then((response) => response.json())
            .then((data) => {
                console.log(data);
                notif(3, 'Tuno Cerrado')
            })
            .catch((error) => console.error(error))
    }
</script>
