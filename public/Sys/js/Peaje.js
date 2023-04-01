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

btn_emFac = (tipo) => {
    fetch('factura/emitir/' + tipo)
        .then(response => {
            if (!response.ok) {
                throw Error(response.statusText);
            }
            return response.json();
        })
        .then(data => {
            console.log(data);
            entFac_1(data)
        })
        .catch(error => {
            console.error('Error:', error);
        });
}


function entFac_1(data) {
    urlFactura = 'http://10.12.100.117/factura/showPdf/' + data['factura']
    // console.log(data.factura);

    $('#visualizadorPDf').attr('src', 'http://192.168.3.12:85/factura/showPdf/' + data['factura']);

    $('#md_viewFact').modal('show');

    // Carga el PDF
    // Abre el archivo PDF en una nueva ventana
    // var pdfWindow = window.open('http://10.12.100.117/factura/showPdf/' + data['factura'], "PDF");

    // Espera a que el archivo PDF se cargue completamente
    // pdfWindow.addEventListener('load', function () {
    // Imprime el archivo PDF
    //     pdfWindow.print();
    //     setTimeout(() => {
    //         pdfWindow.close()
    //     }, 10000);
    // });

    // pdfjsLib.getDocument(urlFactura).then(function (pdf) {
    //     pdf.getPage(1).then(function (page) {
    //         pdfUrl = URL.createObjectURL(pdf);
    //         printIframe = document.createElement('iframe');
    //         printIframe.style.width = '0';
    //         printIframe.style.height = '0';
    //         printIframe.src = pdfUrl;
    //         document.body.appendChild(printIframe);
    //         printIframe.contentWindow.print();
    //     });
    // });

}



