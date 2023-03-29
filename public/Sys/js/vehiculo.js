console.clear();
id_vehiculo_select = ''
$(document).ready(function () {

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
    $(tbody).on("click", "button.editar", function () {
        data = table.row($(this).parents("tr")).data();
        showModalDetalleVehiculo(data);
    })
}
showModalDetalleVehiculo = (data) => {
    id_vehiculo_select = data.id;
    vh_Propietario = $('#vh_Propietario').val(data.vh_Propietario);
    vh_Empresa = $('#vh_Empresa').val(data.vh_Empresa);
    vh_Placa = $('#vh_Placa').val(data.vh_Placa);
    vh_Color = $('#vh_Color').val(data.vh_Color);
    vh_Tipo = $('#vh_Tipo').val(data.vh_Tipo);
    vh_Marca = $('#vh_Marca').val(data.vh_Marca);
    vh_Modelo = $('#vh_Modelo').val(data.vh_Modelo);
    cv_codigo = $('#cv_codigo').val(data.cv_codigo);
    // vh_Modelo = document.querySelector('#vh_Modelo').value = data.vh_Modelo
    $('#text_propietario').html(data.vh_Propietario);
    $('#text_empresa').html(data.vh_Empresa);
    $('#text_registro').html(data.created_at);
    $('#md_detalleVehiculo').modal('show');
}

updateDatoVehiculo = (id) => {
    console.log(vh_Propietario.val());
    data = {
        id: id_vehiculo_select,
        vh_Propietario: vh_Propietario.val(),
        vh_Empresa: vh_Empresa.val(),
        vh_Placa: vh_Placa.val(),
        vh_Color: vh_Color.val(),
        vh_Tipo: vh_Tipo.val(),
        vh_Marca: vh_Marca.val(),
        vh_Modelo: vh_Modelo.val(),
        cv_codigo: cv_codigo.val(),
    }
    Option = {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    }
    fetch('vehiculo/query_update', Option)
        .catch((error) => console.error(error))
        .then((reponse) => reponse.json())
        .then((data) => {
            console.log(data);
            if (data.estado) {
                notif(3, data.mensaje)
                $('#md_detalleVehiculo').modal('hide');
                $('#' + id).trigger('reset');
                table.ajax.reload();
            } else {
                notif(4, data.mensaje)

            }
        })
}

// todo --- FUNCIONES DE DATABLE---START
table = $('#example2').DataTable({
    ajax: "vehiculo/query_list_1",
    lengthChange: true,
    dom: 'lBfrtip',
    buttons: [{
        extend: 'excelHtml5',
        text: `<i class="bx bx-file"></i>`,
        titleAttr: 'Exportar a Excel',
        className: 'btn-dark btn-sm',
        exportOptions: {
            columns: [0, 1, 2, 3,]
        }
    },
    {
        extend: 'pdfHtml5',
        text: '<i class=" bx bxs-file-pdf"></i> ',
        titleAttr: 'Exportar a PDF',
        className: 'btn-dark btn-sm',
        exportOptions: {
            columns: [0, 1, 2, 3,]
        }
    },
    {
        extend: 'print',
        text: '<i class="bx bx-printer"></i>',
        titleAttr: 'Imprimir',
        className: 'btn-dark btn-sm',
        exportOptions: {
            columns: [0, 1, 2, 3,]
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
        "render": function (data, type, full, meta) {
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
        "defaultContent":
            `<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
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
// todo --- FUNCIONES DE DATABLE---END