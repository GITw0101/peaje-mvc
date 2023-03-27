<div class="row">
    <div class="col-xl-9 mx-auto">
        <h6 class="mb-0 text-uppercase">Table head</h6>
        <hr />
        <div class="card">
            <div class="card-body">
                <table class="table mb-0" id="example2">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">EMPRESA</th>
                            <th scope="col"># DE PLACA</th>
                            <th scope="col">DETALLE</th>
                            <th scope="col" with="40%">PROPIETARIO</th>
                            <th scope="col">T. ACTIVIDAD</th>
                            <th scope="col"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($lista as $l)
                            <tr>
                                <td>{{ $l->vh_Empresa }}</td>
                                <td>{{ $l->vh_Placa }}</td>
                                <td>
                                    <p>
                                        Color: {{ $l->vh_Color }} <br>
                                        Tipo: {{ $l->vh_Tipo }} <br>
                                        Marca: {{ $l->vh_Marca }} <br>
                                    </p>
                                </td>
                                <td>{{ $l->vh_Propietario }}</td>
                                <td>{{ $l->vh_TipoActiv }}</td>
                                <td>@mdo</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>

<script>
    $(document).ready(function() {
        var table = $('#example2').DataTable({
            lengthChange: false,
            buttons: ['copy', 'excel', 'pdf', 'print']
        });

        table.buttons().container()
            .appendTo('#example2_wrapper .col-md-6:eq(0)');
    });
</script>
