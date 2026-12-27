// Filtra las filas de la tabla mientras se escribe en el buscador
// Necesita un input con id="filtrar" y un tbody con class="buscar"
$(document).ready(function () {
    $('#filtrar').keyup(function () {
        var rex = new RegExp($(this).val(), 'i');
        $('.buscar tr').hide();
        $('.buscar tr').filter(function () {
            return rex.test($(this).text());
        }).show();
    })
});
