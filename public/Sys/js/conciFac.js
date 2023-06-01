const new_api_1 = new api_1('#form_conci_1', 'url');
async function query_data_1(data = '') {
    const datos = downFormData('#form_conci_1', 'url')
    const response= await new_api_1.conciliacion_1(datos)
    console.log(response);
}










// $(document).ready(function () {
//     // const table = $('#example2').DataTable({
//     //     lengthChange: false,
//     //     buttons: ['copy', 'excel', 'pdf', 'print']
//     // });
//     // table.buttons().container()
//     //     .appendTo('#example2_wrapper .col-md-6:eq(0)');
// });
// document.querySelector('#form_conci_1').addEventListener('submit', e => {
//     e.preventDefault();
//     const table = $('#example2').DataTable({
//         // serverSide: true,
//         processing: true,
//         lengthChange: false,
//         buttons: ['copy', 'excel', 'pdf', 'print']
//     });
//     table.buttons().container()
//         .appendTo('#example2_wrapper .col-md-6:eq(0)');
//     table.ajax.url('conciliacion/filtro_1' + downFormData('#form_conci_1', 'url')).load();
// })


