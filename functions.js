/**
 * El propósito de este fichero es agrupar todas aquellas funciones que se
 * puedan usar de forma genérica en la aplicación
 */

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name obtenerTodosRegistros
 * @param {string} entidad Nombre de la tabla
 * @param {string} campos_a_mostrar Campos que se mostrarán en la lista
 * @param {string} callback función de retorno
 * @returns {undefined}
 * @description esta función se usa para obtener los resultados de las búsquedas,
 * tanto en búsqueda global de la entidad como para claves ajenas
 */
function obtenerTodosRegistros(entidad, campos_a_mostrar, callback, argumentos, preguntas, orden) {

    ////console.log((('@obtenerTodosRegistros', 'Preguntas: ', preguntas, 'Orden: ', orden);
    console.log("Campos a Mostar:",campos_a_mostrar.replaceAll(',',' ').replace('id','0'));
    let campos =campos_a_mostrar.replaceAll(',',' ').replace('id','0');
    if (preguntas === undefined || preguntas === "") {
        preguntas = '[]';
    }

    if (orden === undefined || orden === "") {
        orden = '[]';
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    if(preguntas !== undefined || orden !== undefined){
        $.ajax({
            type: 'POST',
            url: '/obtener_registros_preguntas_orden/' + entidad + '/' + preguntas + '/' + orden + '/' + campos,
            data: '_token = <?php echo csrf_token() ?>',
            beforeSend: function() {
                // Mostrar un mensaje de carga o procesamiento
                console.log('Petición Inicial');
                $('#mensaje').html('Procesando solicitud...');
                $('#loading-spinner').show(); // Mostrar el spinner
            },    // Evento de progreso
            progress: function(e) {
                console.log('Cargando...');
            },
            xhr: function () {
                console.log('Cargando xhr...');
                var xhr = new window.XMLHttpRequest();
                // Incio la descarga ha terminado GsBase
                xhr.addEventListener('loadstart', function() {
                    console.log('Descarga iniciada');
                });
                // Fin de la descarga desde gsBase
                xhr.addEventListener('loadend', function() {
                    console.log('Descarga finalizada');
                });
                //Download progress
                xhr.addEventListener("progress", function (evt) {
                    console.log('Cargando datos:',evt.loaded,evt.total);
                    //console.log( evt.loaded);
                    //console.log(evt.lengthComputable); // false
                    if (evt.lengthComputable) {
                        var percentComplete = evt.loaded / evt.total;
                        progressElem.html(Math.round(percentComplete * 100) + "%");
                        //callback(data.registros, campos_a_mostrar);
                    } else {
                        console.log('Cargando Listener');
                    }
                }, false);
                return xhr;
            },
            success: function (data) {

                //////console.log(((data.registros);
                if (argumentos === undefined) {

                    callback(data.registros, campos_a_mostrar);
                } else {

                    callback(data.registros, campos_a_mostrar, argumentos);
                }

                // llamada a la función que crea la lista
                //callback(data.registros, campos_a_mostrar);

            }, error: function (textStatus, errorThrown) {
                $('#loading-spinner').hide(); // Ocultar el spinner
                console.log(JSON.stringify(textStatus) + ' ' + errorThrown);
            },
            complete: function() {
                // Código a ejecutar siempre después de la petición
                $('#loading-spinner').hide(); // Ocultar el spinner
                console.log('Petición completada');
            }
        });
    }
    else{
        $.ajax({
            type: 'POST',
            url: '/obtener_registros/' + entidad + '/' + preguntas + '/' + orden,
            data: '_token = <?php echo csrf_token() ?>',
            beforeSend: function() {
                // Mostrar un mensaje de carga o procesamiento
                console.log('Petición Inicial');
                $('#mensaje').html('Procesando solicitud...');
                $('#loading-spinner').show(); // Mostrar el spinner
            },
            success: function (data) {

                //////console.log(((data.registros);
                if (argumentos === undefined) {

                    callback(data.registros, campos_a_mostrar);
                } else {

                    callback(data.registros, campos_a_mostrar, argumentos);
                }

                // llamada a la función que crea la lista
                //callback(data.registros, campos_a_mostrar);

            }, error: function (textStatus, errorThrown) {
                $('#loading-spinner').hide(); // Ocultar el spinner
                console.log(JSON.stringify(textStatus) + ' ' + errorThrown);
            },
            complete: function() {
                // Código a ejecutar siempre después de la petición
                $('#loading-spinner').hide(); // Ocultar el spinner
                console.log('Petición completada');
            }
        });

    }

}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name crearListaFiltrada
 * @param {object} registros Resultado de la búsqueda
 * @param {string} campos_a_mostrar Campos que se mostrarán en la lista
 * @returns {undefined}
 * @description Función que crea la lista de resultados de la búsqueda
 */
function crearListaFiltrada(registros, campos_a_mostrar, campos_cabecera) {

    ////console.log((('@crearListaFiltrada');
    var html = '';
    var campos_a_mostrar = campos_a_mostrar.split(',');
    var campos_filtrar = sessionStorage.campos_filtrar.split(',');
    var campos_filtrar_nombre =sessionStorage.campos_filtrar_nombre.split(',');

    /*if(campos_a_mostrar.indexOf('PG_NMBA') !== -1){
        ////console.log((('Cambiar title del dialogo de busqueda');
        //document.getElementById('titulo_busqueda').textContent = 'Previsión de Pagos';
        $('#titulo_busqueda').text('Previsión de Pagos');
    }*/
    var html_new='        var filtros = [\n' +
        '            { id: 1, name: "Pais2" },\n' +
        '            { id: 2, name: "Forma de Pago" }\n' +
        '        ];';
    html_new=' var filtros =[';
    //var campos_cabecera_new = campos_cabecera.split(',');
    var campos_cabecera_new = campos_cabecera;
    var campos_cabecera_new2 = campos_cabecera_new+','+campos_filtrar_nombre;
    var campos_cabecera_new2 =campos_cabecera_new2.split(',');

    var campos_a_mostrar_new= campos_a_mostrar+','+campos_filtrar;
    var campos_a_mostrar_new =campos_a_mostrar_new.split(',');

    console.log(campos_cabecera_new2,campos_a_mostrar_new);
    for (j = 0; j < campos_cabecera_new2.length; j++) {
        html_new += '{id:"'+campos_a_mostrar_new[j].trim()+'",name:"'+ campos_cabecera_new2[j].trim() + '"},\n';
    }
    html_new+='];';
    var campos_cabecera_new2 =campos_cabecera_new2+"";
    var campos_a_mostrar_new =campos_a_mostrar_new+"";
    html_new+=' var campos_cabecera_new='+JSON.stringify(campos_cabecera_new)+';';
    html_new+=' var campos_a_mostrar_new=\"'+(campos_a_mostrar)+'\";';
    $('#datos-filtro').html('<script> '+html_new+'</script>');

    if (campos_cabecera !== undefined) {
        var campos_cabecera = campos_cabecera.split(',');
        html += '<tr>';
        //html += '<thead>';
        //data-sort="'+campos_a_mostrar[j]+' "
        //Construimos la cabecera con las columnas del listado
        for (j = 0; j < campos_cabecera.length; j++) {
            html += ' <th class="sort" data-sort="' + campos_a_mostrar[j].trim() + '">' + campos_cabecera[j] + '</th>';
        }
        html += '</tr>';
        $('thead.list-header').html(html);
        html = '';
    }

   //console.log(registros);
    if (Array.isArray(registros)) {
        for (i = 0; i < registros.length; i++) {
            html += '<tr>';

            for (j = 0; j < campos_a_mostrar.length; j++) {

                var campo = 'registros[' + i + '].' + campos_a_mostrar[j];
                //html += '<td class="registro" data-id-registro="' + (("id" in registros[i]) ? registros[i].id : registros[i][campos_a_mostrar[0]]) + '" data-id-campo="' + (("id" in registros[i]) ? "id" : campos_a_mostrar[0]) + '"> ' + eval(campo) + '</td>';
                html += '<td class="' + campos_a_mostrar[j].trim() + ' registro" data-id-registro="' + (("id" in registros[i]) ? registros[i].id : registros[i][campos_a_mostrar[0]]) + '" data-id-campo="' + campos_a_mostrar[j].trim() + '"> ' + (j === 0 ? '<a href="#" class="fake-tabindex">' : '') + eval(campo) + (j === 0 ? '</a>' : '') + '</td>';

            }
            //html += '<td class="registro" data-id-registro="' + registros[i].id + '"></td>';
            //Si el registro con tiene la propiedad 'id', ésta se establace como data-id, en caso contrario, se establece el primer campo a mostrar (que será: idBajaEntidad, idCategoriaEmpleado, etc.)
            //////console.log(((registros[i][campos_a_mostrar[0]]);
            //html += '<td class="registro" data-id-registro="' + (("id" in registros[i]) ? registros[i].id : registros[i][campos_a_mostrar[0]]) + '" data-id-campo="' + (("id" in registros[i]) ? "id" : campos_a_mostrar[0]) + '"><i class="glyphicon glyphicon-ok-sign"></i></td>';

            html += '</tr>';
        }
    } else {
        html += '<tr>';

        for (j = 0; j < campos_a_mostrar.length; j++) {

            var campo = 'registros.' + campos_a_mostrar[j];
            //html += '<td class="' + campos_a_mostrar[j] + '"> ' + eval(campo) + '</td>';
            html += '<td class="registro" data-id-registro="' + (("id" in registros) ? registros.id : registros[campos_a_mostrar[0]]) + '" data-id-campo="' + (("id" in registros) ? "id" : campos_a_mostrar[0]) + '"> ' + eval(campo) + '</td>';
        }
        //html += '<td class="registro" data-id-registro="' + registros.id + '"></td>';
        //Si el registro con tiene la propiedad 'id', ésta se establace como data-id, en caso contrario, se establece el primer campo a mostrar (que será: idBajaEntidad, idCategoriaEmpleado, etc.)
        //////console.log(((registros[campos_a_mostrar[0]]);
        //html += '<td class="registro" data-id-registro="' + (("id" in registros) ? registros.id : registros[campos_a_mostrar[0]]) + '" data-id-campo="' + (("id" in registros) ? "id" : campos_a_mostrar[0]) + '"><i class="glyphicon glyphicon-ok-sign"></i></td>';

        html += '</tr>';

    }
    //


    // escribimos la lista en el DOM
    $('tbody.list').html(html);

    // llamamos a la clase que filtrará la lista
    filtrarLista(campos_a_mostrar);
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name filtrarLista
 * @param {array} campos_a_mostrar
 * @returns {undefined}
 * @description Esta función convierte la lista en una instancia de la clase List,
 * lo que nos permitirá filtrar dicha lista
 */
/*function filtrarLista(campos_a_mostrar) {

 ////console.log((('@filtrarLista');

 var options = {
 valueNames: campos_a_mostrar,
 page: 10,
 plugins: [
 ListPagination({})
 ]
 };
 ////console.log(((options);
 var listaBusqueda = new List('buscador', options);
 }
 */
function filtrarLista(campos_a_mostrar) {

    ////console.log((('@filtrarLista');

    var options = {
        valueNames: campos_a_mostrar,
        page: 10,
        pagination: [{
            name: "pagination",
            paginationClass: "pagination",
            outerWindow: 5
        }]
    };
    ////console.log(((options);
    var listaBusqueda = new List('buscador', options);
}


/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name obtenerUnRegistro
 * @param {number} id
 * @param {string} entidad
 * @returns {undefined}
 * @description Función que recupera un registro completo al hacer clic en una
 * línea de la lista de búsqueda/filtrado. Posteriormente los datos se escriben
 * en el formulario desde el que se realizó la búsqueda
 */
function obtenerUnRegistro(id, entidad) {

    ////console.log((('@obtenerUnRegistro');

    //////console.log((('Valore entidad: ' + entidad + ', tipo: ' + typeof entidad);

    //////console.log((('Valore id: ' + id + ', tipo: ' + typeof id);
    var campo = 'id';
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        type: 'POST',
        url: '/obtener_registro/' + entidad + '/' + id,
        //url: '/obtener_registro/' + entidad + '/' + campo + '/' + id,
        data: '_token = <?php echo csrf_token() ?>',
        success: function (data) {

            // usado para recuperar los datos cuando volvemos de visualizar
            // un registro asociado (hemos clicado en "Volver")
            ////console.log((('Se guarda en sesión el registro', data.registro);
            sessionStorage.registro_activo = JSON.stringify(data.registro);

            var registro_activo = 'sessionStorage.registro_activo_' + entidad + ' = JSON.stringify(data.registro)';
            //eval(registro_activo);

            // llamada a la función que escribe los datos en el formulario
            escribirDatos(data.registro, entidad);

        }, error: function (textStatus, errorThrown) {

            ////console.log(((textStatus + ' ' + errorThrown);
        }
    });
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name escribirDatos
 * @param {object} registro
 * @param {string} entidad
 * @returns {undefined}
 */
function escribirDatos(registro, entidad) {

    // estos datos se toman del campo hidden
    //Campos texto
    ////console.log((('@escribirDatos');
    ////console.log(((entidad);
    ////console.log(((registro);

    var campos_ajenas = [];
    var ls_ajenas = $("input[data-entidad='" + entidad + "']").data('campos-ajenas');
    if (ls_ajenas != "") {
        campos_ajenas = ls_ajenas.split(',');
    }

    var campos = [];
    var ls_campos = $("input[data-entidad='" + entidad + "']").data('campos');
    if (ls_campos != "") {
        campos = ls_campos.split(',');
    }

    //Campos booleanos
    var campos_boleanos = [];
    var ls_boleanos = $("input[data-entidad='" + entidad + "']").data('campos-boleanos');
    if (ls_boleanos != "") {
        campos_boleanos = ls_boleanos.split(',');
    }

    //MC - 28/02/2017 - Campos select
    var campos_select = [];
    var ls_select = $("input[data-entidad='" + entidad + "']").data('campos-select');
    if (ls_select != "") {
        campos_select = ls_select.split(',');
    }

    //MC - 16/03/2017 - campos grid
    var campos_grid = [];
    var ls_grid = $("input[data-entidad='" + entidad + "']").data('campos-grid');
    if (ls_grid != "") {
        campos_grid = ls_grid.split(',');
    }

    //MC - 24/03/2017 - campos textarea
    var campos_textarea = [];
    var ls_textarea = $("input[data-entidad='" + entidad + "']").data('campos-textarea');
    if (ls_textarea != "") {
        campos_textarea = ls_textarea.split(',');
    }

    // escribimos los campos de texto
    for (i = 0; i < campos.length; i++) {
        var id = '#' + campos[i];
        var campo = 'registro.' + campos[i];
        var valor = eval(campo);

        /*
         * No funciona, comentado temporalmente
         * var r = /\\u([\d\w]{4})/gi;
         valor = valor.replace(r, function (match, grp) {
         return String.fromCharCode(parseInt(grp, 16));
         });
         valor = unescape(valor);*/

        //////console.log((('CAMPO TEXTO: ' + campo + ' VALOR: ' + valor);
        ////console.log((('CAMPO TEXTO: ' + campo + ' VALOR: ' + eval(campo));
        //$(id).attr('value', eval(campo)); // utilizamos attr en lugar de val
        // porque val no cambia el código fuente y no se puede acceder al
        // valor posteriormente desde javascript
        $(id).prop('value', eval(campo));
    }

    // marcamos los radio button
    for (i = 0; i < campos_boleanos.length; i++) {
        var name = campos_boleanos[i];
        var value = 'registro.' + campos_boleanos[i];
        ////console.log((('CAMPO BOOLEANO: ' + campos_boleanos + ' VALOR: ' + value);
        $("input:radio[name=" + name + "][value=" + eval(value) + "]").attr('checked', true);
    }


    //MC - 28/02/2017 - Ponemos el valor en los campos select
    ////console.log((('Campos select ' + campos_select);
    for (i = 0; i < campos_select.length; i++) {

        var id = '#' + campos_select[i];
        var campo = 'registro.' + campos_select[i];
        var valor = eval(campo);
        ////console.log((('ID: ' + id + ' CAMPO: ' + campo + ' VALOR: ' + valor);

        if (valor !== "") {
            ////console.log((('Entra a poner valor: ' + valor);
            //$(id + " option[value=" + eval(campo) + "]").attr("selected", true);
            $(id).val(valor);
        } else {
            ////console.log((('No hay valor.');
            $(id).val($(id + " option:first").val());
            //var nuevo_valor = $(id).val();
        }
    }

    //MC - 28/02/2017 - Rellenamos los datos de los campos grid
    ////console.log((('Campos grid ' + campos_grid);
    for (i = 0; i < campos_grid.length; i++) {

        var id = '#' + campos_grid[i];
        var campo = 'registro.' + campos_grid[i];
        var valor = eval(campo);
        //Como se trata de un Object, lo pasamos a array
        valor = $.map(eval(valor), function (value, index) {
            return [value];
        });

        var json_valor = JSON.stringify(valor);
        ////console.log((('ID: ' + id + ' CAMPO: ' + campo + ' VALOR: ' + valor + ' JSON VALOR: ' + json_valor);
        var idtabla = $(id).data('tabla');
        var $TABLE = $('#' + idtabla); //ID de la tabla datagrid que contiene los datos
        var table = $TABLE.DataTable();

        table.clear().draw(); //Limpiamos la tabla

        //Columnas calculadas cuyos datos no vienen de gsBase
        var tdatagrid = document.querySelector('#' + idtabla);
        console.log('tdatagrid', idtabla,valor);
        var cols_calculadas = tdatagrid.getAttribute('data-cols-calculadas');
        ////console.log((("COLUMNAS CALCULADAS -: " + cols_calculadas);

        if (valor != []) {
            //////console.log((('Entra a rellenar los datos de la tabla con el valor: ' + valor);
            var tipo_dato = '';
            for (j = 0; j < valor.length; j++) {
                var datos = valor[j];
                //console.log("VALOR ELEMENTO : " + j + " ES: ", datos + " TIPO: " + typeof (datos));

				// --- INICIO DEL CÓDIGO NUEVO ---
        		// Si detectamos que los datos vienen como objetos {c0: "...", c1: "..."}
        		// los convertimos a array plano para que DataTable no se rompa
        		console.log('llego');
        		if (typeof datos === 'object' && datos !== null && !Array.isArray(datos) && 'c0' in datos) {
        		    var nuevoArray = [];
        		    // Ordenamos las llaves (c0, c1, c2...) numéricamente para no desordenar las columnas
            		Object.keys(datos).sort((a, b) => {
            			 return parseInt(a.substring(1)) - parseInt(b.substring(1));
            		}).forEach(key => {
                		nuevoArray.push(datos[key]);
            		});
            		datos = nuevoArray; 
            		console.log('datos_nuevos', datos);
        		}
        		// --- FIN DEL CÓDIGO NUEVO ---


                if (typeof (datos) === 'object') {
                    ////console.log((("Es un object");
                    if ('c0' in datos) {
                        ////console.log((("ARRAY CON CLAVES");
                        tipo_dato = 'C';
                        break;
                    }
                }

                //Si se trata de un Object, lo pasamos a array
                /*
                 datos = $.map(eval(datos), function (value, index) {
                 return [value];
                 });
                 */

                //Si se trata de un campo con una sola columna necesitamos pasarlo como un array también
                if (!Array.isArray(datos)) {
                    ////console.log((("No era un array, lo pasamos a un array de un sólo elemento.");
                    datos = [datos];
                }

                ////console.log(((datos);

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
                        ////console.log((("TH QUE CONTIENE LA FORMULA ES: ",th);
                        var formula = th.data('formula');
                        ////console.log((("Formula es " + formula);
                        if (formula !== "") {
                            formula = formula.replace(/c\[/g, "datos[");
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

                // Aseguramos que el número de elementos coincida con las cabeceras de la tabla
                var numHeaders = $(tdatagrid).find('thead th').length;
                while (datos.length < numHeaders) {
                    datos.push('');
                }

                //Insertamos los datos
                console.log('Rellenar los datos de la tabla con el valor: ' + valor[j]);
                table.row.add(datos).draw(false);

            }

            if (tipo_dato === 'C') {
                ////console.log((("Procederemos a rellenar su valor con el array con claves!!");
                var campo = 'registro.' + campos_grid[i] + '_';
                var valor = eval(campo);
                //Como se trata de un Object, lo pasamos a array
                valor = $.map(eval(valor), function (value, index) {
                    return [value];
                });
                if ((valor !== "") && (valor !== "[]")) {
                    //valor = JSON.parse(valor);
                    //console.log("Datos old después JSON DECODE: " + valor[0]);
                    for (var i = 0; i < valor.length; i++) {
                        var datos = [];
                        $.each(valor[i], function (clave, valor) {
                            ////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                            datos.push(valor);
                        });
                        ////console.log((("Insertando elemento: " + valor[i].c0);
                        if (datos !== []) {
                            table.row.add(datos).draw();
                        }

                    }
                }
            }

            //$(id).attr('value', json_valor); //Ponemos el valor en el campo hidden también
            $(id).prop('value', json_valor); //Ponemos el valor en el campo hidden también


        }
        //Añadimos a cada fila del grid, que la primera celda sea un <a> para poder recibir el foco a través de teclado.
        $('#'+idtabla+' tbody').find("tr").each( function(){
            var valorPrimeraCelda = $(this).find('td:first').html();
            if (valorPrimeraCelda !== "Ningún dato disponible en esta tabla"){
                $(this).find("td:first").html('<a href="#" class="fake-tabindex-grid">' + valorPrimeraCelda + '</a>');
            }
            // KIKE: 20/01/2025añadimos botones y acciones en tiempo de contruir la tabla
            //var valorPenultimaCelda = $(this).find('td').eq(-2).html();
            //console.log(valorPenultimaCelda);
            //if (valorPenultimaCelda == "Hiden"){
            //    $(this).find('td').eq(-2).empty().append('<input type="hidden" id="FC_VISITA_' + valorPrimeraCelda + '" name="FC_VISITA_' + valorPrimeraCelda + '" class="form-control" value="' + valorPrimeraCelda + '">');
           // }
            var valorUltimaCelda = $(this).find('td:last').html();
            console.log(valorUltimaCelda);
            if (valorUltimaCelda == "Button_Insert"){
                $(this).find("td:last").empty().append('<input type="hidden" id="FC_VISITA_' + valorPrimeraCelda + '" name="FC_VISITA_' + valorPrimeraCelda + '" class="form-control" value="' + valorPrimeraCelda + '">');
                $(this).find("td:last").append('<button type="button" onclick="funcion_crea_clave_ajena(this,'+valorPrimeraCelda+')" aria-labelledby="FC_VISITA_' + valorPrimeraCelda + '" class="in-form-btn crear-clave-ajena" title="Abre el formulario correspondiente (cambio de ventana)" data-entidad="visitas" data-formulario="form-fclientes" data-clave-ajena="FC_VISITA_' + valorPrimeraCelda + '"><i class="glyphicon glyphicon-plus-sign"></i></button>');
            }

        });
    }

	// escribimos los campos textarea
	for (i = 0; i < campos_textarea.length; i++) {
		var id = '#' + campos_textarea[i];
		var campoPath = 'registro.' + campos_textarea[i];
		var contenido = eval(campoPath); 
		var valorFinal = '';

		// 1. Si el contenido es un STRING simple
		if (typeof contenido === 'string') {
			// Si empieza por '[', es un JSON de grid, NO lo ponemos en el textarea
			if (contenido.trim().startsWith('[')) {
				continue; 
			}
			// Si es un string normal, lo asignamos tal cual llega
			valorFinal = contenido;
		} 
		// 2. Si el contenido es un ARRAY (formato antiguo de líneas separadas)
		else if (Array.isArray(contenido)) {
			for (j = 0; j < contenido.length; j++) {
				if (j === 0) {
					valorFinal = contenido[j];
				} else {
					valorFinal += '\r\n' + contenido[j];
				}
			}
		}

		// Finalmente, asignamos el valor al campo
		$(id).val(valorFinal);
	}

    //Escribimos las claves ajenas
    ////console.log((('Campos claves ajenas ' + campos_ajenas);
    for (i = 0; i < campos_ajenas.length; i++) {
        var nom_campo = campos_ajenas[i]; //El nombre del campo que contiene el dato
        var id = '#' + campos_ajenas[i];  //El id del campo donde debemos escribir el valor
        //El nombre del campo puede ser simple o configurado campo1|campo2, donde:
        //campo1 indica el nombre del campo que contiene el dato
        //campo2 indica el nombre del campo en el formulario donde debemos escribir el valor de campo1
        if (/\|/.test(nom_campo)) {
            var info_campo = nom_campo.split('|');
            nom_campo = info_campo[0];
            id = '#' + info_campo[1];
        }

        var campo = 'registro.' + nom_campo;
        var valor = eval(campo);
        ////console.log((('CAMPO AJENA: ' + campo + ' VALOR: ' + valor + ' CAMPO DESTINO: ' + id);
        //$(id).removeAttr('value');
        //$(id).attr('value', eval(campo));
        $(id).prop('value', eval(campo));
        //En el caso de la lupa, hacer traducción: id<->campos_ajenas.id, XX_DENO<->campos_ajenas.XX_DENO
    }

    // asignamos la ruta y la id del registro al botón de borrar
    $('.borrar-' + entidad).attr('href', '/borrar_en_' + entidad + '/' + registro.id);
    $(document).trigger('registro:cargado', [registro, entidad]);

}


/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name borrarRegistro
 * @param {string} entidad
 * @param {number} id
 * @param {function} callback
 * @return {undefined}
 * @description función Ajax para borrar un registro dado un identificador
 */
function borrarRegistro(entidad, id, callback) {

    ////console.log((('@borrarRegistro');

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $.ajax({
        type: 'POST',
        url: '/borrar_registro/' + entidad + '/' + id,
        data: '_token = <?php echo csrf_token() ?>',
        success: function (data) {

            // se ejecuta la función pasada como callback
            callback();

        }, error: function (textStatus, errorThrown) {

            ////console.log(((textStatus + ' ' + errorThrown);
        }
    });
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name extraerRegistro
 * @param {object} registros
 * @param {number} id
 * @returns {object}
 * @description Extrae un registro determinado de una lista de objetos dado
 * un identificador
 */
function extraerRegistro(registros, id) {

    ////console.log((('@extraerRegistro');

    var lookup = {};

    for (var i = 0, len = registros.length; i < len; i++) {
        lookup[registros[i].id] = registros[i];
    }

    return lookup[id];
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name obtenerRegistros
 * @param {string} entidad
 * @param {string} campo
 * @param {string|number} valor
 * @param {function} callback
 * @param {any} argumentos De cualquiert tipo (cadena, objeto...) para la función
 * de retorno
 * @returns {undefined}
 * @description función que se pretende universal para consultas sobre una
 * tabla pasando un campo y un valor para la cláusula WHERE, una función de
 * retorno (callback) y argumentos para la misma si se necesitan
 */
function obtenerRegistros(entidad, campo, valor, callback, argumentos) {

    ////console.log((('@obtenerRegistros');

    ////console.log((('Entidad: ' + entidad + ' | Campo: ' + campo + ' | Valor: ' + valor + ' | Argumentos: ' + argumentos);
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: 'POST',
        url: '/obtener_registros/' + entidad + '/' + campo + '/' + valor,
        data: '_token = <?php echo csrf_token() ?>',
        success: function (data) {

            ////console.log((('Registros:', data.registros);

            // se llama a la función pasada como callback
            if (argumentos === undefined) {

                callback(data.registros);
            } else {

                callback(data.registros, argumentos);
            }

        }, error: function (textStatus, errorThrown) {

            ////console.log(((textStatus + ' ' + errorThrown);
        }
    });
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name crearListaSencilla
 * @param {object} registros
 * @param {object} argumentos Pasados desde el manejador del evento
 * @returns {undefined}
 * @description Función que crea una lista sin filtrado en una posición dada.
 * Se le pasan como argumentos los registros y un objeto con el/los campos a
 * mostrar y la posición en el DOM
 */
function crearListaSencilla(registros, argumentos) {

    ////console.log((('@crearListaSencilla');
    var lista = '';
    var campos_a_mostrar = argumentos.campos_a_mostrar.split(',');
    for (i = 0; i < registros.length; i++) {

        lista += '<tr class="registro">';

        for (j = 0; j < campos_a_mostrar.length; j++) {
            var campo = 'registros[' + i + '].' + campos_a_mostrar[j];
            // //////console.log(((campo);
            //Para no mostrar 'null', ver Francisco.
            //var valorCampo = !eval(campo) ? '' : eval(campo);
            lista += '<td class="' + campos_a_mostrar[j] + '"> ' + eval(campo) + '</td>';
        }
        lista += '<td><button class="in-form-btn" data-id="' + registros[i].id + '"><i class="glyphicon glyphicon-eye-open ver"></i></button></td>';
        lista += '</tr>';
    }

    // escribimos la lista en el DOM
    $(argumentos.posicion).html(lista);
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name escribirClaveAjena
 * @param {array} registro
 * @param {string} campo campo del formulario a escribir
 */
function escribirClaveAjena(registro, campo) {

    ////console.log((('@escribirClaveAjena');
    ////console.log(((registro[campo]);
    ////console.log(((campo);
    //////console.log(((registro[0].tTipoBaja);
    $('#' + campo).val(registro[campo]);
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name recolector
 * @param {string} formulario
 * @returns {undefined}
 */
function recolector(formulario, textareas) {

    ////console.log((('@formulario');
    ////console.log(((formulario);
    var formulario = document.getElementById(formulario);
    //var ocultos = formulario.querySelectorAll('input[value][type="hidden"]');
    //var ocultos = $("#alb-venta: input:not(:button)");
    //var ocultos = formulario.querySelectorAll('input[type="hidden"]');
    //var ocultos = $('#' . formulario).find(':hidden');
    //////console.log((("CAMPOS OCULTOS: " , ocultos);
    //////console.log((("CAMPOS OCULTOS JSON: " , JSON.stringify(ocultos));
    /*for(var j = 0; j<ocultos.length; j++){
     ////console.log(((ocultos[j]);
     }*/

    var fields = formulario.querySelectorAll('input, select, textarea'),
            o = {};
    ////console.log((("CONSULTA DE CAMPOS: ", fields);
    for (var i = 0, imax = fields.length; i < imax; ++i) {
        var field = fields[i],
                sKey = field.name || field.id;
        if (field.type === 'button' || field.type === 'image' || field.type === 'submit' || !sKey)
            continue;
        switch (field.type) {
            case 'checkbox':
                o[sKey] = +field.checked;
                break;
            case 'radio':
                if (o[sKey] === undefined)
                    o[sKey] = '';
                if (field.checked)
                    o[sKey] = field.value;
                break;
            case 'select-multiple':
                var a = [];
                for (var j = 0, jmax = field.options.length; j < jmax; ++j) {
                    if (field.options[j].selected)
                        a.push(field.options[j].value);
                }
                o[sKey] = a;
                break;
            default:
                o[sKey] = field.value;

        }
    }

    //alert('Form data:\n\n' + JSON.stringify(o, null, 2));
    //return o;
    formulario_obj = JSON.stringify(o, null, 2);
    sessionStorage.formulario_obj = formulario_obj;
}

//Función que se utiliza para recoger los datos de todos los grids para escribirlos en el campo
//hidden correspondiente con la estructura con la que espera recibirlos gsBase
function escribirHiddenGrids() {
    ////console.log((("@escribirHiddenGrids");

    //Recorremos todos los datatables para dejar en su campo hidden relacionado el JSON con los datos de la tabla
    $('.datagrid').each(function () {
        ////console.log((("Vamos a ver un datagrid ... ");
        var $tr = $(this).find('tbody>tr'); //Filas que contienen los datos
        var data = []; //Inicializamos el array que debemos construir con el valor del campo de tipo columnas a grabar
        var data_ = []; //Inicializamos el array que debemos construir con el valor del campo de tipo columnas completo (grabables y no grabables)
        var campo = $(this).data('campo-rel'); //El nombre del campo hidden de tipo columna al que asignaremos el array data
        var table = $(this); //Tabla grid
        var tabla = table.DataTable();

        //Leemos las columnas no grabables

        var cols_nograbables = [];
        var cols_nograba = String($(this).data('cols-nograbables'));
        if (cols_nograba !== "") {
            ////console.log((("COLUMNAS NO GRABABLES: " + cols_nograba);
            cols_nograbables = cols_nograba.split(',');
        }

        //Recorremos las filas que contienen los datos
        $tr.each(function () {
            var h = {}; //Inicializamos las cabeceras
            var h_ = {}; //Inicializamos las cabeceras
            var datos = tabla.row(this).data(); //Array que contiene los datos
            var i = 0;
            var k = 0;
            //Si la tabla tiene datos
            if (datos) {
                ////console.log(((" LOS DATOS SON: " + datos);
                datos.forEach(function () {
                    ////console.log((("Entramos a recorrer el array. I vale: " + i);
                    //Aquí tenemos que ver si debemos o no debemos grabarla

                    var grabar = true;
                    for (var j = 0; j < cols_nograbables.length; j++) {
                        if (parseInt(cols_nograbables[j]) === i) {
                            grabar = false;
                            //////console.log((("No grabar....");
                        }
                    }
                    if (grabar === true) {
                        //////console.log((("Grabando dato....");
                        h['c' + k] = datos[i];
                        k = parseInt(k) + 1;
                    }
                    h_['c' + i] = datos[i];
                    i = parseInt(i) + 1;
                });
                data.push(h);
                data_.push(h_);
            }
        });

        //$('#' + campo).val(JSON.stringify(data));
        $('#' + campo).prop('value', JSON.stringify(data));
        //$('#' + campo + '_').val(JSON.stringify(data_));
        //////console.log((("Inserta en el campo "+campo+"_ El valor: "+JSON.stringify(data_));
        $('#' + campo + '_').prop('value', JSON.stringify(data_));
    });

}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 * @name crearExcel
 * @returns {undefined}
 */
function crearExcel(registros, campos_a_mostrar, campos_cabecera) {

    ////console.log((('@crearExcel');

    ////console.log((('REGISTROS: ', registros);

    var campos_a_mostrar = campos_a_mostrar.split(',');
    var campos_cabecera = campos_cabecera.split(',');

    var html = '<table>';
    html += '<tr>';

    for (j = 0; j < campos_cabecera.length; j++) {
        html += '<th class="sort" data-sort="' + campos_a_mostrar[j].trim() + '">' + campos_cabecera[j] + '</th>';
    }
    html += '</tr>';

    if (Array.isArray(registros)) {
        for (i = 0; i < registros.length; i++) {
            html += '<tr>';

            for (j = 0; j < campos_a_mostrar.length; j++) {

                var campo = 'registros[' + i + '].' + campos_a_mostrar[j];

                html += '<td class="' + campos_a_mostrar[j].trim() + ' registro" data-id-registro="' + (("id" in registros[i]) ? registros[i].id : registros[i][campos_a_mostrar[0]]) + '" data-id-campo="' + campos_a_mostrar[j].trim() + '"> ' + eval(campo) + '</td>';

            }

            html += '</tr>';
        }
    } else {
        html += '<tr>';

        for (j = 0; j < campos_a_mostrar.length; j++) {

            var campo = 'registros.' + campos_a_mostrar[j];

            html += '<td class="registro" data-id-registro="' + (("id" in registros) ? registros.id : registros[campos_a_mostrar[0]]) + '" data-id-campo="' + (("id" in registros) ? "id" : campos_a_mostrar[0]) + '"> ' + eval(campo) + '</td>';
        }

        html += '</tr>';

    }

    html += '</table>';

    sessionStorage.excel = JSON.stringify(html);

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: 'POST',
        url: '/exportar_excel_paso_1',
        data: {htmlString: html},
        success: function (data) {

            ////console.log(((data);
            location.assign('/exportar_excel_paso_2');

        }, error: function (textStatus, errorThrown) {

            ////console.log(((JSON.stringify(textStatus) + ' ' + errorThrown);
        }
    });

    //location.assign('/exportar_excel/' + html);
}

//Función que se utiliza para guardar el formulario, se recogen los datos de
//todos los grids para escribirlos en el campo hidden correspondiente
//y si pasa la validación de los datos del formulario en html se realiza el submit
function guardarForm() {

    ////console.log((("@guardarForm");
    //Llamamos a la función que recoge los datos de todos los grids para escribirlos en el campo hidden correspondiente
    //con la estructura con la que espera recibirlos gsBase
    escribirHiddenGrids();

}

//Función calcular línea al cambiar uds,pvp y dto en los albaranes de venta
function calculaLinea() {
    var uds = $('#id_uds').val();
    var pvp = $('#id_pvp').val();
    var dto = $('#id_dto').val();
    var neto = pvp - pvp * dto / 100;
    var importe = uds * neto;
    //$('#id_neto').attr('value',neto);
    $('#id_neto').prop('value', neto);
    //$('#id_importe').attr('value',importe);
    $('#id_importe').prop('value', importe);
}

//Función calcular totales para el formulario albarán de venta
function calculaTotalesAV() {
    ////console.log((("@calculaTotalesAV");
    //Leemos el régimen de IVA asignado al cliente
    var cl_tiva = $('#CL_TPIVA').val();
    var iva_fijo = "";
    var rec_eq = "";

    if (cl_tiva === "") {
        ////console.log((("Falta el IVA del cliente, sino no se puede proceder.");
    } else {
        cl_tiva = parseInt(cl_tiva);


        ////console.log((("CL_TIVA es " + cl_tiva);

        if (cl_tiva === 1) {
            rec_eq = 1;
        } //El del artículo + el recargo de equivalencia
        else if (cl_tiva === 2) {
            iva_fijo = 2;
        } //Siempre exento
        else if (cl_tiva === 3) {
            iva_fijo = 0;
        } //Siempre general
        else if (cl_tiva === 4) {
            iva_fijo = 1;
        } //Siempre reducido

        //Llamamos a la función que recorre los datagrids y escribe su valor en el campo hidden relacionado (AV_LNA y AV_LNA_ en este caso)
        escribirHiddenGrids();

        //Obtenemos los valores del formulario
        //Líneas del albarán
        var av_lna_ = $('#AV_LNA_').val();
        //% Dto general
        var av_dtg = $('#AV_DTG').val();
        if (av_dtg === "") {
            av_dtg = 0;
        } else {
            av_dtg = parseFloat(av_dtg);
        }
        //% Dto pronto pago
        var av_dtp = $('#AV_DTP').val();
        if (av_dtp === "") {
            av_dtp = 0;
        } else {
            av_dtp = parseFloat(av_dtp);
        }
        //Coste de transporte
        var av_ctr = $('#AV_CTR').val();
        if (av_ctr === "") {
            av_ctr = 0;
        } else {
            av_ctr = parseFloat(av_ctr);
        }
        //Gastos financieros
        var av_gfin = $('#AV_GFIN').val();
        if (av_gfin === "") {
            av_gfin = 0;
        } else {
            av_gfin = parseFloat(av_gfin);
        }

        //Leemos la tabla IVA de parámetros
        var p_iva = $('#P_IVA').val();
        p_iva = JSON.parse(p_iva);
        ////console.log((("La tabla de IVA de parámetros es: ", p_iva);

        var tt_bruto = 0;
        var tt_neto = 0;
        var tt_coste = 0;
        var tt_imp_dto = 0;
        var deci = 2;
        var av_impu = 0;

        ////console.log((("AV_LNA_ es: ", av_lna_);
        var av_lna = JSON.parse(av_lna_);

        if (av_lna !== "") {
            for (var i = 0; i < av_lna.length; i++) {
                var cda = '';
                var deno = '';
                var kit = '';
                var uds = 0;
                var pvp = 0;
                var dto = 0;
                var neto = 0;
                var importe = 0;
                var pcos = 0;
                var ar_tiva = 0;
                $.each(av_lna[i], function (clave, valor) {
                    //////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                    switch (clave) {
                        case 'c0':
                            cda = valor;
                            break;
                        case 'c1':
                            deno = valor;
                            break;
                        case 'c2':
                            uds = valor;
                            if (uds === "") {
                                uds = 0;
                            } else {
                                uds = parseFloat(valor);
                            }
                            break;
                        case 'c3':
                            pvp = valor;
                            if (pvp === "") {
                                pvp = 0;
                            } else {
                                pvp = parseFloat(valor);
                            }
                            break;
                        case 'c4':
                            dto = valor;
                            if (dto === "") {
                                dto = 0;
                            } else {
                                dto = parseFloat(valor);
                            }
                            break;
                        case 'c5':
                            neto = valor;
                            if (neto === "") {
                                neto = 0;
                            } else {
                                neto = parseFloat(valor);
                            }
                            break;
                        case 'c6':
                            importe = valor;
                            if (importe === "") {
                                importe = 0;
                            } else {
                                importe = parseFloat(valor);
                            }
                            break;
                        case 'c7':
                            pcos = valor;
                            if (pcos === "") {
                                pcos = 0;
                            } else {
                                pcos = parseFloat(valor);
                            }
                            break;
                        case 'c8':
                            kit = valor;
                            break;
                        case 'c9':
                            ar_tiva = parseInt(valor);
                            break;
                    }
                });

                ////console.log((("cda es: " + cda);
                ////console.log((("deno es: " + deno);
                ////console.log((("uds es: " + uds);
                ////console.log((("pvp es: " + pvp);
                ////console.log((("dto es: " + dto);
                ////console.log((("neto es: " + neto);
                ////console.log((("importe es: " + importe);
                ////console.log((("pcos es: " + pcos);
                ////console.log((("kit es: " + kit);
                ////console.log((("ar_tiva es: " + ar_tiva);

                var bruto = parseFloat(importe);
                var tipo_iva = "";
                if (iva_fijo !== "") {
                    tipo_iva = parseInt(iva_fijo);
                } else {
                    tipo_iva = parseInt(ar_tiva);
                    if ((tipo_iva < 0) || (tipo_iva > 3)) {
                        tipo_iva = 0;
                    }
                }

                tt_bruto += bruto;
                ////console.log((("TT_BRUTO ES: " + tt_bruto);

                //Ajustamos descuentos
                var imp_dtg = 0;
                var imp_dtp = 0;
                if (av_dtg !== 0) {
                    imp_dtg = bruto * av_dtg / 100;
                    //Redondeamos al número de decimales definido previamente
                    imp_dtg = Math.round(imp_dtg * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtg;

                if (parseFloat(av_dtp) !== 0) {
                    imp_dtp = bruto * av_dtp / 100;
                    imp_dtp = Math.round(imp_dtp * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtp;

                tt_imp_dto += imp_dtg + imp_dtp;

                var iva = bruto * p_iva[tipo_iva][0] / 100;
                iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);
                ////console.log((("IVA calculado es: " + iva);

                var req = 0;
                if (rec_eq === 1) {
                    req = bruto * p_iva[tipo_iva][1] / 100;
                    req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
                }

                av_impu += iva + req;

            }
        }

        tt_neto += tt_bruto + av_gfin + av_ctr - tt_imp_dto;

        //IVA a los portes
        iva = av_ctr * p_iva[0][0] / 100;
        iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);

        ////console.log((("IVA de portes es: " + iva);

        req = 0;
        if (rec_eq === 1) {
            req = av_ctr * p_iva[0][1] / 100;
            req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
        }

        av_impu += iva + req;

        //Escribimos los resultados en el formulario
        $('#AV_BRU').attr('value', tt_bruto);
        $('#DX_TDT').attr('value', tt_imp_dto);
        $('#AV_NETO').attr('value', tt_neto);
        $('#AV_IMPU').attr('value', av_impu);
        $('#AV_TTT').attr('value', eval(tt_neto + av_impu));

    }

}

//Función calcular totales para el formulario de facturas emitidas
function calculaTotalesFE() {
    ////console.log((("@calculaTotalesFE");
    //Leemos el régimen de IVA asignado al cliente
    var cl_tiva = $('#CL_TPIVA').val();
    var iva_fijo = "";
    var rec_eq = "";

    if (cl_tiva === "") {
        ////console.log((("Falta el IVA del cliente, sino no se puede proceder.");
    } else {
        cl_tiva = parseInt(cl_tiva);


        ////console.log((("CL_TIVA es " + cl_tiva);

        if (cl_tiva === 1) {
            rec_eq = 1;
        } //El del artículo + el recargo de equivalencia
        else if (cl_tiva === 2) {
            iva_fijo = 2;
        } //Siempre exento
        else if (cl_tiva === 3) {
            iva_fijo = 0;
        } //Siempre general
        else if (cl_tiva === 4) {
            iva_fijo = 1;
        } //Siempre reducido

        //Llamamos a la función que recorre los datagrids y escribe su valor en el campo hidden relacionado (FE_DSC y FE_DSC_ en este caso)
        escribirHiddenGrids();

        //Obtenemos los valores del formulario
        //Líneas de la factura
        var fe_dsc_ = $('#FE_DSC_').val();
        //Retención	de la factura
        var fe_ret = $('#FE_RET').val();
        if (fe_ret === "") {
            fe_ret = 0;
        } else {
            fe_ret = parseFloat(fe_ret);
        }


        //Leemos la tabla IVA de parámetros
        var p_iva = $('#P_IVA').val();
        p_iva = JSON.parse(p_iva);
        ////console.log((("La tabla de IVA de parámetros es: ", p_iva);

        var tt_bruto = 0;
        var tt_neto = 0;
        var tt_coste = 0;
        var tt_imp_dto = 0;
        var deci = 2;
        var fe_impu = 0;

        ////console.log((("FE_DSC_ es: ", fe_dsc_);
        var fe_dsc = JSON.parse(fe_dsc_);

        if (fe_dsc !== "") {
            for (var i = 0; i < fe_dsc.length; i++) {
                var concepto = '';
                var importe = 0;
                var ar_tiva = 0;
                $.each(fe_dsc[i], function (clave, valor) {
                    //////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                    switch (clave) {
                        case 'c0':
                            concepto = valor;
                            break;
                        case 'c1':
                            ar_tiva = parseInt(valor);
                            break;
                        case 'c2':
                            importe = valor;
                            if (importe === "") {
                                importe = 0;
                            } else {
                                importe = parseFloat(valor);
                            }
                            break;
                    }
                });

                ////console.log((("concepto es: " + concepto);
                ////console.log((("ar_tiva es: " + ar_tiva);
                ////console.log((("importe es: " + importe);

                var bruto = parseFloat(importe);
                var tipo_iva = "";
                if (iva_fijo !== "") {
                    tipo_iva = parseInt(iva_fijo);
                } else {
                    tipo_iva = parseInt(ar_tiva);
                    if ((tipo_iva < 0) || (tipo_iva > 3)) {
                        tipo_iva = 0;
                    }
                }

                tt_bruto += bruto;
                ////console.log((("TT_BRUTO ES: " + tt_bruto);

                var iva = bruto * p_iva[tipo_iva][0] / 100;
                iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);
                ////console.log((("IVA calculado es: " + iva);
                var req = 0;
                if (rec_eq === 1) {
                    req = bruto * p_iva[tipo_iva][1] / 100;
                    req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                fe_impu += iva + req;

            }
        }

        tt_neto = tt_bruto;


        //Escribimos los resultados en el formulario
        $('#FE_BRU').attr('value', tt_bruto);
        $('#FE_NETO').attr('value', tt_neto);
        $('#FE_IMPU').attr('value', fe_impu);
        $('#FE_TTT').attr('value', eval(tt_neto + fe_impu - fe_ret));

    }

}

//Función calcular totales para el formulario de facturas recibidas
function calculaTotalesFR() {
    ////console.log((("@calculaTotalesFR");
    //Leemos el régimen de IVA asignado al proveedor
    var pr_tiva = $('#PR_TIV').val();
    var iva_fijo = "";
    var rec_eq = "";

    if (pr_tiva === "") {
        ////console.log((("Falta el IVA del proveedor, sino no se puede proceder.");
    } else {
        pr_tiva = parseInt(pr_tiva);

        ////console.log((("PR_TIV es " + pr_tiva);

        if (pr_tiva === 5) {
            rec_eq = 1;
        } //El del artículo + el recargo de equivalencia
        else if (pr_tiva === 1) {
            iva_fijo = 3;
        } //Siempre exento
        else if (pr_tiva === 2) {
            iva_fijo = 0;
        } //Siempre general
        else if (pr_tiva === 3) {
            iva_fijo = 1;
        } //Siempre reducido
        else if (pr_tiva === 4) {
            iva_fijo = 0;
        } //Siempre Intracomunitario

        //Llamamos a la función que recorre los datagrids y escribe su valor en el campo hidden relacionado (FR_DSC y FR_DSC_ en este caso)
        escribirHiddenGrids();

        //Obtenemos los valores del formulario
        //Líneas de la factura
        var fr_dsc_ = $('#FR_DSC_').val();
        //Retención	de la factura
        var fr_ret = $('#FR_RET').val();
        if (fr_ret === "") {
            fr_ret = 0;
        } else {
            fr_ret = parseFloat(fr_ret);
        }


        //Leemos la tabla IVA de parámetros
        var p_iva = $('#P_IVA').val();
        p_iva = JSON.parse(p_iva);
        ////console.log((("La tabla de IVA de parámetros es: ", p_iva);

        var tt_bruto = 0;
        var tt_neto = 0;
        var tt_coste = 0;
        var tt_imp_dto = 0;
        var deci = 2;
        var fr_impu = 0;

        ////console.log((("FR_DSC_ es: ", fr_dsc_);
        var fr_dsc = JSON.parse(fr_dsc_);

        if (fr_dsc !== "") {
            for (var i = 0; i < fr_dsc.length; i++) {
                var concepto = '';
                var importe = 0;
                var ar_tiva = 0;
                $.each(fr_dsc[i], function (clave, valor) {
                    //////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                    switch (clave) {
                        case 'c0':
                            concepto = valor;
                            break;
                        case 'c1':
                            ar_tiva = parseInt(valor);
                            break;
                        case 'c2':
                            importe = valor;
                            if (importe === "") {
                                importe = 0;
                            } else {
                                importe = parseFloat(valor);
                            }
                            break;
                    }
                });

                ////console.log((("concepto es: " + concepto);
                ////console.log((("ar_tiva es: " + ar_tiva);
                ////console.log((("importe es: " + importe);

                var bruto = parseFloat(importe);
                var tipo_iva = "";
                if (iva_fijo !== "") {
                    tipo_iva = parseInt(iva_fijo);
                } else {
                    tipo_iva = parseInt(ar_tiva);
                    if ((tipo_iva < 0) || (tipo_iva > 3)) {
                        tipo_iva = 0;
                    }
                }

                tt_bruto += bruto;
                ////console.log((("TT_BRUTO ES: " + tt_bruto);

                var iva = bruto * p_iva[tipo_iva][0] / 100;
                iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);
                ////console.log((("IVA calculado es: " + iva);
                var req = 0;
                if (rec_eq === 1) {
                    req = bruto * p_iva[tipo_iva][1] / 100;
                    req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                fr_impu += iva + req;

            }
        }

        tt_neto = tt_bruto;


        //Escribimos los resultados en el formulario
        $('#FR_BRU').attr('value', tt_bruto);
        $('#FR_NETO').attr('value', tt_neto);
        $('#FR_IMPU').attr('value', fr_impu);
        $('#FR_TTT').attr('value', eval(tt_neto + fr_impu - fr_ret));

    }

}


//Función calcular totales para el formulario PEDIDO DE CLIENTE
function calculaTotalesPD() {
    ////console.log((("@calculaTotalesPD");
    //Leemos el régimen de IVA asignado al cliente
    var cl_tiva = $('#CL_TPIVA').val();
    var iva_fijo = "";
    var rec_eq = "";

    if (cl_tiva === "") {
        ////console.log((("Falta el IVA del cliente, sino no se puede proceder.");
    } else {
        cl_tiva = parseInt(cl_tiva);


        ////console.log((("CL_TIVA es " + cl_tiva);

        if (cl_tiva === 1) {
            rec_eq = 1;
        } //El del artículo + el recargo de equivalencia
        else if (cl_tiva === 2) {
            iva_fijo = 2;
        } //Siempre exento
        else if (cl_tiva === 3) {
            iva_fijo = 0;
        } //Siempre general
        else if (cl_tiva === 4) {
            iva_fijo = 1;
        } //Siempre reducido

        //Llamamos a la función que recorre los datagrids y escribe su valor en el campo hidden relacionado (PD_LNA y PD_LNA_ en este caso)
        escribirHiddenGrids();

        //Obtenemos los valores del formulario
        //Líneas del albarán
        var pd_lna_ = $('#PD_LNA_').val();
        //% Dto general
        var pd_dtg = $('#PD_DTG').val();
        if (pd_dtg === "") {
            pd_dtg = 0;
        } else {
            pd_dtg = parseFloat(pd_dtg);
        }
        //% Dto pronto pago
        var pd_dtp = $('#PD_DTP').val();
        if (pd_dtp === "") {
            pd_dtp = 0;
        } else {
            pd_dtp = parseFloat(pd_dtp);
        }
        //Coste de transporte
        var pd_ctr = $('#PD_CTR').val();
        if (pd_ctr === "") {
            pd_ctr = 0;
        } else {
            pd_ctr = parseFloat(pd_ctr);
        }
        //Gastos financieros
        var pd_gfin = $('#PD_GFIN').val();
        if (pd_gfin === "") {
            pd_gfin = 0;
        } else {
            pd_gfin = parseFloat(pd_gfin);
        }

        //Leemos la tabla IVA de parámetros
        var p_iva = $('#P_IVA').val();
        p_iva = JSON.parse(p_iva);
        ////console.log((("La tabla de IVA de parámetros es: ", p_iva);

        var tt_bruto = 0;
        var tt_neto = 0;
        var tt_coste = 0;
        var tt_imp_dto = 0;
        var deci = 2;
        var pd_impu = 0;

        ////console.log((("PD_LNA_ es: ", pd_lna_);
        var pd_lna = JSON.parse(pd_lna_);

        if (pd_lna !== "") {
            for (var i = 0; i < pd_lna.length; i++) {
                var cda = '';
                var deno = '';
                var kit = '';
                var uds = 0;
                var pvp = 0;
                var dto = 0;
                var udsv = 0;
                var neto = 0;
                var importe = 0;
                var pcos = 0;
                var ar_tiva = 0;
                $.each(pd_lna[i], function (clave, valor) {
                    //////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                    switch (clave) {
                        case 'c0':
                            cda = valor;
                            break;
                        case 'c1':
                            deno = valor;
                            break;
                        case 'c2':
                            uds = valor;
                            if (uds === "") {
                                uds = 0;
                            } else {
                                uds = parseFloat(valor);
                            }
                            break;
                        case 'c3':
                            pvp = valor;
                            if (pvp === "") {
                                pvp = 0;
                            } else {
                                pvp = parseFloat(valor);
                            }
                            break;
                        case 'c4':
                            dto = valor;
                            if (dto === "") {
                                dto = 0;
                            } else {
                                dto = parseFloat(valor);
                            }
                            break;
                        case 'c5':
                            udsv = valor;
                            if (udsv === "") {
                                udsv = 0;
                            } else {
                                udsv = parseFloat(valor);
                            }
                            break;
                        case 'c6':
                            neto = valor;
                            if (neto === "") {
                                neto = 0;
                            } else {
                                neto = parseFloat(valor);
                            }
                            break;
                        case 'c7':
                            importe = valor;
                            if (importe === "") {
                                importe = 0;
                            } else {
                                importe = parseFloat(valor);
                            }
                            break;
                        case 'c8':
                            pcos = valor;
                            if (pcos === "") {
                                pcos = 0;
                            } else {
                                pcos = parseFloat(valor);
                            }
                            break;
                        case 'c9':
                            kit = valor;
                            break;
                        case 'c10':
                            ar_tiva = parseInt(valor);
                            break;
                    }
                });

                ////console.log((("cda es: " + cda);
                ////console.log((("deno es: " + deno);
                ////console.log((("uds es: " + uds);
                ////console.log((("pvp es: " + pvp);
                ////console.log((("dto es: " + dto);
                ////console.log((("udsv es: " + udsv);
                ////console.log((("neto es: " + neto);
                ////console.log((("importe es: " + importe);
                ////console.log((("pcos es: " + pcos);
                ////console.log((("kit es: " + kit);
                ////console.log((("ar_tiva es: " + ar_tiva);

                var bruto = parseFloat(importe);
                var tipo_iva = "";
                if (iva_fijo !== "") {
                    tipo_iva = parseInt(iva_fijo);
                } else {
                    tipo_iva = parseInt(ar_tiva);
                    if ((tipo_iva < 0) || (tipo_iva > 3)) {
                        tipo_iva = 0;
                    }
                }

                tt_bruto += bruto;
                ////console.log((("TT_BRUTO ES: " + tt_bruto);

                //Ajustamos descuentos
                var imp_dtg = 0;
                var imp_dtp = 0;
                if (pd_dtg !== 0) {
                    imp_dtg = bruto * pd_dtg / 100;
                    //Redondeamos al número de decimales definido previamente
                    imp_dtg = Math.round(imp_dtg * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtg;

                if (parseFloat(pd_dtp) !== 0) {
                    imp_dtp = bruto * pd_dtp / 100;
                    imp_dtp = Math.round(imp_dtp * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtp;

                tt_imp_dto += imp_dtg + imp_dtp;

                var iva = bruto * p_iva[tipo_iva][0] / 100;
                iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);
                ////console.log((("IVA calculado es: " + iva);

                var req = 0;
                if (rec_eq === 1) {
                    req = bruto * p_iva[tipo_iva][1] / 100;
                    req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
                }

                pd_impu += iva + req;

            }
        }

        tt_neto += tt_bruto + pd_gfin + pd_ctr - tt_imp_dto;

        //IVA a los portes
        iva = pd_ctr * p_iva[0][0] / 100;
        iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);

        ////console.log((("IVA de portes es: " + iva);

        req = 0;
        if (rec_eq === 1) {
            req = pd_ctr * p_iva[0][1] / 100;
            req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
        }

        pd_impu += iva + req;

        //Escribimos los resultados en el formulario
        $('#PD_BRU').attr('value', tt_bruto);
        $('#DX_TDT').attr('value', tt_imp_dto);
        $('#PD_NETO').attr('value', tt_neto);
        $('#PD_IMPU').attr('value', pd_impu);
        $('#PD_TTT').attr('value', eval(tt_neto + pd_impu));

    }

}

//Función calcular totales para el formulario de albaranes de compra
function calculaTotalesAC() {
    ////console.log((("@calculaTotalesAC");
    //Leemos el régimen de IVA asignado al proveedor
    var pr_tiva = $('#PR_TIV').val();
    var iva_fijo = "";
    var rec_eq = "";

    if (pr_tiva === "") {
        ////console.log((("Falta el IVA del proveedor, sino no se puede proceder.");
    } else {
        pr_tiva = parseInt(pr_tiva);

        ////console.log((("PR_TIV es " + pr_tiva);

        if (pr_tiva === 5) {
            rec_eq = 1;
        } //El del artículo + el recargo de equivalencia
        else if (pr_tiva === 1) {
            iva_fijo = 3;
        } //Siempre exento
        else if (pr_tiva === 2) {
            iva_fijo = 0;
        } //Siempre general
        else if (pr_tiva === 3) {
            iva_fijo = 1;
        } //Siempre reducido
        else if (pr_tiva === 4) {
            iva_fijo = 0;
        } //Siempre Intracomunitario

        //Llamamos a la función que recorre los datagrids y escribe su valor en el campo hidden relacionado (FR_DSC y FR_DSC_ en este caso)
        escribirHiddenGrids();

        //Obtenemos los valores del formulario
        //Líneas del albarán
        var ac_lna_ = $('#AC_LNA_').val();
        //% Dto general
        var ac_dtg = $('#AC_DTG').val();
        if (ac_dtg === "") {
            ac_dtg = 0;
        } else {
            ac_dtg = parseFloat(ac_dtg);
        }
        //% Dto pronto pago
        var ac_dtp = $('#AC_DTP').val();
        if (ac_dtp === "") {
            ac_dtp = 0;
        } else {
            ac_dtp = parseFloat(ac_dtp);
        }
        //Coste de transporte
        var ac_ctr = $('#AC_CTR').val();
        if (ac_ctr === "") {
            ac_ctr = 0;
        } else {
            ac_ctr = parseFloat(ac_ctr);
        }
        //Gastos financieros
        var ac_gfin = $('#AC_GFIN').val();
        if (ac_gfin === "") {
            ac_gfin = 0;
        } else {
            ac_gfin = parseFloat(ac_gfin);
        }

        //Leemos la tabla IVA de parámetros
        var p_iva = $('#P_IVA').val();
        p_iva = JSON.parse(p_iva);
        ////console.log((("La tabla de IVA de parámetros es: ", p_iva);

        var tt_bruto = 0;
        var tt_neto = 0;
        var tt_coste = 0;
        var tt_imp_dto = 0;
        var deci = 2;
        var ac_impu = 0;

        ////console.log((("AC_LNA_ es: ", ac_lna_);
        var ac_lna = JSON.parse(ac_lna_);

        if (ac_lna !== "") {
            for (var i = 0; i < ac_lna.length; i++) {
                var cda = '';
                var importe = 0;
                var ar_tiva = 0;
                $.each(ac_lna[i], function (clave, valor) {
                    //////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                    switch (clave) {
                        case 'c0':
                            cda = valor;
                            break;
                        case 'c7':
                            importe = valor;
                            if (importe === "") {
                                importe = 0;
                            } else {
                                importe = parseFloat(valor);
                            }
                            break;
                        case 'c8':
                            ar_tiva = parseInt(valor);
                            break;
                    }
                });

                ////console.log((("cda es: " + cda);
                ////console.log((("importe es: " + importe);
                ////console.log((("ar_tiva es: " + ar_tiva);

                var bruto = parseFloat(importe);
                var tipo_iva = "";
                if (iva_fijo !== "") {
                    tipo_iva = parseInt(iva_fijo);
                } else {
                    tipo_iva = parseInt(ar_tiva);
                    if ((tipo_iva < 0) || (tipo_iva > 3)) {
                        tipo_iva = 0;
                    }
                }

                tt_bruto += bruto;
                ////console.log((("TT_BRUTO ES: " + tt_bruto);

                //Ajustamos descuentos
                var imp_dtg = 0;
                var imp_dtp = 0;
                if (ac_dtg !== 0) {
                    imp_dtg = bruto * ac_dtg / 100;
                    //Redondeamos al número de decimales definido previamente
                    imp_dtg = Math.round(imp_dtg * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtg;

                if (parseFloat(ac_dtp) !== 0) {
                    imp_dtp = bruto * ac_dtp / 100;
                    imp_dtp = Math.round(imp_dtp * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtp;

                tt_imp_dto += imp_dtg + imp_dtp;

                var iva = bruto * p_iva[tipo_iva][0] / 100;
                iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);
                ////console.log((("IVA calculado es: " + iva);

                var req = 0;
                if (rec_eq === 1) {
                    req = bruto * p_iva[tipo_iva][1] / 100;
                    req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
                }

                ac_impu += iva + req;

            }
        }

        tt_neto += tt_bruto + ac_gfin + ac_ctr - tt_imp_dto;

        //IVA a los portes
        iva = ac_ctr * p_iva[0][0] / 100;
        iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);

        ////console.log((("IVA de portes es: " + iva);

        req = 0;
        if (rec_eq === 1) {
            req = ac_ctr * p_iva[0][1] / 100;
            req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
        }

        ac_impu += iva + req;

        //Escribimos los resultados en el formulario
        $('#AC_BRU').attr('value', tt_bruto);
        $('#DX_TDT').attr('value', tt_imp_dto);
        $('#AC_NETO').attr('value', tt_neto);
        $('#AC_IMPU').attr('value', ac_impu);
        $('#AC_TTT').attr('value', eval(tt_neto + ac_impu));

    }

}

//Función calcular totales para el formulario de pedidos de compra
function calculaTotalesPP() {
    ////console.log((("@calculaTotalesPP");
    //Leemos el régimen de IVA asignado al proveedor
    var pr_tiva = $('#PR_TIV').val();
    var iva_fijo = "";
    var rec_eq = "";

    if (pr_tiva === "") {
        ////console.log((("Falta el IVA del proveedor, sino no se puede proceder.");
    } else {
        pr_tiva = parseInt(pr_tiva);

        ////console.log((("PR_TIV es " + pr_tiva);

        if (pr_tiva === 5) {
            rec_eq = 1;
        } //El del artículo + el recargo de equivalencia
        else if (pr_tiva === 1) {
            iva_fijo = 3;
        } //Siempre exento
        else if (pr_tiva === 2) {
            iva_fijo = 0;
        } //Siempre general
        else if (pr_tiva === 3) {
            iva_fijo = 1;
        } //Siempre reducido
        else if (pr_tiva === 4) {
            iva_fijo = 0;
        } //Siempre Intracomunitario

        //Llamamos a la función que recorre los datagrids y escribe su valor en el campo hidden relacionado (FR_DSC y FR_DSC_ en este caso)
        escribirHiddenGrids();

        //Obtenemos los valores del formulario
        //Líneas del albarán
        var pp_lna_ = $('#PP_LNA_').val();
        //% Dto general
        var pp_dtg = $('#PP_DTG').val();
        if (pp_dtg === "") {
            pp_dtg = 0;
        } else {
            pp_dtg = parseFloat(pp_dtg);
        }
        //% Dto pronto pago
        var pp_dtp = $('#PP_DTP').val();
        if (pp_dtp === "") {
            pp_dtp = 0;
        } else {
            pp_dtp = parseFloat(pp_dtp);
        }
        //Coste de transporte
        var pp_ctr = $('#PP_CTR').val();
        if (pp_ctr === "") {
            pp_ctr = 0;
        } else {
            pp_ctr = parseFloat(pp_ctr);
        }
        //Gastos financieros
        var pp_gfin = $('#PP_GFIN').val();
        if (pp_gfin === "") {
            pp_gfin = 0;
        } else {
            pp_gfin = parseFloat(pp_gfin);
        }

        //Leemos la tabla IVA de parámetros
        var p_iva = $('#P_IVA').val();
        p_iva = JSON.parse(p_iva);
        ////console.log((("La tabla de IVA de parámetros es: ", p_iva);

        var tt_bruto = 0;
        var tt_neto = 0;
        var tt_coste = 0;
        var tt_imp_dto = 0;
        var deci = 2;
        var pp_impu = 0;

        ////console.log((("PP_LNA_ es: ", pp_lna_);
        var pp_lna = JSON.parse(pp_lna_);

        if (pp_lna !== "") {
            for (var i = 0; i < pp_lna.length; i++) {
                var cda = '';
                var importe = 0;
                var ar_tiva = 0;
                $.each(pp_lna[i], function (clave, valor) {
                    //////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                    switch (clave) {
                        case 'c0':
                            cda = valor;
                            break;
                        case 'c7':
                            importe = valor;
                            if (importe === "") {
                                importe = 0;
                            } else {
                                importe = parseFloat(valor);
                            }
                            break;
                        case 'c8':
                            ar_tiva = parseInt(valor);
                            break;
                    }
                });

                ////console.log((("cda es: " + cda);
                ////console.log((("importe es: " + importe);
                ////console.log((("ar_tiva es: " + ar_tiva);

                var bruto = parseFloat(importe);
                var tipo_iva = "";
                if (iva_fijo !== "") {
                    tipo_iva = parseInt(iva_fijo);
                } else {
                    tipo_iva = parseInt(ar_tiva);
                    if ((tipo_iva < 0) || (tipo_iva > 3)) {
                        tipo_iva = 0;
                    }
                }

                tt_bruto += bruto;
                ////console.log((("TT_BRUTO ES: " + tt_bruto);

                //Ajustamos descuentos
                var imp_dtg = 0;
                var imp_dtp = 0;
                if (pp_dtg !== 0) {
                    imp_dtg = bruto * pp_dtg / 100;
                    //Redondeamos al número de decimales definido previamente
                    imp_dtg = Math.round(imp_dtg * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtg;

                if (parseFloat(pp_dtp) !== 0) {
                    imp_dtp = bruto * pp_dtp / 100;
                    imp_dtp = Math.round(imp_dtp * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtp;

                tt_imp_dto += imp_dtg + imp_dtp;

                var iva = bruto * p_iva[tipo_iva][0] / 100;
                iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);
                ////console.log((("IVA calculado es: " + iva);

                var req = 0;
                if (rec_eq === 1) {
                    req = bruto * p_iva[tipo_iva][1] / 100;
                    req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
                }

                pp_impu += iva + req;

            }
        }

        tt_neto += tt_bruto + pp_gfin + pp_ctr - tt_imp_dto;

        //IVA a los portes
        iva = pp_ctr * p_iva[0][0] / 100;
        iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);

        ////console.log((("IVA de portes es: " + iva);

        req = 0;
        if (rec_eq === 1) {
            req = pp_ctr * p_iva[0][1] / 100;
            req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
        }

        pp_impu += iva + req;

        //Escribimos los resultados en el formulario
        $('#PP_BRU').attr('value', tt_bruto);
        $('#DX_TDT').attr('value', tt_imp_dto);
        $('#PP_NETO').attr('value', tt_neto);
        $('#PP_IMPU').attr('value', pp_impu);
        $('#PP_TTT').attr('value', eval(tt_neto + pp_impu));

    }

}

//Función que comprueba que el importe de cobro sea >= que la suma de los importes cobrados de las facturas canceladas
function comp_importe_cobro() {
    ////console.log((('@comp_importe_cobro');
    var res = true;

    //Leemos el valor del importe cobrado
    var imp_cobro = $('#CB_IMPO').val();
    //Obtenemos la suma de importes de las facturas canceladas - suma de la columna 3
    var tabla = $('#tabla_cb_fras').DataTable();
    var tt_facturas = tabla.column(2).data().sum();

    ////console.log((("Importe Cobro es: " + imp_cobro);
    ////console.log((("TTT_FRAS ES: " + tt_facturas);

    if (tt_facturas !== 0) {
        if (imp_cobro === "") {
            res = false;
            $('#alert_cobros').html("No coincide el importe del documento con la suma de cobros, revise.<button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">&times;</button>").addClass('alert-danger');
        } else {
            if ((parseFloat(imp_cobro)) < tt_facturas) {
                res = false;
                $('#alert_cobros').html("No coincide el importe del documento con la suma de cobros, revise.<button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">&times;</button>").addClass('alert-danger');
            }
        }
    }

    return res;

}

function calculaTotalRemesa() {
    ////console.log((('@calculaTotalRemesa');
    //Obtenemos la suma de importes de los cobros canceladas - suma de la columna 3 y lo ponemos en el campo total
    var tabla = $('#tabla_rm_cob').DataTable();
    var tt_remesa = tabla.column(2).data().sum();
    $('#RM_TTT').prop('value', tt_remesa);

}

function calculaTotalRemesaP() {
    ////console.log((('@calculaTotalRemesaP');
    //Obtenemos la suma de importes de los pagos canceladas - suma de la columna 3 y lo ponemos en el campo total
    var tabla = $('#tabla_rm_pag').DataTable();
    var tt_remesa = tabla.column(2).data().sum();
    $('#XT_TTT').prop('value', tt_remesa);

}

//Función calcular totales para el formulario PRESUPUESTO DE CLIENTE
function calculaTotalesPC() {
    ////console.log((("@calculaTotalesPC");
    //Leemos el régimen de IVA asignado al cliente
    var cl_tiva = $('#CL_TPIVA').val();
    var iva_fijo = "";
    var rec_eq = "";

    if (cl_tiva === "") {
        ////console.log((("Falta el IVA del cliente, sino no se puede proceder.");
    } else {
        cl_tiva = parseInt(cl_tiva);


        ////console.log((("CL_TIVA es " + cl_tiva);

        if (cl_tiva === 1) {
            rec_eq = 1;
        } //El del artículo + el recargo de equivalencia
        else if (cl_tiva === 2) {
            iva_fijo = 2;
        } //Siempre exento
        else if (cl_tiva === 3) {
            iva_fijo = 0;
        } //Siempre general
        else if (cl_tiva === 4) {
            iva_fijo = 1;
        } //Siempre reducido

        //Llamamos a la función que recorre los datagrids y escribe su valor en el campo hidden relacionado (PC_LNA y PC_LNA_ en este caso)
        escribirHiddenGrids();

        //Obtenemos los valores del formulario
        //Líneas del albarán
        var pc_lna_ = $('#PC_LNA_').val();
        //% Dto general
        var pc_dtg = $('#PC_DTG').val();
        if (pc_dtg === "") {
            pc_dtg = 0;
        } else {
            pc_dtg = parseFloat(pc_dtg);
        }
        //% Dto pronto pago
        var pc_dtp = $('#PC_DTP').val();
        if (pc_dtp === "") {
            pc_dtp = 0;
        } else {
            pc_dtp = parseFloat(pc_dtp);
        }
        //Coste de transporte
        var pc_ctr = $('#PC_CTR').val();
        if (pc_ctr === "") {
            pc_ctr = 0;
        } else {
            pc_ctr = parseFloat(pc_ctr);
        }
        //Gastos financieros
        var pc_gfin = $('#PC_GFIN').val();
        if (pc_gfin === "") {
            pc_gfin = 0;
        } else {
            pc_gfin = parseFloat(pc_gfin);
        }

        //Leemos la tabla IVA de parámetros
        var p_iva = $('#P_IVA').val();
        p_iva = JSON.parse(p_iva);
        ////console.log((("La tabla de IVA de parámetros es: ", p_iva);

        var tt_bruto = 0;
        var tt_neto = 0;
        var tt_coste = 0;
        var tt_imp_dto = 0;
        var deci = 2;
        var pc_impu = 0;

        ////console.log((("PC_LNA_ es: ", pc_lna_);
        var pc_lna = JSON.parse(pc_lna_);

        if (pc_lna !== "") {
            for (var i = 0; i < pc_lna.length; i++) {
                var cda = '';
                var deno = '';
                var kit = '';
                var uds = 0;
                var pvp = 0;
                var dto = 0;
                var neto = 0;
                var importe = 0;
                var pcos = 0;
                var ar_tiva = 0;
                $.each(pc_lna[i], function (clave, valor) {
                    //////console.log((('Clave es ' + clave + ' y valor es: ' + valor);
                    switch (clave) {
                        case 'c0':
                            cda = valor;
                            break;
                        case 'c1':
                            deno = valor;
                            break;
                        case 'c2':
                            uds = valor;
                            if (uds === "") {
                                uds = 0;
                            } else {
                                uds = parseFloat(valor);
                            }
                            break;
                        case 'c3':
                            pvp = valor;
                            if (pvp === "") {
                                pvp = 0;
                            } else {
                                pvp = parseFloat(valor);
                            }
                            break;
                        case 'c4':
                            dto = valor;
                            if (dto === "") {
                                dto = 0;
                            } else {
                                dto = parseFloat(valor);
                            }
                            break;
                        case 'c5':
                            neto = valor;
                            if (neto === "") {
                                neto = 0;
                            } else {
                                neto = parseFloat(valor);
                            }
                            break;
                        case 'c6':
                            importe = valor;
                            if (importe === "") {
                                importe = 0;
                            } else {
                                importe = parseFloat(valor);
                            }
                            break;
                        case 'c7':
                            pcos = valor;
                            if (pcos === "") {
                                pcos = 0;
                            } else {
                                pcos = parseFloat(valor);
                            }
                            break;
                        case 'c8':
                            kit = valor;
                            break;
                        case 'c9':
                            ar_tiva = parseInt(valor);
                            break;
                    }
                });

                ////console.log((("cda es: " + cda);
                ////console.log((("deno es: " + deno);
                ////console.log((("uds es: " + uds);
                ////console.log((("pvp es: " + pvp);
                ////console.log((("dto es: " + dto);
                ////console.log((("neto es: " + neto);
                ////console.log((("importe es: " + importe);
                ////console.log((("pcos es: " + pcos);
                ////console.log((("kit es: " + kit);
                ////console.log((("ar_tiva es: " + ar_tiva);

                var bruto = parseFloat(importe);
                var tipo_iva = "";
                if (iva_fijo !== "") {
                    tipo_iva = parseInt(iva_fijo);
                } else {
                    tipo_iva = parseInt(ar_tiva);
                    if ((tipo_iva < 0) || (tipo_iva > 3)) {
                        tipo_iva = 0;
                    }
                }

                tt_bruto += bruto;
                ////console.log((("TT_BRUTO ES: " + tt_bruto);

                //Ajustamos descuentos
                var imp_dtg = 0;
                var imp_dtp = 0;
                if (pc_dtg !== 0) {
                    imp_dtg = bruto * pc_dtg / 100;
                    //Redondeamos al número de decimales definido previamente
                    imp_dtg = Math.round(imp_dtg * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtg;

                if (parseFloat(pc_dtp) !== 0) {
                    imp_dtp = bruto * pc_dtp / 100;
                    imp_dtp = Math.round(imp_dtp * Math.pow(10, deci)) / Math.pow(10, deci);
                }
                bruto -= imp_dtp;

                tt_imp_dto += imp_dtg + imp_dtp;

                var iva = bruto * p_iva[tipo_iva][0] / 100;
                iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);
                ////console.log((("IVA calculado es: " + iva);

                var req = 0;
                if (rec_eq === 1) {
                    req = bruto * p_iva[tipo_iva][1] / 100;
                    req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
                }

                pc_impu += iva + req;

            }
        }

        tt_neto += tt_bruto + pc_gfin + pc_ctr - tt_imp_dto;

        //IVA a los portes
        iva = pc_ctr * p_iva[0][0] / 100;
        iva = Math.round(iva * Math.pow(10, deci)) / Math.pow(10, deci);

        ////console.log((("IVA de portes es: " + iva);

        req = 0;
        if (rec_eq === 1) {
            req = pc_ctr * p_iva[0][1] / 100;
            req = Math.round(req * Math.pow(10, deci)) / Math.pow(10, deci);
        }

        pc_impu += iva + req;

        //Escribimos los resultados en el formulario
        $('#PC_BRU').attr('value', tt_bruto);
        $('#DX_TDT').attr('value', tt_imp_dto);
        $('#PC_NETO').attr('value', tt_neto);
        $('#PC_IMPU').attr('value', pc_impu);
        $('#PC_TTT').attr('value', eval(tt_neto + pc_impu));

    }

}

//Función que comprueba que el importe de pago sea >= que la suma de los importes cobrados de las facturas canceladas
function comp_importe_pago() {
    ////console.log((('@comp_importe_pago');
    var res = true;

    //Leemos el valor del importe pagado
    var imp_pago = $('#PG_IMPO').val();
    //Obtenemos la suma de importes de las facturas canceladas - suma de la columna 3
    var tabla = $('#tabla_pg_fras').DataTable();
    var tt_facturas = tabla.column(2).data().sum();

    ////console.log((("Importe Pago es: " + imp_pago);
    ////console.log((("TTT_FRAS ES: " + tt_facturas);

    if (tt_facturas !== 0) {
        if (imp_pago === "") {
            res = false;
            $('#alert_pagos').html("No coincide el importe del documento con la suma de pagos, revise.<button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">&times;</button>").addClass('alert-danger');
        } else {
            if ((parseFloat(imp_pago)) < tt_facturas) {
                res = false;
                $('#alert_pagos').html("No coincide el importe del documento con la suma de pagos, revise.<button type=\"button\" class=\"close\" data-dismiss=\"alert\" aria-hidden=\"true\">&times;</button>").addClass('alert-danger');
            }
        }
    }

    return res;

}


//Función calcular importe recuento en los inventarios
function calculaImpRecuento() {
    var udsinv = $('#id_udsinv').val();
    var pcoste = $('#id_pcoste').val();
    var imprecuento = udsinv * pcoste;
    $('#id_imprecuento').prop('value', imprecuento);
}

//Función de descarga de un archivo - Lo utilizaremos para la exportación a contabilidad
function descargarArchivo(contenidoEnBlob, nombreArchivo) {
    var reader = new FileReader();
    reader.onload = function (event) {
        var save = document.createElement('a');
        save.href = event.target.result;
        save.target = '_blank';
        save.download = nombreArchivo || 'archivo.dat';
        var clicEvent = new MouseEvent('click', {
            'view': window,
            'bubbles': true,
            'cancelable': true
        });
        save.dispatchEvent(clicEvent);
        (window.URL || window.webkitURL).revokeObjectURL(save.href);
    };
    reader.readAsDataURL(contenidoEnBlob);
}


//Genera un objeto Blob con los datos en un archivo TXT
function generarTexto(datos) {
    var info = datos.split('\n');

    var texto = [];
    for (i = 0; i < info.length; i++) {
        texto.push(info[i]);
        texto.push('\r\n');
    }

    //El contructor de Blob requiere un Array en el primer parámetro
    //así que no es necesario usar toString. el segundo parámetro
    //es el tipo MIME del archivo
    return new Blob(texto, {
        type: 'text/plain'
    });
}

/**
 * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
 */
function makeTextFile(text) {
    var data = new Blob([text], {type: 'application/vnd.ms-excel'});
    // If we are replacing a previously generated file we need to
    // manually revoke the object URL to avoid memory leaks.
    /*if (textFile !== null) {
     window.URL.revokeObjectURL(textFile);
     }*/

    textFile = window.URL.createObjectURL(data);
    return textFile;
}

//Función utilizada en la importación de tarifas. Al seleccionar un fichero de texto, lo lee e inserta su contenido en el campo TX_LNAS
function procesarFile(files) {
    ////console.log((("@procesarFile");
    var file = files[0];

    var reader = new FileReader();

    reader.onload = function (e) {
        // Cuando éste evento se dispara, los datos están ya disponibles.
        // Se trata de copiarlos a una área <div> en la página.
        //var output = document.getElementById("fileOutput");
        //output.textContent = e.target.result;
        $('#TX_LNAS').prop('value', e.target.result);
    };
    reader.readAsText(file);

    $('#NOM_FICH').prop('value', $('#fich').val());
}

//Función utilizada en el formulario de artículos para el cálculo del coste total en escandallos
function calculaTotalCoste() {
    var uds = $('#id_uds').val();
    var pcoste = $('#id_pcoste').val();
    var totpcoste = uds * pcoste;
    totpcoste = Math.round(totpcoste * Math.pow(10, 4)) / Math.pow(10, 4);
    $('#id_totcoste').prop('value', totpcoste);
}

//Función utilizada en el formulario de partes de producción para el cálculo del valor
function calculaValor() {
    var uds = $('#id_udspx').val();
    var pcoste = $('#id_pcostepx').val();
    var total = uds * pcoste;
    total = Math.round(total * Math.pow(10, 2)) / Math.pow(10, 2);
    $('#id_valorpx').prop('value', total);
}

//Función utilizada en el formulario de partes de producción para el cálculo total de la columna valor
function calculaTotalParte() {
    var $TABLE = $('#tabla_px_lna'); //ID de la tabla datagrid que contiene los datos
    var table = $TABLE.DataTable();
    var suma = table.column(4).data().sum();
    suma = Math.round(suma * Math.pow(10, 2)) / Math.pow(10, 2);
    ////console.log((("SUMA ES: " + suma);
    $('#PX_TTT').prop('value', suma);
}

//Función utilizada en el formulario de hincidencias para cambiar la entidad sobre la que se realiza la búsqueda del documento, según
//el valor del campo entidad
function cambiaListadoEntidad(entidad) {
    ////console.log((('@cambiaListadoEntidad');
    if (entidad !== "") {
        ////console.log((('Cambiando entidad en la lupa a ' + entidad);
        $('#idx_busqueda_cajena').attr('data-entidad', entidad);
        $('#idx_borrado_cajena').attr('data-entidad', entidad);
        var campos_mostrar = '';
        var campos_cabecera = '';
        switch (entidad) {
            case 'presupuestos':
                campos_mostrar = "id,PC_FEC,PC_CCL,CL_DENO,PC_NETO,PC_IMPU,PC_TTT,PC_EST";
                campos_cabecera = "Nº Presupuesto, Fecha, Cliente, Nombre Cliente, Neto, Impuestos, Total, Estado";
                break;
            case 'pedidos_cl':
                campos_mostrar = "id,PD_FEC,PD_CCL,CL_DENO,PD_NETO,PD_IMPU,PD_TTT,PD_EST";
                campos_cabecera = "Nº Pedido, Fecha, Cliente, Nombre Cliente, Neto, Impuestos, Total, Estado";
                break;
            case 'alb-venta':
                campos_mostrar = "id,AV_FEC,AV_CCL,AV_CCL_DENO,AV_VD,AV_DEL,AV_TTT,AV_FRA,AV_FFR";
                campos_cabecera = "Nº Albarán, Fecha, Cliente, Nombre Cliente, Vend, Deleg, Total Albarán, Nº Factura, Fecha Fra";
                break;
            case 'facturas-e':
                campos_mostrar = "id,FE_FEC,FE_CCL,FE_NMCL,FE_TTT,FE_PTE";
                campos_cabecera = "Nº Factura, Fecha, Cliente, Nombre Cliente, Total, Pendiente Cobro";
                break;
            case 'cobros':
                campos_mostrar = "id,CB_CCL,CB_NMCL,CB_FEC,CB_VTO,CB_TIPO,CB_EST,CB_IMPO";
                campos_cabecera = "NºCobro, Cliente, Nombre Cliente, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe Cobro";
                break;
            case 'remesas':
                campos_mostrar = "id,RM_FEC,RM_NMBC,RM_TIPO,RM_TTT,RM_GFIN";
                campos_cabecera = "Nº Remesa, Fecha Remesa, Nombre Banco, Tipo Remesa, Total Remesa, Gastos Financieros";
                break;
            case 'pedidos_pr':
                campos_mostrar = "id,PP_FEC,PP_EST,PP_CPR,PP_CPR_DENO,PP_NETO,PP_IMPU,PP_TTT";
                campos_cabecera = "Nº Pedido, Fecha, Estado, Proveedor, Nombre Proveedor, Neto, Impuestos, Total";
                break;
            case 'alb-compra':
                campos_mostrar = "id,AC_FEC,AC_SUA,AC_CPR,AC_NMPR,AC_TTT,AC_FRA,AC_FFR";
                campos_cabecera = "Nº Albarán, Fecha, Su Albarán, Proveedor, Nombre Proveedor, Total, Nº Factura, Fecha Factura";
                break;
            case 'facturas-r':
                campos_mostrar = "id, FR_ALM, FR_FEC, FR_CPR, FR_NMPR, FR_TTT, FR_PTE";
                campos_cabecera = "Nº Factura, Alm, Fecha Fra, Proveedor, Nombre Proveedor, Total, Pendiente Pago";
                break;
            case 'pagos':
                campos_mostrar = "id,PG_CPR,PG_NMPR,PG_FEC,PG_VTO,PG_TIPO,PG_EST,PG_IMPO";
                campos_cabecera = "Nº Pago, Proveedor, Nombre Proveedor, Fecha Emisión, Fecha Vto, Tipo, Estado, Importe";
                break;
            case 'transferencias':
                campos_mostrar = "id,XT_FEC,XT_NMBC,XT_TIPO,XT_TTT";
                campos_cabecera = "Nº Remesa, Fecha Remesa, Nombre Banco, Tipo Remesa, Total Remesa";
                break;
        }

        $('#idx_busqueda_cajena').attr('data-campos-mostrar', campos_mostrar);
        $('#idx_busqueda_cajena').attr('data-campos-cabecera', campos_cabecera);
    } else {
        $('#idx_busqueda_cajena').attr('data-entidad', '');
        $('#idx_borrado_cajena').attr('data-entidad', '');
    }
}

//Función calcular línea al cambiar uds y pvp en apertura de asistencias
function calculaLineaPT() {
    var uds = $('#id_uds').val();
    var pvp = $('#id_pvp').val();
    var importe = uds * pvp;
    $('#id_importe').prop('value', importe);
}
