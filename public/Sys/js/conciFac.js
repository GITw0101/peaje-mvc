url = "conciliacion/filtro_1";
$(document).ready(function () {
    var table = $('#example2').DataTable({
        lengthChange: false,
        ajax: url,
        buttons: ['copy', 'excel', 'pdf', 'print']
    });

    table.buttons().container()
        .appendTo('#example2_wrapper .col-md-6:eq(0)');
});
document.querySelector('#form_conci_1').addEventListener('submit', e => {
    e.preventDefault();
    const data = Object.fromEntries(
        new FormData(e.target)
    )
    form = typeof (JSON.stringify(data))



    // Crear una instancia de URLSearchParams
    const params = new URLSearchParams();

    // Agregar los pares clave-valor al objeto URLSearchParams
    for (const key in data) {
        params.append(key, data[key]);
    }

    // Obtener la cadena de parámetros codificados
    const dataUrl = params.toString();
    console.log(dataUrl);
    console.log(data);
    console.log(data.f1);
    console.log(data.f2);
})



procesar_1 = (val) => {
    f1 = document.querySelector('#f1')
    f2 = document.querySelector('#f2')
    url = '?f1='


}
// async function send_1(panel_1_filtro) {
//     try {
//         const response = await fetch('conciliacion/filtro_1/?f1='++'20230101&f2=20230101');
//         if (!response.ok) {
//             throw new Error('Error al obtener la información');
//         }
//         const data = await response.json();
//         return data
//     } catch (error) {
//         throw new Error('Error al obtener los datos de la Api: ' + error.message);
//     }
// }
