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
procesar_1 = (val) => {
    f1 = document.querySelector('#f1')
    f2 = document.querySelector('#f2')
    url = '?f1='



}
async function send_1(panel_1_filtro) {
    // try {
    //     const response = await fetch('conciliacion/filtro_1/?f1='++'20230101&f2=20230101');
    //     if (!response.ok) {
    //         throw new Error('Error al obtener la información');
    //     }
    //     const data = await response.json();
    //     return data
    // } catch (error) {
    //     throw new Error('Error al obtener los datos de la Api: ' + error.message);
    // }
}
