const new_api_1 = new api_1('#form_conci_1', 'url');
async function query_data_1(data = '') {
    sectoresCarga_1('d')
    try {
        const datos = downFormData('#form_conci_1', 'url')
        const response = await new_api_1.conciliacion_1(datos)
        if (response.status != 'OK') {
            notif(4, 'Error en conciliacion de facturas')
            return
        }
        sectoresCarga_1('e')
        notif(1, 'Proceso Concluido.')
        document.querySelector('#p_response_conciliacion').innerHTML = ` 
    <p>
        Total Facturas En DB-Facturador:${response.countTotal} <br>
        Total Facturas En DB-Peaje: ${response.countPeaje}<br>
        Total Facturas Observadas:${response.countObs} <br>
        Factura Inicial: ${response.facInicial} | Factura Final: ${response.facFinal} 
    </p>
    `
        document.querySelector('#table_conciliacion').innerHTML =
            response.dataObs.map(function (p, i) {
                return h =
                    ` <tr>
                <td style="text-align: center">${p.id}</td>
                <td style="text-align: ">${parseInt(p.numero_factura)}</td>
                <td style="text-align: "><button class="btn btn-sm btn-danger" onclick=" fun_queryDataFac(${parseInt(p.numero_factura)})"> <i class=" fa fa-circle"></i> ? </button> </td>
                <td style="text-align: left">
                  <strong> Estado Documento Fiscal:</strong>  ${p.estado_documento_fiscal} <br>
                  <strong> Codigo Integracion:</strong> ${p.codigo_integracion}<br>
                  <strong> CUF:</strong> ${p.cufd} <br>
                  <strong> CUFD:</strong> ${p.cuf} 
                </td>
                <td style="text-align: ">${p.codigo_producto_sfe}</td>
                <td style="text-align: ">Bs.- ${p.monto_total}</td>
                <td style="text-align: ">${p.fecha_emision}</td>
            </tr>
            `
            }).join(' ')
    } catch (error) {
        sectoresCarga_1('e')
    }

}
function sectoresCarga_1(tipo = 'd') {
    switch (tipo) {
        case 'd':
            document.querySelector('#sec_btn_1').innerHTML = `
            <button class="btn btn-danger btn-sm" style="position:absolute; bottom:0;" disabled>
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                Cargando...
            </button>
            `
            document.querySelector('#table_conciliacion').innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center">
                    <div class="spinner-border"  role="status"> <span class="visually-hidden">Loading...</span></div>
                </td>
            </tr>
            `

            break;
        case 'e':

            document.querySelector('#sec_btn_1').innerHTML = `
            <button class="btn btn-danger btn-sm" style="position:absolute; bottom:0;">Realizar
                Conciliación</button>
            `
            break;

        default:
            break;
    }
}

async function fun_queryDataFac(id_fac) {
    block_1(0)
    try {
        const datoFact = await new_api_1.dataFact_1(id_fac)
        console.log(datoFact);
        if (datoFact.data == 'No Data') {
            notif(2, 'Verficado! Factura no registrada en DATA BASE-PEAJE.')
            block_1(1)
            return
        }
        notif(4, 'ALERTA! FACTURA OBSERVADA. "COMUNICARSE CON SISTEMAS"')
    } catch (error) {
        notif(5, 'Reintente Nuevamente');
        console.log('Error=>' + error);
    }
}