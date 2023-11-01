console.clear()
SearchVeiculo = (event, text) => {
    if (event.key != 'Enter') return;
    url = 'peaje/query_showVehi_1'
    data = { 'lectura': text }
    dataEnvio = new URLSearchParams(data).toString()
    fetch(url + '?' + dataEnvio, {
        lectura: text
    })
        .catch((error) => console.log(error))
        .then((Response) => Response.json())
        .then((data) => viewDataVei(data))
}
viewDataVei = (data) => {
    if (data.estado == 'warning_0') {
        notif(5, 'Codigo Inexistente.');
        $('#inp_searchVehiculo').val('');
        $('#inp_searchVehiculo').focus();
        return
    }
    html_det = `
    <thead>
        <tr>
            <th style="text-align: right" width="10%" scope="col">Empresa</th>
            <th scope="col">${data.datos.vehiculo.vh_Empresa ?? ''}</th>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="col">PLACA</th>
            <th scope="col">${data.datos.vehiculo.vh_Placa ?? ''}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Propietario</th>
            <td>${data.datos.vehiculo.vh_Propietario ?? ''}</td>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Tipo</th>
            <td>${data.datos.vehiculo.vh_Tipo ?? ''}</td>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Marca</th>
            <td colspan="2">${data.datos.vehiculo.vh_Marca ?? ''} the Bird</td>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Modelo</th>
            <td colspan="2">${data.datos.vehiculo.vh_Modelo ?? ''} the Bird</td>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Color</th>
            <td colspan="2">${data.datos.vehiculo.vh_Color ?? ''} the Bird</td>
        </tr>
    </tbody>
    `
    $('#cont_detVehi').html(html_det);

    if (data.estado == 'warning_2') {
        notif(4, 'Sin Suscripcion Vigente');
        $('#inp_searchVehiculo').val('');
        $('#inp_searchVehiculo').focus();
        return
    }
    if (data.estado == 'warning_3') {
        notif(4, 'Sin Pases diario disponible');
        $('#inp_searchVehiculo').val('');
        $('#inp_searchVehiculo').focus();
        return
    }
    notif(3, 'Pase Autorizado');
    $('#inp_searchVehiculo').val('');
    $('#inp_searchVehiculo').focus();
    $('#rest_1').text(data.datos.contadores['rest_1']);
    $('#rest_2').text(data.datos.contadores['rest_2']);
    $('#rest_3').text(data.datos.contadores['rest_3']);
}
async function btn_emFac(tipo) {
    blockOnOff(0, tipo)
    try {
        const respuesta = await fetch('factura/emitir/' + tipo);
        const data = await respuesta.json();
        if (data.status == 200) {
            entFac_1(data, tipo);
            blockOnOff(1, tipo)
            notif(3, "Facturación Exitosa!")
            histFact(data.idFactura, data.nrofactura, tipo)
            if (callVisorPdf(data.respansePDF) == 'fail') {
                notif(4, 'Error, de impreción. Dirijase a Imprecion de emergencia.')
            }
        }
        if (data.status != 200) {
            console.log(data);
            blockOnOff(1, tipo)
            notif(5, "Error!. Latencia de conexión!")
        }
    } catch (error) {
        blockOnOff(1, tipo)
        if (error instanceof TypeError) {
            notif(5, 'warning')
            // ...
        } else {
            notif(5, 'Error de conexion!.')
        }
    }
}

function entFac_1(data, tipo) {
    // $('#ico_car').attr('class', 'bx bx-car');
    // $('#ico_mot').attr('class', 'bx bx-cycling');
    if (tipo == 'A') {
    } else {
    }
    switch (tipo) {
        case "A":
            $('#text_fact_auto').html(`<strong style="font-size: 2em"> Total:${data['cantidad']} </strong><br>
            NRO.FAC.: ${data['nrofactura']}`);
            break;
        case "B":
            $('#text_fact_moto').html(`<strong style="font-size: 2em"> Total:${data['cantidad']} </strong><br>
                NRO.FAC.: ${data['nrofactura']}`);
            break;
        case "C":
            $('#text_fact_sind').html(`<strong style="font-size: 2em"> Total:${data['cantidad']} </strong><br>
                NRO.FAC.: ${data['nrofactura']}`);
            break;

    }
}
blockOnOff = (est, tipo) => {
    est_btnAuto = document.getElementById('btn_fac_auto');
    est_btnMoto = document.getElementById('btn_fac_moto');
    est_btnSindicato = document.getElementById('btn_fac_sindicato');

    (est == 0) ? jsShowWindowLoad() : $("#WindowLoad").remove();
    (tipo == "A" && est == 0) ? est_btnAuto.disabled = true : est_btnAuto.disabled = false;
    (tipo == "A" && est == 0) ? $('#ico_car').attr('class', 'icono bx bx-sync') : $('#ico_car').attr('class', 'bx bx-car');
    (tipo == "B" && est == 0) ? est_btnMoto.disabled = true : est_btnMoto.disabled = false;
    (tipo == "B" && est == 0) ? $('#ico_mot').attr('class', 'icono bx bx-sync') : $('#ico_mot').attr('class', 'bx bx-cycling');
    (tipo == "C" && est == 0) ? est_btnSindicato.disabled = true : est_btnSindicato.disabled = false;
    (tipo == "C" && est == 0) ? $('#ico_mot').attr('class', 'icono bx bx-sync') : $('#ico_mot').attr('class', 'bx bx-cycling');
}

histFact = (idFfac, nroFac, tipo) => {
    datos = { idFfac: idFfac, nroFac: nroFac, tipo: tipo }
    history.push(datos)
    if (history.length == 3) {
        history.shift()
    }
    let hisInvertido = [];
    for (let i = history.length - 1; i >= 0; i--) {
        hisInvertido.push(history[i]);
    }
    html = hisInvertido.map((e, i) => {
        tipoBut = (e.tipo == 'A') ? `bx-car` : `bx-cycling`;
        tipoColor = (i == 0) ? `btn-danger` : `btn-dark`;
        return h = `
        <div class="col">
            <button  type="button" class="btn ${tipoColor}" onClick="recuperaFac(${e.idFfac})">${e.nroFac} <span class="badge bg-secondary"><i
                        class=" bx ${tipoBut}"></i></span>
            </button>
        </div>
        `
    })
    $('#contSecFac').html(html);
}
recuperaFac = (idFactura) => {
    fetch('factura/showPdf/' + idFactura)
        .then((response) => response.json())
        .then((dato) => {
            if (callVisorPdf(dato['pdf64']) == 'success') {
                notif(2, 'Re Visualización, Correcta y registrada');
            } else {
                notif(4, 'Error de recuperación');
            }
        })
        .catch((error) => notif(5, "Error de conexión."));
}