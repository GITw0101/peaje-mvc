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

<script>
    $(document).ready(function() {
        $('#example').DataTable();
    });
</script>

<script>
    $(document).ready(function() {
        var table = $('#example2').DataTable({
            ajax: "vehiculo/query_list_1",
            lengthChange: true,
            dom: 'lBfrtip',
            buttons: [{
                    extend: 'excelHtml5',
                    text: `<i class="bx bx-file"></i>`,
                    titleAttr: 'Exportar a Excel',
                    className: 'btn-dark btn-sm',
                    exportOptions: {
                        columns: [0, 1, 2, 3, ]
                    }
                },
                {
                    extend: 'pdfHtml5',
                    text: '<i class=" bx bxs-file-pdf"></i> ',
                    titleAttr: 'Exportar a PDF',
                    className: 'btn-dark btn-sm',
                    exportOptions: {
                        columns: [0, 1, 2, 3, ]
                    }
                },
                {
                    extend: 'print',
                    text: '<i class="bx bx-printer"></i>',
                    titleAttr: 'Imprimir',
                    className: 'btn-dark btn-sm',
                    exportOptions: {
                        columns: [0, 1, 2, 3, ]
                    }
                },
            ],
            language: idioma_espanol,
            columns: [{
                    data: 'vh_Empresa'
                },
                {
                    data: 'vh_Placa',
                },
                {
                    "render": function(data, type, full, meta) {
                        return ttbody =
                            'Color: ' + full.vh_Color + '<br/> ' +
                            'Tipo: ' + full.vh_Tipo + '<br/> ' +
                            'Marca: ' + full.vh_Marca + '<br/> ';
                    }
                },
                {
                    data: 'vh_Propietario'
                },
                {
                    defaultContent: `<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
											<button type="button" class="editar btn btn-dark"><i class="bx bx-edit"></i>
											</button>
											<button type="button" class="btn btn-dark"><i class="bx bx-table"></i>
											</button>
										</div>`
                },

            ],
        });

        table.buttons().container()
            .appendTo('#example2_wrapper .col-md-6:eq(0)');
        showData("#example2", table)

    });
    idioma_espanol = {
        "sProcessing": "Procesando...",
        "sLengthMenu": "Mostrar _MENU_ registros",
        "sZeroRecords": "No se encontraron resultados",
        "sEmptyTable": "Ningún dato disponible en esta tabla",
        "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
        "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
        "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
        "sInfoPostFix": "",
        "sSearch": "Buscar:",
        "sUrl": "",
        "sInfoThousands": ",",
        "sLoadingRecords": "Cargando...",
        "oPaginate": {
            "sFirst": "Primero",
            "sLast": "Último",
            "sNext": "Siguiente",
            "sPrevious": "Anterior"
        },
        "oAria": {
            "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
            "sSortDescending": ": Activar para ordenar la columna de manera descendente"
        }
    }

    showData = (tbody, table) => {
        $(tbody).on("click", "button.editar", function() {
            data = table.row($(this).parents("tr")).data();
            console.log(data);
        })
    }
</script>
