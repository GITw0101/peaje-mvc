console.clear();
function newSusc(param = 'dato') {
    $('#md_newSusc').modal('show');
}
showList_1 = () => {
    console.log('mostrar lista');
}

formCreateSusc = (id) => {
    form = new FormData(document.querySelector('#form_createSuscripcion'));
    option = {
        headers: {
            'X-CSRF-TOKEN': window.CSRF_TOKEN
        },
        body: form,
        method: "POST",
    }

    fetch(`suscripcion/create`, option)
        .then((response) => response.json())
        .then((data) => {
            showList_1(data)
        })
        .catch((error) => console.log(error))
}