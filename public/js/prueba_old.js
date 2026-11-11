$(document).ready(function () {
    //Evento clic sobre botón añadir fila
    $('.table-add').click(function () {
        var tabla_rel = $(this).data('tabla');
        var $TABLE = $('#' + tabla_rel)
        var $clone = $TABLE.find('tr.hide').clone(true).removeClass('hide table-line');
        $TABLE.find('table').append($clone);
    });

    //Evento clic sobre botón eliminar fila
    $('.table-remove').click(function () {
        $(this).parents('tr').detach();
    });

    // A few jQuery helpers for exporting only
    jQuery.fn.pop = [].pop;
    jQuery.fn.shift = [].shift;

    //Evento clic botón guardar. Antes del submit recorremos todas las tablas editables para llevar la información al campo correspondiente
    $('#guardar-btn').click(function (e) {

        var entidad = $(this).data('entidad');

        $('.table-editable').each(function () {

            var $rows = $(this).find('tr:not(:hidden)');
            var headers = [];
            var data = [];
            var campo = $(this).data('campo-rel');

            //Obtenemos las cabeceras
            $($rows.shift()).find('th:not(:empty)').each(function () {
                headers.push($(this).text().toLowerCase());
            });

            // Turn all existing rows into a loopable array
            $rows.each(function () {
                var $td = $(this).find('td');
                var h = {};

                // Use the headers from earlier to name our hash keys
                headers.forEach(function (header, i) {
                    //h[header] = $td.eq(i).text();
                    // h['c' + i] = $td.eq(i).text();
                    //MC - 23/02/2017
                    //Accedemos al input o al select
                    //var $input = $td.eq(i).find('input,select');
                   
                    //var input = $td.eq(i).find('input,textarea,select').not(':input[type=button], :input[type=submit], :input[type=reset]');
                    var input = $td.eq(i).find('input,textarea,select');
                    $(input).each(function() {
                        //console.log(this.type);
                        //console.log($(this).val());
                        h['c' + i] = $(this).val();
                    });
                });

                data.push(h);
            });

            //Escribimos el resultado en el campo hidden relacionado
            $('#' + campo).val(JSON.stringify(data));

        });

        $('#form-' + entidad).submit();

    });

    //Evento clic botón nuevo.
    $('#nuevo-btn').click(function (e) {
        e.preventDefault();
        var entidad = $(this).data('entidad');
        $('#form-' + entidad).reset();
    });
});