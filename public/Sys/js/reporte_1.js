
url = "query_factura"
table = $('#histFact').DataTable({
    ajax: url,
    lengthChange: true,
    dom: 'lBfrtip',
    buttons: [{
        extend: 'excelHtml5',
        text: `<i class="bx bx-file"></i>`,
        titleAttr: 'Exportar a Excel',
        className: 'btn-dark btn-sm',
        exportOptions: {
            columns: [0, 1, 2, 3, 4]
        }
    },
    {
        extend: 'pdfHtml5',
        text: '<i class=" bx bxs-file-pdf"></i> ',
        titleAttr: 'Exportar a PDF',
        className: 'btn-dark btn-sm',
        exportOptions: {
            columns: [0, 1, 2, 3, 4]
        }
    },
    {
        extend: 'print',
        text: '<i class="bx bx-printer"></i>',
        titleAttr: 'Imprimir',
        className: 'btn-dark btn-sm',
        exportOptions: {
            columns: [0, 1, 2, 3, 4]
        }
    },
    ],
    language: idioma_espanol,
    columns: [{
        data: 'fc_fechaEmi'
    },
    {
        data: 'fc_respuesta'
    },
    {
        "render": function (data, type, full, meta) {
            return ttbody =
                `<a href="${full.fc_urlSin}" target="_blank">
                <i class="bx bx-directions"></i> Abrir Link Siat Facturación
              </a>`
        }
    },

    {
        data: 'fc_numFac'
    },
    {
        data: 'fc_estDocFis'
    },
    ],
});

selct_turnos = (id) => {
    console.log(id);
    fetch('query_turnoUser_1/' + id)
        .then((res) => res.json())
        .then((data) => showOoptions(data))
        .catch((error) => console.log(error))
}
showOoptions = (data) => {
    console.log(data);
    option = data.map(function (e, i) {
        console.log(e);
        return opt = `
        <option value="${e.id}">${e.created_at}|
        Bs.- ${e.t_Total}|
        F.I.:${e.t_idFacturaIncio}|
        F.F.:${e.t_idFinal}</option>
        `
    });
    console.log(option);
    $('#selct_turnos').html(option);
}
