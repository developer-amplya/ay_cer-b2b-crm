$(document).ready(function () {

    //Inicializamos todas las tablas cuya clase sea datagrid para que sean Datatables
    //$('.datagrid').DataTable();
    $('.datagrid').DataTable({
        "searching": false, //true/false - Habilita/Deshabilita la búsqueda
        //"autoWidth": false,
        "paging": false, //true/false - Habilita/Deshabilita la paginación
        "lengthChange": false, //Si está habilitada la búsqueda, con false no permitimos cambiar el número de registros por página
        "scrollY": "200px", //Si no hay paginación habilita el scroll vertical pasada dicha altura
        "scrollCollapse": true,
        "scrollX": true, //Habilita el scroll horizontal en caso de ser necesario
        "ordering": false, //true/false - Habilita/Deshabilita la ordenación
        "language": {
            "sProcessing": "Procesando...",
            "sLengthMenu": "Mostrar _MENU_ registros",
            "sZeroRecords": "No se encontraron resultados",
            "sEmptyTable": "Ningún dato disponible en esta tabla",
            // "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
            // "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
            "sInfo": "",
            "sInfoEmpty": "",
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
    });

    //Después de grabar o modificar debemos mantener los datos de las tablas
    $('.datagrid').each(function () {
        var campo = $(this).data('campo-rel'); //El nombre del campo hidden de tipo columna que contiene los datos del datatable
        var datos_old = $('#' + campo + '_').val(); //El nombre del campo hidden que contiene todos los datos completos del datatable (grabables y no grabables)        
        var $table = $(this).DataTable();
        console.log("Datos old: " + datos_old);
        if ((datos_old != "") && (datos_old != "[]")) {
            datos_old = JSON.parse(datos_old);
            console.log("Datos old después JSON DECODE: " + datos_old[0]);
            for (var i = 0; i < datos_old.length; i++) {
                var datos = [];
                $.each(datos_old[i], function (clave, valor) {
                    console.log('Clave es ' + clave + ' y valor es: ' + valor);
                    datos.push(valor);
                });
                console.log("Insertando elemento: " + datos_old[i].c0);
                if (datos != []) {
                    $table.row.add(datos).draw();
                }
            }
        }

        //Ocultamos las columnas que no son visibles
        var cols_novisibles = [];
        var cols_novisi = String($(this).data('cols-novisibles'));
        if (cols_novisi != "") {
            console.log("COLUMNAS NO VISIBLES: " + cols_novisi);
            cols_novisibles = cols_novisi.split(',');
            for (var i = 0; i < cols_novisibles.length; i++) {
                console.log("Poniendo a invisible la columna "+i);                
                $table.column(parseInt(cols_novisibles[i])).visible(false, false);
            }
            $table.columns.adjust().draw(false); // adjust column sizing and redraw
        }

    });

    //Evento clic sobre una fila de un datatable
    $('.datagrid tbody').on('click', 'tr', function () {
        console.log("Entra evento seleccionar fila" + this);
        var table = $(this).parents('table'); //Tabla grid
        var tabla = table.DataTable();
        var tabla_form = table.data('form');
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var $filaform = $TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos     

        //Si está seleccionado quitamos la selección       
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            console.log("Entra a editar o eliminar la fila");
            tabla.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');

            //Subimos los datos a la tabla que contiene los campos
            var datos = tabla.row(this).data();
            if (datos) {
                //alert("Los datos son: " + datos);
                var $colform = $filaform.find('td');
                console.log('COLS: ' + $colform);
                var i = 0;
                $colform.each(function () {
                    var input = $(this).find('input,textarea,select');
                    //console.log('Input: '+input);
                    $(input).each(function () {
                        var valor = datos[i];
                        console.log('Valor a asignar: ' + valor);
                        input.val(valor); //Asignamos el valor
                        i = parseInt(i) + 1;
                        //console.log("Nuevo valor de i: " + i);
                    });
                });
            }
        }
    });

    $('.datagrid-rem').click(function () {
        console.log("Entra a eliminar.");
        var tabla_rel = $(this).data('tabla');
        console.log("TABLA ES: " + tabla_rel);
        var $TABLE = $('#' + tabla_rel); //ID de la tabla datagrid que contiene los datos
        var table = $TABLE.DataTable();

        table.row('.selected').remove().draw(false);

        //Vacíamos los datos de la tabla que contiene los campos
        var tabla_form = $(this).data('form'); //Tabla grid
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var $fila = $TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos
        var $colform = $fila.find('td');
        $colform.each(function () {
            var input = $(this).find('input,textarea,select');
            $(input).each(function () {
                $(this).val(''); //Vacíamos el input
            });
        });

    });

    //Evento clic sobre botón añadir fila de las tablas datagrid
    $('.datagrid-add').click(function () {
        console.log('Entra');
        var tabla_form = $(this).data('form');
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var tabla_rel = $(this).data('tabla');
        var $TABLE = $('#' + tabla_rel); //ID de la tabla datagrid que contiene los datos     
        var table = $TABLE.DataTable();
        //console.log('Llega aquí');
        var $fila = $TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos
        var $colform = $fila.find('td');

        var $datos = []; //Inicializamos el array que contendrá los datos a insertar
        var valido = true; //Si son válidos los datos los añadirá a la tabla
        //var id_fila = 0;
        $colform.each(function () {
            //var $td = $(this).find('td');
            //console.log($td);
            var input = $(this).find('input,textarea,select');
            var valor = '';
            console.log(input);
            $(input).each(function () {
                //console.log(this.type);
                //Leemos el tipo de dato y lo validamos
                tipo = this.type;
                if (tipo == 'number') {
                }
                //console.log($(this).val());
                valor = $(this).val();
                console.log('Valor es: ' + valor);
                $datos.push(valor);
                $(this).val(''); //Vacíamos el input
            });
        });

        console.log('DATOS: ' + $datos);

        var $tr = $TABLE.find('tr');
        var $insercion = true;
        $tr.each(function () {
            if ($(this).hasClass('selected')) {
                console.log("Estamos editando.");
                $insercion = false;
                //Estamos editando - Modificamos los datos de la fila seleccionada
                table.row(this).data($datos);
                //Ahora hay que eliminar la selección
            }
        });

        //Si se trata de una inserción añadimos la fila a la tabla datagrid
        if ($insercion) {
            console.log("Estamos insertando estos datos: " + $datos);
            table.row.add($datos).draw(false);
        }
    });

    //Evento clic botón guardar. Antes del submit recorremos todas las tablas datagrid para llevar la información al campo correspondiente
    $('.guardar-btn').click(function (e) {

        var entidad = $(this).data('entidad');

        //Recorremos todos los datatables para dejar en su campo hidden relacionado el JSON con los datos de la tabla
        $('.datagrid').each(function () {
            console.log("Vamos a ver un datagrid ... ");
            var $tr = $(this).find('tbody>tr'); //Filas que contienen los datos           
            var data = []; //Inicializamos el array que debemos construir con el valor del campo de tipo columnas a grabar
            var data_ = []; //Inicializamos el array que debemos construir con el valor del campo de tipo columnas completo (grabables y no grabables)
            var campo = $(this).data('campo-rel'); //El nombre del campo hidden de tipo columna al que asignaremos el array data            
            var table = $(this); //Tabla grid
            var tabla = table.DataTable();

            //Leemos las columnas no grabables

            var cols_nograbables = [];
            var cols_nograba = String($(this).data('cols-nograbables'));
            if (cols_nograba != "") {
                console.log("COLUMNAS NO GRABABLES: " + cols_nograba);
                cols_nograbables = cols_nograba.split(',');
            }

            //Recorremos las filas que contienen los datos
            $tr.each(function () {
                var h = {}; //Inicializamos las cabeceras
                var h_ = {} //Inicializamos las cabeceras
                var datos = tabla.row(this).data(); //Array que contiene los datos
                var i = 0;
                var k = 0;
                //Si la tabla tiene datos
                if (datos) {
                    console.log(" LOS DATOS SON: " + datos);
                    datos.forEach(function () {
                        console.log("Entramos a recorrer el array. I vale: " + i);
                        //Aquí tenemos que ver si debemos o no debemos grabarla

                        var grabar = true;
                        for (var j = 0; j < cols_nograbables.length; j++) {
                            if (parseInt(cols_nograbables[j]) == i) {
                                grabar = false;
                                //console.log("No grabar....");
                            }
                        }
                        if (grabar == true) {
                            //console.log("Grabando dato....");
                            h['c' + k] = datos[i];
                            k = parseInt(k) + 1;
                        }
                        h_['c' + i] = datos[i]
                        i = parseInt(i) + 1;

                        /*
                         h['c' + i] = datos[i];
                         i = parseInt(i) + 1;
                         */
                    });
                    data.push(h);
                    data_.push(h_);
                }
            });

            $('#' + campo).val(JSON.stringify(data));
            $('#' + campo + '_').val(JSON.stringify(data_));
        });

        //Si hay un ID cargado cambiamos el action del formulario a actualizar
        var id = $('#id').val();
        if (id != "") {
            $('#form-' + entidad).attr('action', '/actualizar_en_' + entidad);
        }

        //Comprobamos que se hayan pasado las validaciones de los inputs con HTML5        
        if ($('#form-' + entidad)[0].checkValidity() == true) {
            console.log("El formulario es válido.");
            $('#form-' + entidad).submit();
        } else {
            console.log("El formulario no es válido.");
            alert("Por favor, revise el formulario. Contiene datos que no son válidos.");
        }
        
        //$('#form-' + entidad).submit();

    });


    // evento: clic en botón nuevo ---------------------------------------------
    $('.nuevo-btn').click(function (e) {
        location.reload(true);
    });

});