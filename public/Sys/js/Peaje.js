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
suma = 0
btn_emFac_1 = (tipo) => {
    // todo----- bloqueo de botones 
    blockOnOff(0, tipo)

    // todod------- evento solicitud y mostrar factura
    fetch('factura/emitir/' + tipo)
        .then(response => {
            // if (!response.ok) {
            //     throw Error(response.statusText);
            // }
            return response.json();
        })
        .then(data => {
            console.log(data);
            if (data.status == 200) {
                entFac_1(data, tipo);
                blockOnOff(1, tipo)
                notif(3, "Facturación Exitosa!")
                // ShowFacCod64(data.respansePDF)
                if (data.status == 200 && data.respansePDF == null || data.respansePDF == '') {
                    notif(4, 'Error, de impreción. #Factura agregada a la bitacora para rehimpreción')
                    blockOnOff(1, tipo);
                    histFact(data.idFactura, data.nrofactura, tipo)
                }
                try {
                    const byteCharacters = atob(data.respansePDF);
                    const byteNumbers = new Array(byteCharacters.length);
                    for (let i = 0; i < byteCharacters.length; i++) {
                        byteNumbers[i] = byteCharacters.charCodeAt(i);
                    }
                    const byteArray = new Uint8Array(byteNumbers);
                    const facturaBlob = new Blob([byteArray], { type: 'application/pdf' });
                    const printDocument = (doc) => {
                        const blobURL = URL.createObjectURL(doc);
                        const iframe = document.createElement('iframe');
                        iframe.style.display = 'none';
                        iframe.src = `${blobURL}`;
                        // Agrega el iframe a la página actual
                        document.body.appendChild(iframe);
                        iframe.addEventListener('load', () => {
                            // Espera a que el iframe se cargue completamente antes de llamar a window.print()
                            iframe.contentWindow?.focus();
                            iframe.contentWindow?.print();
                        });
                    };
                    printDocument(facturaBlob);
                } catch (error) {
                    histFact(data.idFactura, data.nrofactura, tipo)
                    notif(4, 'Error, de impreción. #Factura agregada a la bitacora para rehimpreción')
                }
            }
            if (data.status != 200) {
                notif(5, "Error!. No se pudo emitir Factura Prevalodara")
                blockOnOff(1, tipo)
            }
        })
        .catch(error => {
            console.log(error);
            blockOnOff(1, tipo)
            notif(5, "Error Interno en el servidor")
        });
}

async function btn_emFac(tipo) {
    blockOnOff(0, tipo)

    try {
        const respuesta = await fetch('factura/emitir/' + tipo);
        const data = await respuesta.json();
        console.log(data);
        if (data.status == 200) {
            entFac_1(data, tipo);
            blockOnOff(1, tipo)
            notif(3, "Facturación Exitosa!")
            histFact(data.idFactura, data.nrofactura, tipo)
            if (data.status == 200 && data.respansePDF == null || data.respansePDF == '') {
                notif(4, 'Error, de impreción. #Factura agregada a la bitacora para rehimpreción')
                blockOnOff(1, tipo);
                histFact(data.idFactura, data.nrofactura, tipo)
            }
            try {
                callVisorPdf(data.respansePDF)
            } catch (error) {
                notif(4, 'Error, de impreción. Dirijase a Imprecion de emergencia.')
            }
        }
        if (data.status != 200) {
            notif(5, "Error!. No se pudo emitir Factura Prevalodara")
            blockOnOff(1, tipo)
        }
    } catch (error) {
        notif(5, 'Tiempo de espera exedido, Recargue y Verifique!.')
        blockOnOff(1, tipo)
        console.log('Tiempo de espera exedido, Recargue y Verifique!.');
    }
}


function entFac_1(data, tipo) {
    // $('#ico_car').attr('class', 'bx bx-car');
    // $('#ico_mot').attr('class', 'bx bx-cycling');
    if (tipo == 'A') {
        $('#text_fact_auto').html(`Total:${data['cantidad']} | NRO.FAC.: ${data['nrofactura']}`);
    } else {
        $('#text_fact_moto').html(`Total:${data['cantidad']} | NRO.FAC: ${data['nrofactura']}`);
    }
}
blockOnOff = (est, tipo) => {
    est_btnAuto = document.getElementById('btn_fac_auto');
    est_btnMoto = document.getElementById('btn_fac_moto');
    (est == 0) ? jsShowWindowLoad() : $("#WindowLoad").remove();
    (tipo == "A" && est == 0) ? est_btnAuto.disabled = true : est_btnAuto.disabled = false;
    (tipo == "A" && est == 0) ? $('#ico_car').attr('class', 'icono bx bx-sync') : $('#ico_car').attr('class', 'bx bx-car');
    (tipo == "B" && est == 0) ? est_btnMoto.disabled = true : est_btnMoto.disabled = false;
    (tipo == "B" && est == 0) ? $('#ico_mot').attr('class', 'icono bx bx-sync') : $('#ico_mot').attr('class', 'bx bx-cycling');
}

histFact = (idFfac, nroFac, tipo) => {
    console.log(idFfac, nroFac, tipo);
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
    console.log(html);
    $('#contSecFac').html(html);
}
recuperaFac = (idFactura) => {
    fetch('factura/showPdf/' + idFactura)
        .then((response) => response.json())
        .then((dato) => ShowFacCod64(dato))
        .catch((error) => notif(5, "Error de conexión."));
}
ShowFacCod64 = (data) => {
    console.log(data);
    if (data['status'] == 504) {
        notif(4, 'Error de conexión con el servidor');
        return
    } if (data['status'] != 200) {
        notif(4, 'Error de recuperación');
        return
    }
    try {
        const byteCharacters = atob(data['pdf64']);
        const byteNumbers = new Array(byteCharacters.length);
        for (let i = 0; i < byteCharacters.length; i++) {
            byteNumbers[i] = byteCharacters.charCodeAt(i);
        }
        const byteArray = new Uint8Array(byteNumbers);
        const facturaBlob = new Blob([byteArray], { type: 'application/pdf' });
        const printDocument = (doc) => {
            const blobURL = URL.createObjectURL(doc);
            const iframe = document.createElement('iframe');
            iframe.style.display = 'none';
            iframe.src = `${blobURL}`;
            // Agrega el iframe a la página actual
            document.body.appendChild(iframe);
            // Espera a que el iframe se cargue completamente antes de llamar a window.print()
            iframe.addEventListener('load', () => {
                iframe.contentWindow?.focus();
                iframe.contentWindow?.print();
            });
        };
        printDocument(facturaBlob);
        $("#WindowLoad").remove();
        notif(3, "Rehimpreción registrada. ")
    } catch {
        notif(4, 'Error en Visualzación ')
        console.log('CodIdFac: no se pudo imprimir');
    }
}





