const menuInicio = (menu) => {
    switch (menu) {
        case 'inicio':
            url = 'home'
            break;
        case 'peaje':
            url = 'peaje'

            break;
        case value:

            break;
        case value:

            break;

        default:
            break;
    }
    fetch(url)
        .catch((error) => console.error(error))
        .then((response) => response.text())
        .then((data) => {
            $('#pag-content').html(data);
        })
}