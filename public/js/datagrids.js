$(document).ready(function () {

    //Inicializamos todas las tablas cuya clase sea datagrid para que sean Datatables
    //$('.datagrid').DataTable({
    $('.datagrid').each(function () {
        var idtabla = $(this).attr("id");
        //console.log("DATA GRID - ID TABLA: " + idtabla);
        var $TABLE = $('#' + idtabla); //ID de la tabla datagrid que contiene los datos
        var campo = $(this).data('campo-rel'); //El nombre del campo hidden de tipo columna que contiene los datos del datatable
        var valor = $('#' + campo).val();
        //Como se trata de un Object, lo pasamos a array
        valor = $.map(eval(valor), function (value, index) {
            return [value];
        });
        ////console.log("CAMPO: " + campo + " VALOR " + valor);
        //El nombre del campo hidden que contiene todos los datos completos del datatable (grabables y no grabables)
        //Lo utilizaremos cuando de error al grabar o insertar
        var datos_old = $('#' + campo + '_').val();

        var table = $(this).DataTable({
            "searching": false, //true/false - Habilita/Deshabilita la búsqueda
            //"autoWidth": false,
            "paging": false, //true/false - Habilita/Deshabilita la paginación
            "lengthChange": false, //Si está habilitada la búsqueda, con false no permitimos cambiar el número de registros por página
            "scrollY": "400px", //Si no hay paginación habilita el scroll vertical pasada dicha altura
            "scrollCollapse": true,
            "scrollX": true, //Habilita el scroll horizontal en caso de ser necesario
            "ordering": false, //true/false - Habilita/Deshabilita la ordenación
            "language": {
                "sProcessing": "Procesando...",
                "sLengthMenu": "Mostrar _MENU_ registros",
                "sZeroRecords": "No se encontraron resultados",
                /*"sEmptyTable": "<caption></caption>Ningún dato disponible en esta tabla", con esta línea solucionamos los alerts por aviso de falta de encabezado de tabla
                 pero desparece el valor "Ningún dato disponible en esta tabla"*/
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

        table.clear().draw(); //Limpiamos la tabla

        //Columnas calculadas cuyos datos no vienen de gsBase
        var tdatagrid = document.querySelector('#' + idtabla);
        var cols_calculadas = tdatagrid.getAttribute('data-cols-calculadas');
        ////console.log((("COLUMNAS CALCULADAS: " + cols_calculadas);

        console.log("TIPO DE VALOR: " + typeof (valor));

        if (valor != "") {
            console.log("Valor del datagrid: ", valor);
            var tipo_dato = '';
            for (j = 0; j < valor.length; j++) {
                var datos = valor[j];
                ////console.log((("LOS DATOS SON: " + datos + " SU TIPO ES: " + typeof (datos));

                //MC - 13/06/2017 - Cuando falla la validación de laravel al enviar los datos, da error al escribir los datos de las tablas
                //Con esta comprobación queda resuelto
                if ((!Array.isArray(datos)) && (typeof (datos) == 'object')) {
                    tipo_dato = 'C';
                    ////console.log((("Es un object. Lo rellenaremos con el campo_");
                    break;
                }

                //Si se trata de un campo con una sola columna necesitamos pasarlo como un array también
                if (!Array.isArray(datos)) {
                    datos = [datos];
                }

                if ('c0' in datos) {
                    ////console.log((("ARRAY CON CLAVES");
                    tipo_dato = 'C';
                    break;
                }

                //Si hay columnas calculadas debemos aplicar la fórmula
                if (cols_calculadas !== null) {
                    ////console.log((("Tenemos que aplicar la fórmula de la columna calculada.");
                    var cols_calc = cols_calculadas.split(',');
                    for (z = 0; z < cols_calc.length; z++) {
                        ////console.log((("Entrando a aplicar el cálculo para la columna " + cols_calc[z]);
                        var new_datos = [];
                        var th = $(tdatagrid).find('th').eq(cols_calc[z]);
                        var formula = th.data('formula');
                        formula = formula.replace(/c\[/g, "datos[");
                        ////console.log((("FORMULA ES: " + formula);
                        if (formula !== "") {
                            var res = eval(formula);
                        } else {
                            var res = '';
                        }
                        ////console.log((("La fórmula a aplicar es: " + formula + " El resultado es: " + res);
                        var ult_pos = 0;
                        for (k = 0; k < cols_calc[z]; k++) {
                            new_datos.push(datos[k]);
                            ult_pos = k;
                        }
                        new_datos.push(res); //Insertamos el elemento calculado
                        for (k = ult_pos + 1; k < datos.length; k++) {
                            new_datos.push(datos[k]);
                        }
                        ////console.log((("Nuevo array de datos " + new_datos);
                        datos = new_datos;
                    }
                }

                //Insertamos los datos
                ////console.log((('Rellenar los datos de la tabla con el valor: ' + valor[j]);
                table.row.add(datos).draw(false);
            }
            //$(id).attr('value', json_valor); //Ponemos el valor en el campo hidden también


            if (tipo_dato === 'C') {
                ////console.log((("Procederemos a rellenar su valor con el array con claves!!");
                ////console.log((("Entra a rellenar los datos de la tabla con el valor de Datos old: " + datos_old);
                if ((datos_old !== "") && (datos_old !== "[]")) {
                    datos_old = JSON.parse(datos_old);
                    ////console.log((("Datos old después JSON DECODE: " + datos_old[0]);
                    for (var i = 0; i < datos_old.length; i++) {
                        var datos = [];
                        $.each(datos_old[i], function (clave, valor) {
                            ////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                            datos.push(valor);
                        });
                        ////console.log((("Insertando elemento: " + datos_old[i].c0);
                        if (datos !== []) {
                            table.row.add(datos).draw();
                        }

                    }
                }
            }

        }

        //Ocultamos las columnas que no son visibles
        var cols_novisibles = [];
        var cols_novisi = String($(this).data('cols-novisibles'));
        if (cols_novisi != "") {
            ////console.log((("COLUMNAS NO VISIBLES: " + cols_novisi);
            cols_novisibles = cols_novisi.split(',');
            for (var i = 0; i < cols_novisibles.length; i++) {
                ////console.log((("Poniendo a invisible la columna " + cols_novisibles[i]);
                table.column(parseInt(cols_novisibles[i])).visible(false, false);
            }
            table.columns.adjust().draw(false); // adjust column sizing and redraw
        }

        //Añadimos a cada fila del grid, que la primera celda sea un <a> para poder recibir el foco a través de teclado.
        $('#'+idtabla+' tbody').find("tr").each( function(){
            var valorPrimeraCelda = $(this).find('td:first').html();
            if (valorPrimeraCelda !== "Ningún dato disponible en esta tabla"){
                $(this).find("td:first").html('<a href="#" class="fake-tabindex-grid">' + valorPrimeraCelda + '</a>');
            }
            // En fclientes, el backend devuelve el marcador "Button_Insert" en la última
            // columna de GR_VISITAS. Lo convertimos aquí para que no se pierda al recargar.
            if (idtabla === 'tabla_fc_vis') {
                var valorUltimaCelda = $.trim($(this).find('td:last').text());
                if (valorUltimaCelda === 'Button_Insert') {
                    var idVisita = $.trim($(this).find('td:first').text());
                    if (idVisita !== '') {
                        $(this).find('td:last').html(
                            '<input type="hidden" id="FC_VISITA_' + idVisita + '" name="FC_VISITA_' + idVisita + '" class="form-control" value="' + idVisita + '">' +
                            '<button type="button" onclick="funcion_crea_clave_ajena(this,' + idVisita + ')" aria-labelledby="FC_VISITA_' + idVisita + '" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)" data-entidad="visitas" data-formulario="form-fclientes" data-clave-ajena="FC_VISITA_' + idVisita + '">' +
                            '<i class="glyphicon glyphicon-plus-sign"></i></button>'
                        );
                    }
                }
            }
        });

    });

    //Evento clic sobre una fila de un datatable
    $('.datagrid tbody').on('click', 'tr', function () {
        ////console.log((("Entra evento seleccionar fila" + this);
        var table = $(this).parents('table'); //Tabla grid
        var tabla = table.DataTable();
        var tabla_form = table.data('form');
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var $filaform = $TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos

        //Si está seleccionado quitamos la selección
        if ($(this).hasClass('selected')) {
            $(this).removeClass('selected');
        } else {
            ////console.log((("Entra a editar o eliminar la fila");
            tabla.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');

            //Subimos los datos a la tabla que contiene los campos
            var datos = tabla.row(this).data();
            if (datos) {
                //alert("Los datos son: " + datos);
                //console.log("Los datos son " + datos);

/*                // Probamos si pulsando sobre el th podemos ir a visitar el dato
                let respuesta = confirm("¿Quieres ver la Visita?");
                if (respuesta) {
                    fetch('visitas', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: new URLSearchParams({ id: datos[0] })
                    })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`Error: ${response.statusText}`);
                            }
                            // Asumimos que la respuesta del servidor contiene la URL completa
                            return response.text();
                        })
                        .then(htmlContent => {
                            document.body.innerHTML = htmlContent;
                        })
                        .catch(error => {
                            console.error('Error:', error);
                        });
                    ////window.location.href = "visitas&id=00001";
                }*/

                var $colform = $filaform.find('td');
                //console.log('COLS: ' + $colform);
                var i = 0;
                $colform.each(function () {
                    var input = $(this).find('input,textarea,select');
                    var botones = $(this).find('button');
                    //////console.log((('Input: '+input);
                    console.log('Botones: '+botones);
                    $(input).each(function () {
                        var valor = datos[i];
                        ////console.log((('Valor a asignar: ' + valor + ' en el input ', input);
                        //input.val(valor); //Asignamos el valor
                        //input.attr('value',valor); //Asignamos el valor
                        var id = $(this).attr("id");
                        $('#' + id).prop('value', valor);
                        i = parseInt(i) + 1;
                        //////console.log((("Nuevo valor de i: " + i);

                    });
                });
            }
        }
    });

    //Evento clic sobre botón borrar de las tablas datagrid
    $('.datagrid-rem').click(function () {
        ////console.log((("Entra a eliminar.");
        var tabla_rel = $(this).data('tabla');
        ////console.log((("TABLA ES: " + tabla_rel);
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
                //$(this).val(''); //Vacíamos el input
                //$(this).attr('value',""); //Vacíamos el input
                var id = $(this).attr("id");
                $('#' + id).prop('value', '');
            });
        });

    });

    //Evento clic sobre botón añadir fila de las tablas datagrid
    $('.datagrid-add').click(function () {
        console.log('@Añadir Fila');
        var tabla_form = $(this).data('form');
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var tabla_rel = $(this).data('tabla');
        var $TABLE = $('#' + tabla_rel); //ID de la tabla datagrid que contiene los datos
        var table = $TABLE.DataTable();
        //////console.log((('Llega aquí ',tabla_rel);
        var $fila = $TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos
        var $colform = $fila.find('td');

        var $datos = []; //Inicializamos el array que contendrá los datos a insertar
        var fila_valida = true; //Flag para validar los datos de la fila a introducir

        $colform.each(function () {
            var input = $(this).find('input,textarea,select');
            var valor = '';

            $(input).each(function () {
                //Comprobamos si el dato es válido
                var id_campo = $(this).attr('id');

                var valido = document.getElementById(id_campo).checkValidity();
                if (valido == false) {
                    fila_valida = false;
                }

                valor = $(this).val();

                //Comprobamos si además es requerido
                var requerido = document.querySelector('#' + id_campo).getAttribute('data-requerido');
                if ((requerido === "required") && (valor === "")) {
                    valido = false;
                    fila_valida = false;
                }

                ////console.log((("ID CAMPO " + id_campo + " Tipo dato: " + this.type + " Valor: " + valor + " VALIDO: " + valido + " REQUERIDO ES: " + requerido);
                $datos.push(valor);
                //$(this).val(''); //Vacíamos el input
            });
        });

        ////console.log(((" FILA VALIDA ", fila_valida);
        if (fila_valida) {
            //Vacíamos la fila
            ////console.log((("Vacíamos los datos de la fila");
            $colform.each(function () {
                var input = $(this).find('input,textarea,select');
                $(input).each(function () {
                    //$(this).val(''); //Vacíamos el input
                    //$(this).attr('value',''); //Vacíamos el input
                    var id = $(this).attr("id");
                    $('#' + id).prop('value', '');
                });
            });

            ////console.log((('DATOS a insertar/actualizar: ' + $datos);

            var $tr = $TABLE.find('tr');
            var $insercion = true;
            $tr.each(function () {
                if ($(this).hasClass('selected')) {
                    ////console.log((("Estamos editando.");
                    $insercion = false;
                    //Estamos editando - Modificamos los datos de la fila seleccionada
                    table.row(this).data($datos);
                    //Ahora hay que eliminar la selección
                }
            });

            //Si se trata de una inserción añadimos la fila a la tabla datagrid
            if ($insercion) {
                ////console.log((("Estamos insertando estos datos: " + $datos);
                table.row.add($datos).draw(false);
            }
        } else {
            ////console.log((("Hay datos incorrectos. Revisar!!!");
        }

        //Añadimos a cada fila del grid, que la primera celda sea un <a> para poder recibir el foco a través de teclado.
        $('#'+tabla_rel+' tbody').find("tr").each( function(){
            var valorPrimeraCelda = $(this).find('td:first').html();
            $(this).find("td:first").html('<a href="#" class="fake-tabindex-grid">' + valorPrimeraCelda + '</a>');
        });
    });

    //Evento clic sobre botón añadir fila para el campo PT_MAQ del formulario Apertura de Asistencias
    //Este botón es especial ya que sólo es posible añadir una fila a dicha tabla
    $('.datagrid-add-partes').click(function () {
        ////console.log((('@Añadir Fila en Partes');
        var tabla_form = $(this).data('form');
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var tabla_rel = $(this).data('tabla');
        var $TABLE = $('#' + tabla_rel); //ID de la tabla datagrid que contiene los datos
        var table = $TABLE.DataTable();
        var $fila = $TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos
        var $colform = $fila.find('td');

        var num_regs = table.data().length; //Número de filas que hay actualmente en la tabla
        if (num_regs === 0) {
            ////console.log((("LOS DATOS DE LA TABLA SON: ", num_regs);
        }

        var $datos = []; //Inicializamos el array que contendrá los datos a insertar
        var fila_valida = true; //Flag para validar los datos de la fila a introducir
        $colform.each(function () {
            var input = $(this).find('input,textarea,select');
            var valor = '';
            //////console.log(((input);
            $(input).each(function () {
                //Comprobamos si el dato es válido
                var id_campo = $(this).attr('id');

                var valido = document.getElementById(id_campo).checkValidity();
                if (valido == false) {
                    fila_valida = false;
                }

                valor = $(this).val();

                //Comprobamos si además es requerido
                var requerido = document.querySelector('#' + id_campo).getAttribute('data-requerido');
                if ((requerido === "required") && (valor === "")) {
                    valido = false;
                    fila_valida = false;
                }

                ////console.log((("ID CAMPO " + id_campo + " Tipo dato: " + this.type + " Valor: " + valor + " VALIDO: " + valido + " REQUERIDO ES: " + requerido);
                $datos.push(valor);
                //$(this).val(''); //Vacíamos el input
            });
        });

        ////console.log(((" FILA VALIDA ", fila_valida);
        if (fila_valida) {
            //Vacíamos la fila
            ////console.log((("Vacíamos los datos de la fila");
            $colform.each(function () {
                var input = $(this).find('input,textarea,select');
                $(input).each(function () {
                    var id = $(this).attr("id");
                    $('#' + id).prop('value', '');
                });
            });

            ////console.log((('DATOS a insertar/actualizar: ' + $datos);

            //Si se trata de una inserción añadimos la fila a la tabla datagrid
            if (num_regs === 0) {
                ////console.log((("Estamos insertando estos datos: " + $datos);
                table.row.add($datos).draw(false);
            } else {
                table.row(0).data($datos);
            }
        } else {
            ////console.log((("Hay datos incorrectos. Revisar!!!");
        }

        //Añadimos a cada fila del grid, que la primera celda sea un <a> para poder recibir el foco a través de teclado.
        $('#'+tabla_rel+' tbody').find("tr").each( function(){
            var valorPrimeraCelda = $(this).find('td:first').html();
            $(this).find("td:first").html('<a href="#" class="fake-tabindex-grid">' + valorPrimeraCelda + '</a>');
        });
    });

    //Evento botón + y - en Partes de Producción. Se visualiza el total de PX_LNA en el campo PX_TTT
    //Si lo ponemos en scripts.js no funciona, ya que el código de añadir/editar y eliminar fila se ejecutan después
    $('.total-partep').click(function (e) {
        ////console.log((('@Calcular Total Parte Producción.');
        calculaTotalParte();
    });

    //Evento clic sobre botón añadir fila de las tabla documental de clientes, artículos y proveedores
    $('.datagrid-add-documental').click(function () {
        ////console.log((('@Añadir Fila Documental y Grabar Registro');
        var tabla_form = $(this).data('form');
        var $TABLE_FORM = $('#' + tabla_form); //ID de la tabla que contiene los campos
        var tabla_rel = $(this).data('tabla');
        var $TABLE = $('#' + tabla_rel); //ID de la tabla datagrid que contiene los datos
        var table = $TABLE.DataTable();
        //////console.log((('Llega aquí ',tabla_rel);
        var $fila = $TABLE_FORM.find('tr[data-tipo=form]'); //La fila de la tabla que contiene los campos
        var $colform = $fila.find('td');
        //////console.log((('COLS: ',$colform);

        var $datos = []; //Inicializamos el array que contendrá los datos a insertar
        var fila_valida = true; //Flag para validar los datos de la fila a introducir
        $colform.each(function () {
            var input = $(this).find('input,textarea,select');
            var valor = '';
            //////console.log(((input);
            $(input).each(function () {
                //Comprobamos si el dato es válido
                var id_campo = $(this).attr('id');

                var valido = document.getElementById(id_campo).checkValidity();
                if (valido == false) {
                    fila_valida = false;
                }

                valor = $(this).val();

                //Comprobamos si además es requerido
                var requerido = document.querySelector('#' + id_campo).getAttribute('data-requerido');
                if ((requerido === "required") && (valor === "")) {
                    valido = false;
                    fila_valida = false;
                }

                ////console.log((("ID CAMPO " + id_campo + " Tipo dato: " + this.type + " Valor: " + valor + " VALIDO: " + valido + " REQUERIDO ES: " + requerido);
                $datos.push(valor);
                //$(this).val(''); //Vacíamos el input
            });
        });

        ////console.log(((" FILA VALIDA ", fila_valida);

        //Leemos la ruta destino del documento antes de vaciar los datos
        var destino = $('#id_path').val();

        if (fila_valida) {
            //Vacíamos la fila
            ////console.log((("Vacíamos los datos de la fila");
            $colform.each(function () {
                var input = $(this).find('input,textarea,select');
                $(input).each(function () {
                    //$(this).val(''); //Vacíamos el input
                    //$(this).attr('value',''); //Vacíamos el input
                    var id = $(this).attr("id");
                    $('#' + id).prop('value', '');
                });
            });

            ////console.log((('DATOS a insertar/actualizar: ' + $datos);

            var $tr = $TABLE.find('tr');
            var $insercion = true;
            $tr.each(function () {
                if ($(this).hasClass('selected')) {
                    ////console.log((("Estamos editando.");
                    $insercion = false;
                    //Estamos editando - Modificamos los datos de la fila seleccionada
                    table.row(this).data($datos);

                    if (sessionStorage.documento !== null) {

                        // movemos el archivo mediante AJAX a su localización definitiva
                        $.ajax({
                            async: true,
                            crossDomain: true,
                            url: "/mover_documento",
                            method: "POST",
                            data: {
                                origen: JSON.parse(sessionStorage.documento_origen),
                                destino: JSON.parse(sessionStorage.documento_destino)
                            },
                            success: function (response, txtStatus, xhr) {
                                ////console.log((('Respuesta:', response);
                            },
                            error: function (textStatus, errorThrown) {
                                ////console.log(((textStatus + ' ' + errorThrown);
                            }
                        });
                    }

                }
            });

            //Si se trata de una inserción añadimos la fila a la tabla datagrid
            if ($insercion) {
                ////console.log((("Estamos insertando estos datos: " + $datos);
                table.row.add($datos).draw(false);

                if (sessionStorage.documento !== null) {

                    // movemos el archivo mediante AJAX a su localización definitiva
                    $.ajax({
                        async: true,
                        crossDomain: true,
                        url: "/mover_documento",
                        method: "POST",
                        data: {
                            origen: JSON.parse(sessionStorage.documento_origen),
                            destino: JSON.parse(sessionStorage.documento_destino)
                        },
                        success: function (response, txtStatus, xhr) {
                            ////console.log((('Respuesta:', response);
                        },
                        error: function (textStatus, errorThrown) {
                            ////console.log(((textStatus + ' ' + errorThrown);
                        }
                    });
                }

            }

            //Forzamos el grabado del registro
            $('#teclado-guardar').click();

        } else {
            ////console.log((("Hay datos incorrectos. Revisar!!!");
        }

        //Añadimos a cada fila del grid, que la primera celda sea un <a> para poder recibir el foco a través de teclado.
        $('#'+tabla_rel+' tbody').find("tr").each( function(){
            var valorPrimeraCelda = $(this).find('td:first').html();
            $(this).find("td:first").html('<a href="#" class="fake-tabindex-grid">' + valorPrimeraCelda + '</a>');
        });
    });


});
