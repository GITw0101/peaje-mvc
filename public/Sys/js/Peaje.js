console.clear()
SearchVeiculo = (event, text) => {
    if (event.key != 'Enter') return;
    url = 'peaje/query_showVehi_1'
    data = { 'lectura': text }
    fetch(url, data)
        .catch((error) => console.log(error))
        .then((Response) => Response.json())
        .then((data) => viewDataVei(data))
}
viewDataVei = (data) => {
    console.log(data);
    if (data.estado == 'warning_0') {
        notif(5, 'Codigo Inexistente');
        return
    }
    html_det = `
    <thead>
        <tr>
            <th style="text-align: right" width="10%" scope="col">Empresa</th>
            <th scope="col">${data.data.detVh.vh_Empresa ?? ''}</th>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="col">PLACA</th>
            <th scope="col">${data.data.detVh.vh_Placa ?? ''}</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Propietario</th>
            <td>${data.data.detVh.vh_Propietario ?? ''}</td>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Tipo</th>
            <td>${data.data.detVh.vh_Tipo ?? ''}</td>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Marca</th>
            <td colspan="2">${data.data.detVh.vh_Marca ?? ''} the Bird</td>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Modelo</th>
            <td colspan="2">${data.data.detVh.vh_Modelo ?? ''} the Bird</td>
        </tr>
        <tr>
            <th style="text-align: right" width="10%" scope="row">Color</th>
            <td colspan="2">${data.data.detVh.vh_Color ?? ''} the Bird</td>
        </tr>
    </tbody>
    `
    $('#cont_detVehi').html(html_det);

    if (data.estado == 'warning_2') {
        notif(4, 'Sin Suscripcion Vigente');
        return
    }
    if (data.estado == 'warning_3') {
        notif(4, 'Sin Pases diario disponible');
        return
    }

    console.log(data['data']['conteo']);
    notif(3, 'Pase Autorizado');
    $('#rest_1').text(data.data.contadores['rest_1']);
    $('#rest_2').text(data.data.contadores['rest_2']);
    $('#rest_3').text(data.data.contadores['rest_3']);
}

btn_emFac = (tipo) => {
    console.log(tipo);
    fetch('factura/emitir')
        .catch((error) => console.error(error))
        .then((response) => response.json())
        .then((data) => entFac_1(data))
}
async function imprimirTexto(texto) {
    try {
        // Abrir la conexión serial con la impresora térmica
        const puerto = await navigator.serial.requestPort();
        await puerto.open({ baudRate: USBPOS0 });

        // Codificar el texto en el formato adecuado para la impresora térmica (por ejemplo, en UTF-8)
        const enc = new TextEncoder();
        const data = enc.encode(texto + "\n"); // Añadir un salto de línea al final

        // Enviar los datos a la impresora térmica
        await puerto.write(data);

        // Cerrar la conexión serial con la impresora térmica
        await puerto.close();
    } catch (error) {
        console.error(error);
    }
}

function entFac_1(data) {

    console.log(data);
    html = `<p>View del PDF</p>`;
    $("#viewSrcPdf_fact1").html(html);
}


