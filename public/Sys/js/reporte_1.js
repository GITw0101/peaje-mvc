

url = "query_factura/carga"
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
        "render": function (data, type, full, meta) {
            text = '---'
            if (full.fc_tipo == 'm') {
                text = 'moto'
            } 
            if (full.fc_tipo == 'v') {
                text = 'Auto'
            }
            if (full.fc_tipo == 's') {
                text = 'Sindicato'
            }
            return text
        }
    },
    {
        "render": function (data, type, full, meta) {
            return ttbody =
                `<a href="${full.fc_urlSin}" target="_blank">
                <i class="bx bx-link-alt "></i>
              </a>`
        }
    },

    {
        data: 'fc_numFac'
    },
    {
        "render": function (d, t, f, m) {
            estado = (f.fc_estDocFis == 'ANULADO') ? `<p style="font-size:12px; color:red">${f.fc_estDocFis}</p>` : `<p style="font-size:12px; color:green">${f.fc_estDocFis}</p>`;
            return estado;
        }
    },
    ],
});


selct_turnos = (id) => {
    nameUser = 'Usuario: ' + document.querySelector('#datU-' + id).innerHTML
    console.log(nameUser);
    document.querySelector('#cabezeraTab1Turno').innerHTML = nameUser
    document.querySelector('#cabezeraTab1Grafico').innerHTML = nameUser
    $('#selct_turnos').html('----------------->');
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
            <th scope="row">${e.id2}</th>
            <td>${e.t_carril ?? '-'} <br> <strong style="font-size:10px">${e.FECHA}</strong> </td>
            <td style="font-size:11px">${e.datmoto} <br>${e.datauto}</td>
            <td style="font-size:11px" ># ${e.t_idFacturaIncio} <br># ${e.t_idFinal}</td>
            <td>Bs.- ${e.t_Total}</td>
            <td>
                <button class="btn btn-youtube btn-sm"  onClick="printPDF_turnoReport(${e.id})"><i class="bx bx-printer "></i></button>
                <button class="btn btn-facebook btn-sm" onClick="showHistFact(${e.id})"><i class="bx bx-table"></i></button>
            </td>
        </tr>
        `
    });
    $('#selct_turnos').html(option);
    updateGrafico(data);
}

showHistFact = (id) => {
    $('#md_facturas_list').modal('show');
    table.clear();
    url = "query_factura/" + id
    console.log(url);
    table.ajax.url(url).load();
}

updateGrafico = (data) => {
    chart.updateOptions(
        {
            series: [
                {
                    name: 'MOTO',
                    data: data.moto
                }, {
                    name: 'AUTOS',
                    data: data.auto
                },],
            chart: {
                foreColor: '#9ba7b2',
                type: 'bar',
                height: 360
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                    endingShape: 'rounded'
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                show: true,
                width: 2,
                colors: ['transparent']
            },
            title: {
                text: 'Peaje Recaudaciones',
                align: 'left',
                style: {
                    fontSize: '14px'
                }
            },
            colors: ["#23bd7b", '#5e72e4', '#f5365c'],
            xaxis: {
                categories: data.turno_i,
            },
            yaxis: {
                title: {
                    text: 'Recaudación'
                }
            },
            fill: {
                opacity: 1
            },
            tooltip: {
                y: {
                    formatter: function (val) {
                        return "Bs.- " + val
                    }
                }
            }
        }
    )
}
var options = {
    series: [{
        name: 'Net Profit',
        data: [0]
    }],
    chart: {
        foreColor: '#9ba7b2',
        type: 'bar',
        height: 360
    },
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '55%',
            endingShape: 'rounded'
        },
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
    title: {
        text: 'Peaje Recaudaciones',
        align: 'left',
        style: {
            fontSize: '14px'
        }
    },
    colors: ["#23bd7b", '#5e72e4', '#f5365c'],
    xaxis: {
        categories: ['Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
    },
    yaxis: {
        title: {
            text: '$ (Recaudación)'
        }
    },
    fill: {
        opacity: 1
    },
    tooltip: {
        y: {
            formatter: function (val) {
                return "$ " + val + " thousands"
            }
        }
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
// todo ======= start MOD ANULACION DE FACUTURA==================
codFacturaAnulacion = 0
BuscarFac = () => {
    numFac = document.querySelector('#a_numFac').value;
    // fecFac = document.querySelector('#a_fechaFac').value;
    fetch('query_searchFac?' + 'num=' + numFac)
        .then((response) => response.json())
        .then((data) => showRespFac(data))
        .catch((error) => console.log(error))
}
showRespFac = (dat) => {
    codFacturaAnulacion = dat.data.id;
    if (dat.data == 'no-data') {
        notif(2, 'No se encontro Información')
        $('#contFacAnulacion').html('FACTURA SEGUN PARAMETRO NO ENCONTRADA');

        return
    }
    estFac = (dat.data.fc_estDocFis == "ANULADO") ? "style='color:red'" : "style='color:green'";
    var html = `
        Numero de Factura: <strong>${dat.data.fc_numFac}</strong><br>
        Fecha: <strong>${dat.data.fc_fechaEmi}</strong><br>
        Usuario: <strong>${dat.data.name}</strong><br>
        Tipo: <strong>${(dat.data.fc_tipo == 'm') ? 'Moto' : (dat.data.fc_tipo==='s')?'Sindicato':'Auto'}</strong><br>
        Turno: <strong> T-${dat.data.turno ?? '#'}</strong><br>
        Detalle: <strong ${estFac}>${dat.data.fc_estDocFis}</strong><br>
    `;
    $('#contFacAnulacion').html(html);

}
AnularFac = () => {
    if (codFacturaAnulacion <= 0 || codFacturaAnulacion == '') {
        notif(1, 'Seleccione Factura a Anular')
        return
    }
    jsShowWindowLoad()
    fetch('query_anularFacuta?' + 'id=' + codFacturaAnulacion)
        .then((response) => response.json())
        .then((data) => AnularFac_res(data))
        .catch((error) => {
            console.error('Error de anulación')
            notif(4, 'Error de anulacion Verfique información.')
            $("#WindowLoad").remove()

        })
}
AnularFac_res = (resp) => {
    console.log(resp);
    if (resp.status == 'OK') {
        notif(3, 'Anulacion Exitosa')
        $("#WindowLoad").remove()
        return
    }
    if (resp.estAnu == 200 && resp.act == 0) {
        notif(4, "Funcion no Sincronica. Notifique a Sistemas")
        $("#WindowLoad").remove()
        return
    }
    if (resp.data.codigo != 200) {
        notif(4, 'Factura ya fue Anulada ' + resp.data.respuesta)
        $("#WindowLoad").remove()
    }
}
// TODO======= end =====================================

// todo-------- REPORTE ANULACION DE FACTURAS 
async function fetchAnuladas(data) {
    url = 'query_show_fac_anuladas' + data;
    try {
        const response = await fetch(url);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error de Server');
        notif(5, "Error en Servidor");
        return
    }
}


function query_reportAnulacionFact() {
    fi = document.getElementById('inp_report_A_f1').value;
    ff = document.getElementById('inp_report_A_f2').value;
    if (fi == '' || ff == '') {
        notif(2, 'Info!. Complete rango de Fechas')
        return
    }
    const data = '?fi=' + fi + '&ff=' + ff;
    fetchAnuladas(data).then(result => {
        console.log(result);
        if (result.status == 'OK') {
            callVisorPdf(result.pdf)
        } else {
            notif(4, 'Error! Verifique datos de ingreso')
            console.log('La respuesta no está bien, estado HTTP:', result.status);
        }
    }).catch(error => {
        console.log('Ops Error!' + error);
    });
}
// todo================END====================

// todo ====== print ========
async function printPDF_turnoReport(id) {
    url = 'turno/repor_1/' + id
    try {
        const api = await fetch(url)
        const result = await api.text();
        console.log(result);
        callVisorPdf(result)
    } catch (error) {
        console.error('Error de Server' + error);
        notif(5, "Error en Servidor");
        return
    }
}