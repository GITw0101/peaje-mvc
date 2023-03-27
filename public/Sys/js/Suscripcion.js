console.clear();
function newSusc(param = 'dato') {
    $('#md_newSusc').modal('show');
}
showList_1 = () => {
    console.log('mostrar lista');
}

searchVehiculo = (ve, tipo = '1') => {
    console.log(ve, tipo);
    data = `?id=${ve}&tipo=${tipo}`;

    fetch('vehiculo/query_searchVehiculo_1' + data)
        .then((response) => response.json())
        .then((data) => mostrarVehiculo_L1(data.data))
        .catch((error) => console.error(error))
}
lista_1_vehiculos = []
mostrarVehiculo_L1 = (data) => {
    lista_1_vehiculos = data
    console.log(data);
    html = data.map(function (e, i) {
        return a = `
        <tr>
            <th scope="row"> ${e.vh_Placa}</th>
            <td>${e.vh_Propietario}</td>
            <td>${e.vh_Empresa}</td>
            <td><div class="col">
                <button type="button" class="btn btn-dark" onClick="addVehiSelec(${i})"><i class='bx bx-like me-0'></i>
            </button>
        </div></td>
        </tr>
        `;
    }).join(' ');
    document.querySelector("#tbodyListVehiculo_1").innerHTML = html;
}
lista_2_selecVehi = []
addVehiSelec = (i) => {
    lista_2_selecVehi.push(lista_1_vehiculos[i])
    showListVehiSelec()

}
deleteItem = (i) => {
    lista_2_selecVehi.splice(i, 1)
    showListVehiSelec()
}
showListVehiSelec = () => {
    html = lista_2_selecVehi.map(function (e, i) {
        return a = `
        <tr>
            <th scope="row"> ${e.vh_Placa}</th>
            <td>${e.vh_Propietario}</td>
            <td>${e.vh_Empresa}</td>
            <td><div class="col">
                <button type="button" class="btn btn-dark" onClick="deleteItem(${i})"><i class='bx bx-reset me-0'></i>
            </button>
        </div></td>
        </tr>
        `;
    }).join(' ');
    document.querySelector("#tableSelectVehiculo").innerHTML = html;
}




formCreateSusc = (id) => {
    if (lista_2_selecVehi.length <= 0) {
        notif(4, 'Seleccione Vehiculos')
        return
    }
    console.log(id);
    form = new FormData(document.getElementById(id));
    for (const dato of form) {
        console.log(dato);
    }
    form = $('#' + id).serialize();
    data = {
        ms_Respaldo: document.querySelector('#ms_Respaldo').value,
        ms_costo_total: document.querySelector('#ms_costo_total').value,
        ms_costo_indiviaul: document.querySelector('#ms_costo_indiviaul').value,
        ms_paseDia: document.querySelector('#ms_paseDia').value,
        ms_fechaInicio: document.querySelector('#ms_fechaInicio').value,
        ms_fechaFinal: document.querySelector('#ms_fechaFinal').value,
        dataVehiculos: lista_2_selecVehi
    };
    option = {
        method: "POST",
        headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)

    }
    fetch(`suscripcion/create`, option)
        .catch((error) => console.log(error))
        .then((response) => response.json())
        .then((data) => {
            if (data.resul == true) {
                showList_1(data)
                console.log(data);
                $('#' + id).trigger('reset');
                lista_2_selecVehi = []
                $('#md_newSusc').modal('hide');
                notif(3, "Suscripcion registrada!")
            }
            if (data.resul == false) {
                notif(5, "Error!. ")
            }

        })
}
showList_1 = () => {
    console.log('mostrar lista');
}