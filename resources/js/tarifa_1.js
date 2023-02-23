eventFacturar = () => {
    console.log('se facturara');
    document.getElementById('inp_codBarras').focus();
}
$("#inp_codBarras").addEventListener("keydown", function (event) {
    if (event.key === "Enter") {
        console.log('preciono enter');
    }
});