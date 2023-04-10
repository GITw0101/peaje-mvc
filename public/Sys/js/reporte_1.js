
url = "query_factura/5"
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
        <tr>
            <th scope="row">T-${e.id}</th>
            <td>${e.FECHA}</td>
            <td>${e.t_idFacturaIncio}</td>
            <td>${e.t_idFinal}</td>
            <td>${e.t_Total}</td>
            <td><button class="btn btn-facebook btn-sm" onClick="showHistFact(${e.id})"><i class="bx bx-arrow-to-right"></i></button></td>
        </tr>
        `
    });
    console.log(option);
    $('#selct_turnos').html(option);
}

showHistFact = (id) => {
    url = "query_factura/" + id
    console.log(url);
    table.ajax.url(url).load();
}
// chart1
var ctx = document.getElementById('chart1').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct"],
        datasets: [
            {
                label: 'Autos',
                data: [5,6,8, 3, 6, 5, 1, 6, 7, 8],
                backgroundColor: [
                    '#d93f3a'
                ],
                fill: {
                    target: 'origin',
                    above: 'rgb(195, 43, 56)',   // Area will be red above the origin
                    below: 'rgb(195, 43, 56)'   // And blue below the origin
                },
                tension: 0.4,
                borderColor: [
                    '#d93f3a'
                ],
                pointRadius: "0",
                borderWidth: 3
            },
            {
                label: 'Autos',
                data: [3, 3, 8, 5, 7, 4, 6, 4, 6, 3],
                backgroundColor: [
                    '#5e72e4'
                ],
                fill: {
                    target: 'origin',
                    above: 'rgb(94 114 228)',   // Area will be red above the origin
                    below: 'rgb(94 114 228)'   // And blue below the origin
                },
                tension: 0.4,
                borderColor: [
                    '#5e72e4'
                ],
                pointRadius: "0",
                borderWidth: 3
            },
            {
                label: 'Moto',
                data: [7, 5, 14, 7, 12, 6, 10, 6, 11, 5],
                backgroundColor: [
                    '#2dce89'
                ],
                fill: {
                    target: 'origin',
                    above: 'rgb(45 206 137)',   // Area will be red above the origin
                    below: 'rgb(45 206 137)'    // And blue below the origin
                },
                tension: 0.4,
                borderColor: [
                    '#2dce89'
                ],
                pointRadius: "0",
                borderWidth: 1
            }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false,
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});