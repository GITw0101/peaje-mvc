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
btn_emFac = (tipo) => {
    histFact(tipo + (suma += 1), tipo)

    // if (tipo == 'A') {
    //     $('#ico_car').attr('class', 'icono bx bx-sync')
    //     document.getElementById('btn_fac_auto').disabled = true;
    // } else {
    //     $('#ico_mot').attr('class', 'icono bx bx-sync')
    //     document.getElementById('btn_fac_moto').disabled = true;

    // }
    // jsShowWindowLoad()


    // fetch('factura/emitir/' + tipo)
    //     .then(response => {
    //         if (!response.ok) {
    //             throw Error(response.statusText);
    //         }
    //         return response.json();
    //     })
    //     .then(data => {
    //         console.log(data);
    //         if (data.status == 200) {
    //             entFac_1(data, tipo);
    //             notif(3, "Facturación Exitosa!")
    //             const byteCharacters = atob(data.respansePDF);
    //             const byteNumbers = new Array(byteCharacters.length);
    //             for (let i = 0; i < byteCharacters.length; i++) {
    //                 byteNumbers[i] = byteCharacters.charCodeAt(i);
    //             }
    //             const byteArray = new Uint8Array(byteNumbers);
    //             const facturaBlob = new Blob([byteArray], { type: 'application/pdf' });
    //             const printDocument = (doc) => {
    //                 const blobURL = URL.createObjectURL(doc);
    //                 const iframe = document.createElement('iframe');
    //                 iframe.style.display = 'none';
    //                 iframe.src = `${blobURL}`;

    //                 // Agrega el iframe a la página actual
    //                 document.body.appendChild(iframe);

    //                 // Espera a que el iframe se cargue completamente antes de llamar a window.print()
    //                 iframe.addEventListener('load', () => {
    //                     iframe.contentWindow?.focus();
    //                     iframe.contentWindow?.print();
    //                 });
    //             };
    //             printDocument(facturaBlob);
    //             $("#WindowLoad").remove();
    //         }
    //         if (data.status != 200) {
    //             notif(5, "Error!. No se pudo emitir Factura Prevalodara")
    //             $("#WindowLoad").remove();
    //         }




    //     })
    //     .catch(error => {
    //         console.error('Error:', error);
    //     });
}


function entFac_1(data, tipo) {

    $('#ico_car').attr('class', 'bx bx-car');
    $('#ico_mot').attr('class', 'bx bx-cycling');
    if (tipo == 'A') {
        $('#text_fact_auto').html(`Total:${data['cantidad']} | NRO.FAC.: ${data['nrofactura']}`);
        document.getElementById('btn_fac_auto').disabled = false;
    } else {
        $('#text_fact_moto').html(`Total:${data['cantidad']} | NRO.FAC: ${data['nrofactura']}`);
        document.getElementById('btn_fac_moto').disabled = false;
    }
    const miDiv = document.getElementById("contSecFac");

    const nuevoContenido = "<p>Este es el nuevo contenido que se agregará al inicio del div</p>";
    miDiv.insertAdjacentHTML("afterbegin", nuevoContenido);
}

histFact = (datos, tipo) => {
    history.push(datos)
    if (history.length == 6) {
        history.shift()
    }
    html = history.map((e, i) => {
        tipoBut = (tipo == 'A') ? `bx-car` : `bx-cycling`;
        return h = `
        <div class="col" id="fac_sec">
            <button  type="button" class="btn btn-dark" onClick="recuFactura(${e.idFactura})">${e} <span class="badge bg-secondary"><i
                        class=" bx ${tipoBut}"></i></span>
            </button>
        </div>
        `
    }).join(' ')
    console.log(html);
    $('#contSecFac').html(html);
}




