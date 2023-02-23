showViewMenu = (ubi) => {
    fetch(ubi + '/home').catch((error) => console.error(error)).then((response) => response.text()).then((data) => printView(data));
}

printView = (data) => {

    $('#containerSis').html(data);
}