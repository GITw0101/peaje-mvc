menuInicio = (menu) => {
    switch (menu) {
        case 'inicio':
            url = 'pagHome'
            break;
        case 'peaje':
            url = 'peaje'
            break;
        case 'suscripcion':
            url = 'suscripcion'
            break;
        case 'vehiculos':
            url = 'vehiculo'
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
function notif(tipo, texto) {
    switch (tipo) {
        case 1:
            tipo = 'default'
            message = texto
            break;
        case 2:
            tipo = 'info'
            message = texto

            break;
        case 3:
            tipo = 'success'
            message = texto

            break;
        case 4:
            tipo = 'warning'
            message = texto

            break;
        case 5:
            tipo = 'error'
            message = texto

            break;
    }
    Lobibox.notify(tipo, {
        pauseDelayOnHover: true,
        size: 'mini',
        rounded: true,
        delayIndicator: false,
        continueDelayOnInactiveTab: false,
        position: 'top right',
        msg: texto
    });
}

/* Rounded corners Notifications */
function round_default_noti() {
    Lobibox.notify('default', {
        pauseDelayOnHover: true,
        size: 'mini',
        rounded: true,
        delayIndicator: false,
        continueDelayOnInactiveTab: false,
        position: 'top right',
        msg: 'Lorem ipsum dolor sit amet hears farmer indemnity inherent.'
    });
}

function round_info_noti() {
    Lobibox.notify('info', {
        pauseDelayOnHover: true,
        size: 'mini',
        rounded: true,
        icon: 'bx bx-info-circle',
        delayIndicator: false,
        continueDelayOnInactiveTab: false,
        position: 'top right',
        msg: 'Lorem ipsum dolor sit amet hears farmer indemnity inherent.'
    });
}

function round_warning_noti() {
    Lobibox.notify('warning', {
        pauseDelayOnHover: true,
        size: 'mini',
        rounded: true,
        delayIndicator: false,
        icon: 'bx bx-error',
        continueDelayOnInactiveTab: false,
        position: 'top right',
        msg: 'Lorem ipsum dolor sit amet hears farmer indemnity inherent.'
    });
}

function round_error_noti() {
    Lobibox.notify('error', {
        pauseDelayOnHover: true,
        size: 'mini',
        rounded: true,
        delayIndicator: false,
        icon: 'bx bx-x-circle',
        continueDelayOnInactiveTab: false,
        position: 'top right',
        msg: 'Lorem ipsum dolor sit amet hears farmer indemnity inherent.'
    });
}

function round_success_noti() {
    Lobibox.notify('success', {
        pauseDelayOnHover: true,
        size: 'mini',
        rounded: true,
        icon: 'bx bx-check-circle',
        delayIndicator: false,
        continueDelayOnInactiveTab: false,
        position: 'top right',
        msg: 'Lorem ipsum dolor sit amet hears farmer indemnity inherent.'
    });
}