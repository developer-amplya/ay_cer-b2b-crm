$(document).ready(function () {
    //Evento clic sobre botón añadir fila
    $('.table-addd').click(function () {
        console.log('Entra');
        var tabla_form = $(this).data('form');
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var tabla_rel = $(this).data('tabla'); 
        var $TABLE = $('#' + tabla_rel); //ID de la tabla que contiene los datos
        
        var $row=$TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos
        
        var ult_id=$TABLE.find('tr:last').attr('data-id-fila'); //El último id de fila de la tabla que contiene los datos

        console.log('Ultimo id: '+ult_id);
        
        var $datos = '';
        var valido = true; //Si son válidos los datos los añadirá a la tabla
        var id_fila = 0;
        $row.each(function () {
            var $td = $(this).find('td');
            console.log($td);
            var input = $td.find('input,textarea,select');
            var valor = '';
            console.log(input);
            $(input).each(function() {
                //console.log(this.type);
                //Leemos el tipo de dato y lo validamos
                tipo=this.type;
                if (tipo=='number'){
                }
                //console.log($(this).val());
                valor = $(this).val();
                console.log('Valor es: '+valor);
                $datos+='<td>'+valor+'</td>';
                $(this).val(''); //Vacíamos el input
            });            
        });
        console.log('DATOS: '+$datos);
        if (($datos!='')&&(valido)){
            id_fila=parseInt(ult_id)+1;
            $datos='<tr data-id-fila="'+id_fila+'" data-form="form_fp_prueba" >'+$datos+'<td><button type="button" class="editar-fila" value="E"></button></td><td><span class="table-remove glyphicon glyphicon-remove"></span></td></td></tr>';
            $TABLE.find('table').append($datos);
        } 
        
        /*
        //var $clone = $TABLE.find('tr.hide').clone(true).removeClass('hide table-line');
        var $row=$TABLE.find('tr[data-tipo=form]'); 
        var $datos = '';
        $row.each(function () {
            var $td = $(this).find('td');
            console.log($td);
            var input = $td.find('input,textarea,select');
            var valor = '';
            console.log(input);
            $(input).each(function() {
                //console.log(this.type);
                //console.log($(this).val());
                valor = $(this).val();
                console.log('Valor es: '+valor);
                $datos+='<td>'+valor+'</td>';
            });
            
        });
        if ($datos!=''){
            $datos='<tr>'+$datos+'<td><span class="table-remove glyphicon glyphicon-remove"></span></td></tr>';
            $TABLE.find('table').append($datos);
        } 
        */
    });

    //Evento clic sobre botón eliminar fila
    $('.table').on('click', '.table-remove', function () {
        console.log("Entra a eliminar fila");
        $fila=$(this).parents('tr').detach();
    });
    
    
    //Evento clic sobre botón editar fila
    $('.table').on('click', '.editar-fila', function () {
        console.log("Entra a editar la fila");
        $fila=$(this).parents('tr');
        var id=$fila.attr('data-id-fila');
        console.log('ID de la fila es: '+id);
        var tabla_form=$fila.data('form');
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var $filaform=$TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos     
        console.log('La fila del formulario es '+$filaform);
        var datos=[];        
        var $col = $fila.find('td');
        $col.each(function () {
            var valor = $(this).text();
            //console.log("El valor que está leyendo es: "+valor);
            datos.push(valor);            
        });
                
        console.log(datos);        
        var $colform=$filaform.find('td');
        console.log('COLS: '+$colform);
        var i=0;
        $colform.each(function () {
            var input = $(this).find('input,textarea,select');
            //console.log('Input: '+input);
            $(input).each(function() {
                var valor = datos[i];
                console.log('Valor a asignar: '+valor);           
                input.val(valor); //Asignamos el valor
                i=parseInt(i)+1;
                console.log("Nuevo valor de i: "+i);
            });
        });
            
    });
    
    //Evento clic sobre botón eliminar fila
    $('.borrar-fila').click(function () {
        console.log("Entra a eliminar fila");
        $(this).parents('tr').detach();
    });    
    
    //Evento clic sobre botón editar fila
    $('.editar-fila').click(function () {
        console.log("Entra a editar la fila");        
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