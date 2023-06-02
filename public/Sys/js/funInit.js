menuInicio = (menu) => {
    console.clear()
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
        case 'turno':
            url = 'turno'
            break;
        case 'reporte':
            url = 'reporte'
            break;
        case 'conciliacion':
            url = 'conciliacion'
            break;
        case value:
            break;
        default:
            break;
    }
    fetch(url)
        .then((response) => response.text())
        .then((data) => {
            if (data == 'false') {
                notif(2, "Error!, Inicie Turno para Continuar");
                return
            } else {
                $('#pag-content').html(data);

            }
        })
        .catch((error) =>
            console.log(error)
        )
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

idioma_espanol = {
    "sProcessing": "Procesando...",
    "sLengthMenu": "Mostrar _MENU_ registros",
    "sZeroRecords": "No se encontraron resultados",
    "sEmptyTable": "Ningún dato disponible en esta tabla",
    "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
    "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
    "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
    "sInfoPostFix": "",
    "sSearch": "Buscar:",
    "sUrl": "",
    "sInfoThousands": ",",
    "sLoadingRecords": "Cargando...",
    "oPaginate": {
        "sFirst": "Primero",
        "sLast": "Último",
        "sNext": "Siguiente",
        "sPrevious": "Anterior"
    },
    "oAria": {
        "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
    }
}


let history = []

// todo----- start blockScreen --------
function jsRemoveWindowLoad() {
    // eliminamos el div que bloquea pantalla
    $("#WindowLoad").remove();

}
function jsShowWindowLoad(mensaje) {
    //eliminamos si existe un div ya bloqueando
    jsRemoveWindowLoad();

    //si no enviamos mensaje se pondra este por defecto
    if (mensaje === undefined) mensaje = "Procesando la información<br>Espere por favor";

    //centrar imagen gif
    height = 20; //El div del titulo, para que se vea mas arriba (H)
    var ancho = 0;
    var alto = 0;

    //obtenemos el ancho y alto de la ventana de nuestro navegador, compatible con todos los navegadores
    if (window.innerWidth == undefined) ancho = window.screen.width;
    else ancho = window.innerWidth;
    if (window.innerHeight == undefined) alto = window.screen.height;
    else alto = window.innerHeight;

    //operación necesaria para centrar el div que muestra el mensaje
    var heightdivsito = alto / 2 - parseInt(height) / 2; //Se utiliza en el margen superior, para centrar

    //imagen que aparece mientras nuestro div es mostrado y da apariencia de cargando
    imgCentro = "<div style='text-align:center;height:" + alto + "px;'><div  style='color:#000;margin-top:" +
        heightdivsito + "px; font-size:20px;font-weight:bold'>" + mensaje +
        "</div><i class='icono bx bx-sync'></i></div>";

    //creamos el div que bloquea grande------------------------------------------
    div = document.createElement("div");
    div.id = "WindowLoad"
    div.style.width = ancho + "px";
    div.style.height = alto + "px";
    $("body").append(div);

    //creamos un input text para que el foco se plasme en este y el usuario no pueda escribir en nada de atras
    input = document.createElement("input");
    input.id = "focusInput";
    input.type = "text"

    //asignamos el div que bloquea
    $("#WindowLoad").append(input);

    //asignamos el foco y ocultamos el input text 
    $("#focusInput").focus();
    $("#focusInput").hide();

    //centramos el div del texto
    $("#WindowLoad").html(imgCentro);

}
// todo----- end blockScreen ---------
// todo ---- callVisorPdf
callVisorPdf = (pdfCod64) => {
    try {
        const byteCharacters = atob(pdfCod64);
        const byteNumbers = new Array(byteCharacters.length);
        for (let i = 0; i < byteCharacters.length; i++) {
            byteNumbers[i] = byteCharacters.charCodeAt(i);
        }
        const byteArray = new Uint8Array(byteNumbers);
        const facturaBlob = new Blob([byteArray], { type: 'application/pdf' });
        const printDocument = (doc) => {
            const blobURL = URL.createObjectURL(doc);
            const iframe = document.createElement('iframe');
            iframe.style.display = 'none';
            iframe.src = `${blobURL}`;
            // Agrega el iframe a la página actual
            document.body.appendChild(iframe);
            iframe.addEventListener('load', () => {
                // Espera a que el iframe se cargue completamente antes de llamar a window.print()
                iframe.contentWindow?.focus();
                iframe.contentWindow?.print();
            });
        };
        printDocument(facturaBlob);
        return 'success'
    } catch (error) {
        return 'fail'
    }
}
function block_1(tipo) {
    console.log(tipo
    );
    (tipo == 0) ? jsShowWindowLoad() : $("#WindowLoad").remove();
}
function downFormData(id, tipo) {
    const form = document.querySelector(id);
    const datos = Object.fromEntries(new FormData(form));
    const text = JSON.stringify(datos);
    let response = ''; // Cambio const a let
    const params = new URLSearchParams();
    switch (tipo) {
        case 'tex':
            response = text;
            break;
        case 'obj':
            response = datos;
            break;
        case 'url':
            for (const key in datos) {
                params.append(key, datos[key]);
            }
            response = '?' + params.toString();
            break;
        default:
            response = 'no data'
            break;
    }
    return response;
}
