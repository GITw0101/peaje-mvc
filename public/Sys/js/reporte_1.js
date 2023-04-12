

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
            text = '---'
            if (full.fc_tipo == 'm') {
                text = 'moto'
            } if (full.fc_tipo == 'v') {
                text = 'Auto'
            }
            return text
        }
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
    option = data.turnos.map(function (e, i) {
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
    $('#selct_turnos').html(option);
    updateGrafico(data);
}

showHistFact = (id) => {
    url = "query_factura/" + id
    console.log(url);
    table.ajax.url(url).load();
}
updateGrafico = (data) => {
    chart.updateOptions({
        series: [{
            name: 'Vehiculos',
            data: data.auto
        }, {
            name: 'Motos',
            data: data.moto
        }],
        chart: {
            foreColor: '#9ba7b2',
            height: 360,
            type: 'area',
            zoom: {
                enabled: false
            },
            toolbar: {
                show: true
            },
        },
        colors: ["#5e72e4", '#23bd7b'],
        title: {
            text: 'Estado de recaudación',
            align: 'left',
            style: {
                fontSize: "16px",
                color: '#666'
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth'
        },
        xaxis: {
            type: 'datetime',
            categories: data.turno_i
        },
    })
}
var options = {
    series: [{
        name: "Desktops",
        data: [0]
    }],
    chart: {
        height: 350,
        type: 'line',
        zoom: {
            enabled: false
        }
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        curve: 'straight'
    },
    title: {
        text: 'Estado de recaudación',
        align: 'left'
    },
    grid: {
        row: {
            colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.5
        },
    },
    xaxis: {
        categories: [],
    }
};

var chart = new ApexCharts(document.querySelector("#grafico1"), options);
chart.render();

genReport = (tipo = 1) => {
    if (tipo == 1) {
        fecha_1 = $('#inp_report_f1').val();
        fecha_2 = $('#inp_report_f2').val();

        url = 'query_report_t1/?' + 'f1=' + fecha_1 + '&f2=' + fecha_2

        $('#emb_pdf_repor1').attr('src', url);
        $('#md_pdf1').modal('show');
    }
    if (tipo == 2) {
        fecha_1 = $('#inp_report_dia').val();

        url = 'query_report_t1/?' + 'f1=' + fecha_1 + '&tipo=dia'

        $('#emb_pdf_repor1').attr('src', url);
        $('#md_pdf1').modal('show');
    }
}