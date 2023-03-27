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
    console.log(id);
    form = new FormData(document.getElementById(id));
    for (const dato of form) {
        console.log(dato);
    }
    form = $('#'+id).serialize();
    data = {
        nombre: form,
        data: lista_2_selecVehi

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
        .then((response) => response.json())
        .then((data) => {
            showList_1(data)
            console.log(data);
        })
        .catch((error) => console.log(error))
}
showList_1 = () => {
    console.log('mostrar lista');
}