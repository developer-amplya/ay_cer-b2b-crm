$(document).ready(function () {

    ////console.log((('jQuery on!');

    /* ************************************************************************/
    $('#bodyContent').slideDown();

    /* vaciar sessionStorage al cambiar de página (evento: clic) **************/
    $('.navbar-nav li > a').click(function (e) {
        sessionStorage.removeItem('entidad');
        sessionStorage.removeItem('registro_activo');
        sessionStorage.removeItem('registros_entidad_relacionada');

        //sessionStorage.removeItem('registro_clave_ajena');
        sessionStorage.removeItem('formulario_obj');

        sessionStorage.accion = 'insertar';
        // estas líneas vacían rutas_origen
        var rutas_origen = JSON.parse(sessionStorage.rutas_origen);
        rutas_origen.length = 0;
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
    });

    /* Cierre por inactividad (middleware CierreInactividad) *******************
     * Cuenta atrás en la barra superior. Cada petición AJAX cuenta como actividad también en el servidor, así
     * que la reinicia. A cero cierra la sesión (el login avisa del motivo). Si el servidor ya la cerró, una
     * petición AJAX recibe 401 con la dirección del login y vamos allí en vez de quedarnos con un error mudo. */
    (function () {
        var $contador = $('#contador-inactividad');
        if (!$contador.length) return;
        var total = parseInt($contador.data('segundos'), 10) || 600;
        var fin = Date.now() + total * 1000; // con la hora: el navegador frena los intervalos en segundo plano
        var dos = function (n) { return (n < 10 ? '0' : '') + n; };
        var pintar = function () {
            var quedan = Math.max(0, Math.ceil((fin - Date.now()) / 1000));
            $('#contador-inactividad-texto').text(dos(Math.floor(quedan / 60)) + ':' + dos(quedan % 60));
            $contador.toggleClass('casi-fuera', quedan <= 60);
            if (quedan === 0) {
                clearInterval(reloj);
                $('#logout-motivo').val('inactividad');
                $('#logout-form').submit();
            }
        };
        var reloj = setInterval(pintar, 1000);
        $(document).ajaxComplete(function (e, xhr) {
            if (xhr.status === 401) {
                window.location.href = (xhr.responseJSON && xhr.responseJSON.redirect) || '/login';
                return;
            }
            fin = Date.now() + total * 1000;
            pintar();
        });
    })();

    /* Inicializar los tooltip para toda la web *******************************/
    $('[data-bs-toggle="tooltip"]').tooltip();

    //El menú contextual debe ocultarse cuando se hace click sobre él
    $('.enlace-tooltip').on('click', function (e) {
        $(this).blur();
    });
    // evento: clic en botón nuevo ---------------------------------------------
    $('.nuevo-btn').click(function (e) {
        sessionStorage.accion = 'insertar';
        sessionStorage.removeItem('registro_activo');
        sessionStorage.removeItem('id_registro_activo');
        sessionStorage.removeItem('registro_clave_ajena');
        // sin la consulta: con ?id= se volvería a cargar la misma ficha
        window.location.assign(window.location.pathname);
    });

    ////////////////////////////////////////////////////////////////////////////
    // Construir y mostrar el formulario de búsqueda ---------------------------
    $('.buscar-btn').click(function (e) {

        // caso de que se hubiese cerrado previamente una ventana modal de una
        // clave ajena sin seleccionar un registro (revisable/mejorable?)
        sessionStorage.removeItem('fk');

        // este valor se toma del atributo data-entidad del botón buscar
        var entidad = $(this).data('entidad');

        // ////console.log((('Búsqueda entidad: ' + entidad);

        // este valor se toma del atributo data-campos-mostrar del botón buscar
        // (podría sustituirse por sessionStorage de la entidad activa)
        var campos_a_mostrar = $(this).data('campos-mostrar');

        ////console.log('Campos a mostrar: ' + campos_a_mostrar);
        var campos_cabecera = $(this).data('campos-cabecera');

        // este valor es para los campos que queremos que aparezcan en filtros.
        var campos_filtrar = $(this).data('campos-filtrar');
        sessionStorage.campos_filtrar = campos_filtrar;
        var campos_filtrar_nombre = $(this).data('campos-filtrar-nombre');
        sessionStorage.campos_filtrar_nombre = campos_filtrar_nombre;

        // escribimos el valor anterior en el atributo value del input hidden en
        // formulario búsqueda
        //$('#entidad').val(entidad);
        $('#entidad').attr('value', entidad);
        console.log(entidad);
        //var campos_filtro = $(this).data('campos-filtro');
        //////console.log(campos_filtro);
        // cargamos la lista de registros a filtrar usando ajax

        //Recogemos las preguntas de la entidad
        var preguntas = $(this).data('preguntas');
        var valorFiltro = document.getElementById('valor_filtro');
        //preguntas=valorFiltro.value;
        // Lógica para asignar el valor correcto a la variable 'preguntas'
        if (preguntas != undefined){
            if (preguntas.length > 0 && valorFiltro.value.length === 0) {
                preguntas = preguntas.split(',');
                var valorFiltro = document.getElementById('valor_filtro');
                valorFiltro.value = preguntas;
                var pregunta_string = "";
                $.each(preguntas, function (index, pregunta) {
                    campos_lista = campos_cabecera.split(',');
                    valor_pregunta = pregunta.split('|');
                    pregunta_string = pregunta_string + "<button onclick='eliminarFiltro(this)' class='btn-custom-white' id='"+pregunta+"'><span class='custom-close'>&times;</span> " + campos_lista[index] + '->' + valor_pregunta[2] + "</button>";
                });
                // Cambiar el contenido y el estilo
                let divFiltro = document.getElementById("filtro");
                divFiltro.style.display = "";
                divFiltro.innerHTML = "Filtros: " + pregunta_string;
                divFiltro.style.color = "Black";
                divFiltro.style.textAlign = "left";
                divFiltro.style.margin = "7px 50px";
            }
        } else {
            preguntas = valorFiltro.value;
        }
        console.log("Preguntas Final:",preguntas);
        //Recogemos los campos por los que ordenaremos
        var orden = $(this).data('orden');

        obtenerTodosRegistros(entidad, campos_a_mostrar, crearListaFiltrada, campos_cabecera, preguntas, orden);
    });

    ////////////////////////////////////////////////////////////////////////////
    // evento: clic en un registro de la ventana modal de búsqueda -------------
    // se rellena el form de la entidad con los datos del registro clicado
    // usamos el método 'on' de forma delegada para poder acceder a un
    // elemento que se ha añadido al DOM dinámicamente
    $('tbody.list').on('click', 'td.registro', function () {

        ////console.log((('Clic en la ventana de búsqueda para seleccionar un registro.');

        // se comprueba si tratamos una clave ajena, previamente se ha clicado
        // un botón de buscar clave ajena en un formulario
        if (sessionStorage.fk) {

            //////console.log((('Se ha buscado y seleccionado una clave ajena.');

            var fk = sessionStorage.fk;
            sessionStorage.removeItem('fk');

            /************************ REVISAR *********************************/
            // tal vez se puede usar una función genérica para obtener el registro

            var entidad = $('#entidad').val();
            //////console.log((('Entidad de la clave ajena: ' + entidad);
            //var campo = 'id';
            //MC - 23/05/2017 - Hemos tenido que crear un nuevo atributo para poder escribir distintas claves ajenas que apuntan a una misma entidad
            var entidad_e = $('#entidad_e').val();
            var campo = $(this).data('id-campo');
            var valor = $(this).data('id-registro');
            //////console.log((('ID del registro seleccionado: ' + id);
            ////console.log(((entidad);
            ////console.log(((campo);
            ////console.log(((valor);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/obtener_registro/' + entidad + '/' + valor,
                //url: '/obtener_registro/' + entidad + '/' + campo + '/' + valor,
                data: '_token = <?php echo csrf_token() ?>',
                beforeSend: function() {
                    // Mostrar un mensaje de carga o procesamiento
                    console.log('Petición Inicial');
                    $('#mensaje').html('Procesando solicitud...');
                },
                success: function (data) {
                    ////console.log(((data.registro);
                    //MC - 23/05/2017 - Para que escriba en la entidad que le indiquemos, así solucionamos la escritura de distintas claves ajenas
                    //que apuntan a la misma entidad
                    if (entidad_e !== "") {
                        entidad = entidad_e;
                    }
                    escribirDatos(data.registro, entidad, sessionStorage.campos_clave_ajena, sessionStorage.campos_a_mostrar);

                }, error: function (textStatus, errorThrown) {
                    ////console.log(((textStatus + ' ' + errorThrown);
                },
                complete: function() {
                    // Código a ejecutar siempre después de la petición
                    console.log('Petición completada');
                }
            });
            /******************************************************************/

            // revisar qué hacen estas dos líneas ??
            input = $('button[data-entidad="' + fk + '"]').siblings('input');
            $(input).val();

        } else { // previamente se ha clicado el botón 'Buscar' del formulario

            // este valor se toma del input hidden en formulario_busqueda
            var entidad = $('#entidad').val();

            var id = $(this).data('id-registro');

            // Función que recupera un registro completo al hacer clic en una
            // línea de la lista de búsqueda/filtrado. Posteriormente los datos
            // se escriben en el formulario desde el que se realizó la búsqueda
            obtenerUnRegistro(id, entidad);

            // cambiamos el atributo action del formulario de insertar a actualizar
            sessionStorage.accion = 'actualizar';
            $('#form-' + entidad).attr('action', '/' + sessionStorage.accion + '_en_' + entidad);

            // damos valor al input hidden que pasará el ID al controller
            $('input[name="id"]').attr('value', id);

            // guardamos la id del registro activo en sessionStorage
            //////console.log((('En este punto se guarda la id del registro activo: ' + id);
            sessionStorage.id_registro_activo = id; // !! se cambia a undefined al
            // cambiar de entidad ?? revisarlo
        }

        // cerramos la ventana modal
        $('#formulario-busqueda').modal('hide');

        // se borra la tabla con los resultados de la búsqueda y el ul de paginación
        $('tbody.list').empty();
        $('.pagination').empty();
    });

    ////////////////////////////////////////////////////////////////////////////
    // evento: clic en buscar clave ajena --------------------------------------
    $('.buscar-clave-ajena').on('click', function (e) {

        // este valor se toma del atributo data-entidad del botón buscar
        var entidad = $(this).data('entidad');
        console.log('clave_ajena',entidad);
        // este valor se toma del atributo data-campos-mostrar del botón buscar
        // (podría sustituirse por sessionStorage de la entidad activa)
        var campos_a_mostrar = $(this).data('campos-mostrar');
        sessionStorage.campos_a_mostrar = campos_a_mostrar;

        // se guardan los campos que necesitamos en sesión para poder rellenarlos
        // sin tener que usar la función "escribirDatos"
        var campos_clave_ajena = $(this).data('campos-clave-ajena');
        sessionStorage.campos_clave_ajena = campos_clave_ajena;

        //Recogemos las preguntas de la entidad
        var preguntas = $(this).data('preguntas');
        var valorFiltro = document.getElementById('valor_filtro');
        console.log('clave_ajena_preguntas',preguntas);
        //preguntas=valorFiltro.value;
        // Lógica para asignar el valor correcto a la variable 'preguntas'
        if (preguntas != undefined){
            if (preguntas.length > 0 && valorFiltro.value.length === 0) {
                preguntas = preguntas.split(',');
                var valorFiltro = document.getElementById('valor_filtro');
                valorFiltro.value = preguntas;
                var pregunta_string = "";
                $.each(preguntas, function (index, pregunta) {
                    campos_lista = campos_cabecera.split(',');
                    valor_pregunta = pregunta.split('|');
                    pregunta_string = pregunta_string + "<button onclick='eliminarFiltro(this)' class='btn-custom-white' id='"+pregunta+"'><span class='custom-close'>&times;</span> " + campos_lista[index] + '->' + valor_pregunta[2] + "</button>";
                });
                // Cambiar el contenido y el estilo
                let divFiltro = document.getElementById("filtro");
                divFiltro.style.display = "";
                divFiltro.innerHTML = "Filtros: " + pregunta_string;
                divFiltro.style.color = "Black";
                divFiltro.style.textAlign = "left";
                divFiltro.style.margin = "7px 50px";
            }
        } else {
            console.log('No hay filtro');
            let divFiltro = document.getElementById("filtro");
            divFiltro.innerHTML="";
            var valorFiltro = document.getElementById('valor_filtro');
            valorFiltro.value="";
            preguntas = valorFiltro.value;
        }
        // escribimos el valor anterior en el atributo value del input hidden en
        // formulario búsqueda
        //$('#entidad').val(entidad);
        $('#entidad').attr('value', entidad);

        //MC - 23/05/2017 - Hemos tenido que crear un nuevo atributo para poder escribir distintas claves ajenas que apuntan a una misma entidad
        var entidad_e = $(this).data('entidad-e');
        if (entidad_e !== undefined) {
            ////console.log((("Entidad a escribir " + entidad_e);
            $('#entidad_e').attr('value', entidad_e);
        } else {
            ////console.log((("Entidad a escribir " + entidad);
            $('#entidad_e').attr('value', '');
        }

        // ponemos en sesión un indicador de que tratamos una clave ajena y su
        // nombre
        sessionStorage.fk = entidad;

        var campos_cabecera = $(this).data('campos-cabecera');

        //Recogemos las preguntas de la entidad
        var preguntas = $(this).data('preguntas');

        // cargamos la lista de registros a filtrar usando ajax
        obtenerTodosRegistros(entidad, campos_a_mostrar, crearListaFiltrada, campos_cabecera, preguntas);
    });


    ////////////////////////////////////////////////////////////////////////////
    // evento: Pasar el ratón por encima en buscar clave ajena --------------------------------------
    $('.buscar-clave-ajena').on('mouseover', function (e) {
        //$('.buscar-clave-ajena').toggle();
    });
    var funcion_crea_clave_ajena = function (e,parametro){
        ///console.log('Crear/editar registro clave ajena en: ' + $(this).data('entidad'));
        sessionStorage.origen = sessionStorage.entidad;
        escribirHiddenGrids();
        var textarea = document.getElementById($(e).data('formulario'));
        recolector($(e).data('formulario'));
        var clave_ajena = $(e).data('clave-ajena');
        var clave_ajena_valor = $('#' + clave_ajena).val();
        var entidad_clave_ajena = $(e).data('entidad');
        var registro_clave_ajena = new Object;
        registro_clave_ajena.entidad = entidad_clave_ajena;
        registro_clave_ajena.id = '0';
        registro_clave_ajena.valor = clave_ajena_valor;
        sessionStorage.registro_clave_ajena = JSON.stringify(registro_clave_ajena);
        if (clave_ajena_valor === '') {
            sessionStorage.accion = 'insertar';

        } else {
            sessionStorage.accion = 'actualizar';
        }
        window.location.assign("clave_ajena/" + $(e).data('entidad'));
    };
    window.funcion_crea_clave_ajena = funcion_crea_clave_ajena;
    ////////////////////////////////////////////////////////////////////////////
    // evento: clic en crear clave ajena ---------------------------------------
    $('.crear-clave-ajena').on('click', function () {

        ///console.log('Crear/editar registro clave ajena en: ' + $(this).data('entidad'));

        // se establece el origen al que se volverá tras finalizar la edición
        sessionStorage.origen = sessionStorage.entidad;

        escribirHiddenGrids();


        // se llama a una función que recolecta los datos del form y los convierte
        // en un objeto que guarda en sesión para poblar el form a la vuelta
        var textarea = document.getElementById($(this).data('formulario'));
        recolector($(this).data('formulario'));

        var clave_ajena = $(this).data('clave-ajena');
        var clave_ajena_valor = $('#' + clave_ajena).val();
        //////console.log(((clave_ajena_valor);
        var entidad_clave_ajena = $(this).data('entidad');
        var registro_clave_ajena = new Object;

        registro_clave_ajena.entidad = entidad_clave_ajena;
        //El campo de búsqueda siempre es el 'id' (0 para gsBase, aunque data-clave-ajena tenga otro  valor)
        //registro_clave_ajena.id = clave_ajena;
        registro_clave_ajena.id = '0';
        registro_clave_ajena.valor = clave_ajena_valor;
        ////console.log(((registro_clave_ajena);
        sessionStorage.registro_clave_ajena = JSON.stringify(registro_clave_ajena);

        if (clave_ajena_valor === '') {
            sessionStorage.accion = 'insertar';

        } else {
            sessionStorage.accion = 'actualizar';
        }

        window.location.assign("clave_ajena/" + $(this).data('entidad'));
    });

    ////////////////////////////////////////////////////////////////////////////
    //Pulsamos en el botón volver de un formulario -----------------------------
    $('.btn-volver').on('click', function () {

        var rutas_origen = JSON.parse(sessionStorage.rutas_origen);
        ////console.log(((rutas_origen);
        rutas_origen.pop();
        ////console.log(((rutas_origen);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);
        window.location.assign(rutas_origen[rutas_origen.length - 1]);
    });


    ////////////////////////////////////////////////////////////////////////////
    // al cargar una página comprobamos si estamos retornando de una vista de
    // crear/editar una entidad de tipo clave ajena, en cuyo caso poblamos el
    // formulario de la entidad con los valores de 'formulario_obj' si los hubiese
    //////console.log((('fo:', sessionStorage.formulario_obj);
    if (sessionStorage.formulario_obj !== undefined && sessionStorage.entidad === sessionStorage.origen) {

        var datos = JSON.parse(sessionStorage.formulario_obj);
        var entidad = sessionStorage.entidad;

        sessionStorage.removeItem('formulario_obj');
        //sessionStorage.removeItem('registro_clave_ajena');
        sessionStorage.removeItem('origen');

        //sessionStorage.accion = 'actualizar';

        escribirDatos(datos, entidad);
    }

    ////////////////////////////////////////////////////////////////////////////
    // Marcar en el menú la página activa actual; por defecto se marca siempre
    // la página actual, luego se marca la página del menú superior, si nos
    // movemos a otra página del mismo menú no notaremos nada, pero si vamos al
    // submenú entonces veremos cómo la página superior sigue marcada
    current_href = this.location.pathname.substr(1);
    $('a[href="' + current_href + '"]').parents('li,ul').addClass('active');
    // El menú superior ya llega marcado desde el servidor (layouts/menu): solo si no, se usa el último clic guardado
    if (!$('#main-menu .navbar-left .nav-link.active').length) {
        $('#main-menu .navbar-left a[href="' + sessionStorage.mainmenu_item + '"]').parents('li,ul').addClass('active');
    }

    ////////////////////////////////////////////////////////////////////////////
    // evento: clic en un item del menú superior; guardamos en sesión la página
    // a la que vamos sólo si es del menú superior, así, mainmenu_item coincidirá
    // con la página actual y sólo veremos una marca
    $('#main-menu .navbar-left a').on('click', function () {
        sessionStorage.mainmenu_item = $(this).attr('href');
    });

    $('.collapse').on('shown.bs.collapse', function (e) {
        $('.collapse').not(this).removeClass('show');
    });

    $('[data-bs-toggle=collapse]').click(function (e) {
        $('[data-bs-toggle=collapse]').parent('li').removeClass('active');
        $(this).parent('li').toggleClass('active');
    });

    ////////////////////////////////////////////////////////////////////////////
    // evento: clic en botón btn-borrar-campo ----------------------------------
    $('.btn-borrar-campo').on('click', function () {
        //Este valor se toma del atributo data-entidad del botón borrar clave ajena
        var entidad = $(this).data('entidad');
        var ls_campos = $("input[data-entidad='" + entidad + "']").data('campos-ajenas');
        if (ls_campos && typeof ls_campos === 'string' && ls_campos.trim() !== "") {
            var campos_ajenas = ls_campos.split(',');
            ////console.log((('Campos claves ajenas a eliminar' + campos_ajenas);
            for (i = 0; i < campos_ajenas.length; i++) {
                var nom_campo = campos_ajenas[i]; //El nombre del campo que contiene el dato
                var campo_borrar = '#' + campos_ajenas[i]; //El nombre del campo a eliminar
                //El nombre del campo puede ser simple o configurado campo1|campo2, donde:
                //campo1 indica el nombre del campo que contiene el dato
                //campo2 indica el nombre del campo en el formulario donde debemos escribir el valor de campo1
                if (/\|/.test(nom_campo)) {
                    var info_campo = nom_campo.split('|');
                    campo_borrar = '#' + info_campo[1];
                }
                //Eliminamos el valor del campo
                //$(campo_borrar).attr('value', '');
                $(campo_borrar).prop('value', '');
            }
        }

    });

    ////////////////////////////////////////////////////////////////////////////
    // evento: clic en botón imprimir-albventa-btn ----------------------------------
    $('.imprimir-albventa-btn').on('click', function () {
        //Recogemos los valores para la impresión del documento
        var entidad = $(this).data('entidad');
        var id = $('#id').val();
        var campoCliente = $(this).data('ccl');

        if (entidad !== "" && id !== "" && campoCliente !== "") {
            var codigoCliente = $('#' + campoCliente).val();
            if (codigoCliente !== "") {
                var datos = {tabla: entidad, ID: id, CCL: codigoCliente};
                datos = JSON.stringify(datos);
                ////console.log((('Datos impresión para gsBase: ', datos);
                window.open('imprimir/' + datos, '_blank');
            }
            //Los errores deberían de controlarse en el controlador para poder llamar a la función flash() sin necesidad de
            //estar creando 'divs' para cada formulario. NOTA: solo funcionará de momento en alb-venta
            else {
                ////console.log((('No es posible imprimir, no hay un cliente asociado al documento');
                $('#alert_albventa').html("No es posible imprimir, no hay un cliente asociado al documento. <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
            }
        } else {
            ////console.log((('No es posible imprimir, debe cargar un documento en el formulario');
            $('#alert_albventa').html("No es posible imprimir, debe cargar un documento en el formulario. <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
        }

    });


    ////////////////////////////////////////////////////////////////////////////
    // evento: clic en botón enviar por email en los documentos de venta ---------------------------
    $('.email-docventas-btn').on('click', function () {
        //Recogemos los valores para la impresión del documento
        var entidad = $(this).data('entidad');
        var id = $('#id').val();
        var campoCliente = $(this).data('ccl');

        if (entidad !== "" && id !== "" && campoCliente !== "") {
            var codigoCliente = $('#' + campoCliente).val();
            var email = $('#CL_EMA').val();
            if (codigoCliente !== "") {
                if (email !== "") {
                    var datos = {tabla: entidad, ID: id, CCL: codigoCliente, EMA: email};
                    datos = JSON.stringify(datos);
                    ////console.log((('Datos envío email para gsBase: ', datos);
                    window.location.assign("email/" + datos);
                } else {
                    ////console.log((('No es posible realizar el envío del documento, el cliente no dispone de dirección de correo electrónica');
                    $('#alert_albventa').html("No es posible realizar el envío del documento, el cliente no dispone de dirección de correo electrónica. <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
                }
            }
            //Los errores deberían de controlarse en el controlador para poder llamar a la función flash() sin necesidad de
            //estar creando 'divs' para cada formulario. NOTA: solo funcionará de momento en alb-venta
            else {
                ////console.log((('No es posible realizar el envío del documento por email, no hay un cliente asociado al documento');
                $('#alert_albventa').html("No es posible realizar el envío del documento por email, no hay un cliente asociado al documento. <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
            }
        } else {
            ////console.log((('No es posible realizar el envío por email, debe cargar un documento en el formulario');
            $('#alert_albventa').html("No es posible realizar el envío por email, debe cargar un documento en el formulario. <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
        }

    });


    ////////////////////////////////////////////////////////////////////////////
    //Cálculo de Totales del formulario albarán de venta

    //evento: clic en el tab de Totales de albarán de venta
    $('#calculaTotalesAV').click(function (e) {
        calculaTotalesAV();
    });

    //evento: perder el foco de %dto general en albarán de venta
    $('#AV_DTG').on("blur", function (e) {
        calculaTotalesAV();
    });

    //evento: perder el foco de %dto pronto pago en albarán de venta
    $('#AV_DTP').on("blur", function (e) {
        calculaTotalesAV();
    });

    //evento: perder el foco de gastos financieros en albarán de venta
    $('#AV_GFIN').on("blur", function (e) {
        calculaTotalesAV();
    });

    //evento: perder el foco de coste transporte en albarán de venta
    $('#AV_CTR').on("blur", function (e) {
        calculaTotalesAV();
    });

    ////////////////////////////////////////////////////////////////////////////
    // evento clic botón facturar desde el formulario de albarán de venta
    $('.facturar-albventa-btn').on('click', function () {
        ////console.log((('@Facturar albarán de venta');
        var id = $('#id').val();
        var factura = $('#AV_FRA').val();
        ////console.log((('ID albarán a facturar es: ' + id + ' SU FACTURA: ' + factura);
        if ((id === "") || (factura !== "")) {
            ////console.log((("No es posible abrir la ventana modal dado que no es posible facturar");
        } else {
            ////console.log((("Abrimos la ventana modal para facturar el albarán");
            $("#facturase-albventa").modal('show');
            $("#id_alb").attr('value', id);
        }

    });

    ////////////////////////////////////////////////////////////////////////////
    // evento clic enlace aceptar de la ventana modal facturar albarán de venta
    $('.facturar-alb-venta').click(function (e) {
        ////console.log((('@Facturar albarán de venta desde ventana modal.');
        var id = $('#id').val();
        var fecha = $('#fecha').val();
        var num_factura = $('#num_factura').val();
        if (num_factura === "") {
            num_factura = 'auto';
        }

        if ((id !== "") && (fecha !== "")) {
            //Cerramos la ventana modal
            $("#facturase-albventa").modal("hide");

            //Quitamos las barras de la fecha porque vamos a realizar la llamada a ajax pasandolo los parámetros por url
            fecha = fecha.replace(/\//g, "");

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/facturar_alb-venta/' + id + '/' + fecha + '/' + num_factura,
                data: '_token = <?php echo csrf_token() ?>',
                success: function (data) {
                    ////console.log(((data.registro);
                    ////console.log((("TIPO: " + typeof (data.registro));
                    var tipo = typeof (data.registro);
                    if (tipo === 'object') {
                        var av_fra = data.registro['AV_FRA'];
                        $('#alert_albventa').html("Factura generada satisfactoriamente: " + av_fra + "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-success');
                        escribirDatos(data.registro, 'alb-venta');
                    } else {
                        $('#alert_albventa').html("Hubo un problema al generar la factura.Inténtelo otra vez.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
                    }

                }, error: function (textStatus, errorThrown) {
                    ////console.log(((textStatus + ' ' + errorThrown);
                }
            });

        }
    });


    ////////////////////////////////////////////////////////////////////////////
    //Cálculo de Totales del formulario facturas emitidas

    //evento: clic en el tab de Totales de facturas emitidas
    $('#calculaTotalesFE').click(function (e) {
        calculaTotalesFE();
    });

    //evento: perder el foco de retención en facturas emitidas
    $('#FE_RET').on("blur", function (e) {
        calculaTotalesFE();
    });


    ////////////////////////////////////////////////////////////////////////////
    //Cálculo de Totales del formulario facturas recibidas

    //evento: clic en el tab de Totales de facturas recibidas
    $('#calculaTotalesFR').click(function (e) {
        calculaTotalesFR();
    });

    //evento: perder el foco de retención en facturas recibidas
    $('#FR_RET').on("blur", function (e) {
        calculaTotalesFR();
    });


    ////////////////////////////////////////////////////////////////////////////
    //Cálculo de Totales del formulario pedidos clientes

    //evento: clic en el tab de Totales de pedidos clientes
    $('#calculaTotalesPD').click(function (e) {
        calculaTotalesPD();
    });

    //evento: perder el foco de %dto general en pedidos clientes
    $('#PD_DTG').on("blur", function (e) {
        calculaTotalesPD();
    });

    //evento: perder el foco de %dto pronto pago en pedidos clientes
    $('#PD_DTP').on("blur", function (e) {
        calculaTotalesPD();
    });

    //evento: perder el foco de gastos financieros en pedidos clientes
    $('#PD_GFIN').on("blur", function (e) {
        calculaTotalesPD();
    });

    //evento: perder el foco de coste transporte en pedidos clientes
    $('#PD_CTR').on("blur", function (e) {
        calculaTotalesPD();
    });


    ////////////////////////////////////////////////////////////////////////////
    //Cálculo de Totales del formulario albarán de compra

    //evento: clic en el tab de Totales de albarán de compra
    $('#calculaTotalesAC').click(function (e) {
        calculaTotalesAC();
    });

    //evento: perder el foco de %dto general en albarán de compra
    $('#AC_DTG').on("blur", function (e) {
        calculaTotalesAC();
    });

    //evento: perder el foco de %dto pronto pago en albarán de compra
    $('#AC_DTP').on("blur", function (e) {
        calculaTotalesAC();
    });

    //evento: perder el foco de gastos financieros en albarán de compra
    $('#AC_GFIN').on("blur", function (e) {
        calculaTotalesAC();
    });

    //evento: perder el foco de coste transporte en albarán de compra
    $('#AC_CTR').on("blur", function (e) {
        calculaTotalesAC();
    });

    ////////////////////////////////////////////////////////////////////////////
    // evento clic botón facturar desde el formulario de albarán de compra
    $('.facturar-albcompra-btn').on('click', function () {
        ////console.log((('@Facturar albarán de compra');
        var id = $('#id').val();
        var factura = $('#AC_FRA').val();
        ////console.log((('ID albarán a facturar es: ' + id + ' SU FACTURA: ' + factura);
        if ((id === "") || (factura !== "")) {
            ////console.log((("No es posible abrir la ventana modal dado que no es posible facturar");
        } else {
            ////console.log((("Abrimos la ventana modal para facturar el albarán");
            $("#facturasr-albcompra").modal('show');
            $("#id_alb").attr('value', id);
        }

    });

    ////////////////////////////////////////////////////////////////////////////
    // evento clic enlace aceptar de la ventana modal facturar albarán de compra
    $('.facturar-alb-compra').click(function (e) {
        ////console.log((('@Facturar albarán de compra desde ventana modal.');
        var id = $('#id').val();
        var fecha = $('#fecha').val();
        var num_factura = $('#num_factura').val();
        if (num_factura === "") {
            num_factura = 'auto';
        }
        var su_factura = $('#su_factura').val();

        if ((id !== "") && (fecha !== "") && (su_factura !== "")) {
            //Cerramos la ventana modal
            $("#facturasr-albcompra").modal("hide");

            //Quitamos las barras de la fecha porque vamos a realizar la llamada a ajax pasandolo los parámetros por url
            fecha = fecha.replace(/\//g, "");

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/facturar_alb-compra/' + id + '/' + fecha + '/' + num_factura + '/' + su_factura,
                data: '_token = <?php echo csrf_token() ?>',
                success: function (data) {
                    ////console.log(((data.registro);
                    ////console.log((("TIPO: " + typeof (data.registro));
                    var tipo = typeof (data.registro);
                    if (tipo === 'object') {
                        var ac_fra = data.registro['AC_FRA'];
                        $('#alert_albcompra').html("Factura generada satisfactoriamente:" + ac_fra + "<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-success');
                        escribirDatos(data.registro, 'alb-compra');
                    } else {
                        $('#alert_albcompra').html("Hubo un problema al generar la factura.Inténtelo otra vez.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
                    }

                }, error: function (textStatus, errorThrown) {
                    ////console.log(((textStatus + ' ' + errorThrown);
                }
            });

        }
    });


    ////////////////////////////////////////////////////////////////////////////
    // evento clic botón servir pedido de la ventana pedidos cliente
    $('.servir-pedidocl-btn').click(function (e) {
        ////console.log((('@Servir pedido cliente.');
        var id = $('#id').val();
        var estado = $('#PD_EST').val();

        if ((id !== "") && (estado !== 'S')) {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/servir_pedidos_cl/' + id,
                data: '_token = <?php echo csrf_token() ?>',
                success: function (data) {
                    ////console.log(((data.registro);
                    ////console.log((("TIPO: " + typeof (data.registro));
                    var tipo = typeof (data.registro);
                    if (tipo === 'object') {
                        $('#alert_pedidoscl').html("Albarán de venta generado satisfactoriamente.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-success');
                        escribirDatos(data.registro, 'pedidos_cl');
                    } else {
                        $('#alert_pedidoscl').html("Hubo un problema al generar el albarán de venta.Inténtelo otra vez.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
                    }

                }, error: function (textStatus, errorThrown) {
                    ////console.log(((textStatus + ' ' + errorThrown);
                }
            });

        } else if ((id !== "") && (estado === 'S')) {
            $('#alert_pedidoscl').html("El pedido ya está servido.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
        }
    });


    ////////////////////////////////////////////////////////////////////////////
    // evento clic botón recepcionar desde el formulario de pedidos proveedor
    $('.recepcionar-pedido-btn').on('click', function () {
        ////console.log((('@Recepcionar pedido proveedor');
        var id = $('#id').val();
        var estado = $('#PP_EST').val();
        if ((id !== "") && (estado !== 'S')) {
            ////console.log((("Abrimos la ventana modal para recepcionar el pedido");
            $("#albcompra-pedidospr").modal('show');
            $("#id_ped").attr('value', id);
        } else if ((id !== "") && (estado === 'S')) {
            ////console.log((("No es posible abrir la ventana modal dado que no es posible recepcionar");
            $('#alert_pedidospr').html("No es posible recepcionar. El pedido ya se ha recibido.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
        }

    });

    ////////////////////////////////////////////////////////////////////////////
    // evento clic enlace aceptar de la ventana modal recepcionar pedido proveedor
    $('.recepcionar-pedido-pr').click(function (e) {
        ////console.log((('@Recepcionar pedido proveedor desde ventana modal.');
        var id = $('#id').val();
        var su_alb = $('#su_albaran').val();

        if ((id !== "") && (su_alb !== "")) {
            //Cerramos la ventana modal
            $("#albcompra-pedidospr").modal("hide");

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/recepcionar_pedidos_pr/' + id + '/' + su_alb,
                data: '_token = <?php echo csrf_token() ?>',
                success: function (data) {
                    ////console.log(((data.registro);
                    ////console.log((("TIPO: " + typeof (data.registro));
                    var tipo = typeof (data.registro);
                    if (tipo === 'object') {
                        $('#alert_pedidospr').html("Albarán de compra generado satisfactoriamente.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-success');
                        escribirDatos(data.registro, 'pedidos_pr');
                    } else {
                        $('#alert_pedidospr').html("Hubo un problema al generar el albarán de compra.Inténtelo otra vez.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
                    }

                }, error: function (textStatus, errorThrown) {
                    ////console.log(((textStatus + ' ' + errorThrown);
                }
            });

        }
    });

    ////////////////////////////////////////////////////////////////////////////
    //Cálculo de Totales del formulario pedidos proveedor

    //evento: clic en el tab de Totales de pedidos proveedor
    $('#calculaTotalesPP').click(function (e) {
        calculaTotalesPP();
    });

    //evento: perder el foco de %dto general en pedidos proveedor
    $('#PP_DTG').on("blur", function (e) {
        calculaTotalesPP();
    });

    //evento: perder el foco de %dto pronto pago en pedidos proveedor
    $('#PP_DTP').on("blur", function (e) {
        calculaTotalesPP();
    });

    //evento: perder el foco de gastos financieros en pedidos proveedor
    $('#PP_GFIN').on("blur", function (e) {
        calculaTotalesPP();
    });

    //evento: perder el foco de coste transporte en pedidos proveedor
    $('#PP_CTR').on("blur", function (e) {
        calculaTotalesPP();
    });


    //Evento clic sobre botón añadir/eliminar fila de la tabla cobros cancelados en remesas de cobros
    $('.tttremesa').click(function () {
        calculaTotalRemesa();
    });

    //Evento clic sobre botón añadir/eliminar fila de la tabla cobros cancelados en remesas de pagos
    $('.tttremesap').click(function () {
        calculaTotalRemesaP();
    });


    ////////////////////////////////////////////////////////////////////////////
    // evento clic botón aceptar presupuesto de la ventana presupuestos cliente
    $('.aceptar-ppto-btn').click(function (e) {
        ////console.log((('@Aceptar presupuesto cliente.');
        var id = $('#id').val();
        var estado = $('#PC_EST').val();

        if ((id !== "") && (estado !== 'S')) {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/aceptar_presupuestos/' + id,
                data: '_token = <?php echo csrf_token() ?>',
                success: function (data) {
                    ////console.log(((data.registro);
                    ////console.log((("TIPO: " + typeof (data.registro));
                    var tipo = typeof (data.registro);
                    if (tipo === 'object') {
                        $('#alert_presupuestos').html("Pedido de cliente generado satisfactoriamente.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-success');
                        escribirDatos(data.registro, 'pedidos_cl');
                    } else {
                        $('#alert_presupuestos').html("Hubo un problema al generar el pedido de cliente.Inténtelo otra vez.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
                    }

                }, error: function (textStatus, errorThrown) {
                    ////console.log(((textStatus + ' ' + errorThrown);
                }
            });

        } else if ((id !== "") && (estado === 'S')) {
            $('#alert_presupuestos').html("El presupuesto ya ha sido aceptado.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
        }
    });


    ////////////////////////////////////////////////////////////////////////////
    //Evento clic sobre botón exportar SEPA XML desde el formulario remesas pagos
    $('.sepa-xml-btn').on('click', function () {
        ////console.log((('@Facturar albarán de compra');
        var id = $('#id').val();
        ////console.log((('ID remesa a exportar es: ' + id );
        if (id === "") {
            //Sería interesante mostrar un aviso por jQuery
            ////console.log((("No es posible abrir la ventana modal dado que no es posible exportar XML");
            alert("¡Atecion!, No es posible exportar el fichero, debe cargar un registro en el formulario");
        } else {
            $("#exportar-sepa-xml").modal('show');
            $("#id_transferencia").attr('value', id);
        }

    });

    ////////////////////////////////////////////////////////////////////////////
    // evento clic enlace aceptar de la ventana modal de exportar XML
    $('.exportar-sepa-xml-btn').click(function (e) {
        ////console.log((('@Exportar XML desde ventana modal.');
        var id = $('#id').val();
        var fecha_env = $('#fecha_env').val();
        var fecha_car = $('#fecha_car').val();

        if ((id !== "") && (fecha_env !== "") && (fecha_car !== "")) {
            //Cerramos la ventana modal
            $("#exportar-sepa-xml").modal("hide");

            //Quitamos las barras de la fecha porque vamos a realizar la llamada a ajax pasandolo los parámetros por url
            fecha_env = fecha_env.replace(/\//g, "");
            fecha_car = fecha_env.replace(/\//g, "");
            ////console.log(((id,fecha_env,fecha_car);
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                type: 'POST',
                url: '/exportar_sepa_xml/' + id + '/' + fecha_env + '/' + fecha_car,
                data: '_token = <?php echo csrf_token() ?>',
                success: function (data) {
                    ////console.log(((data.registro);
                    ////console.log((("TIPO: " + typeof (data.registro));
                    var tipo = typeof (data.registro);
                   if (tipo === 'object') {
                        var xt_xml = data.registro['XT_XML'];
                        descargarArchivo(generarTexto(xt_xml), 'Remesa_' + id + '.xml');

                    } else {
                        $('#alert_transferencias').html("Hubo un problema al exportar el fichero.Inténtelo otra vez.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
                    }

                }, error: function (textStatus, errorThrown) {
                    ////console.log(((JSON.stringify(textStatus) + ' ' + errorThrown);
                }
            });

        }
    });

    //EVENTOS PARA LA GESTIÓN DOCUMENTAL ///////////////////////////////////////

    //Evento que responde si hay algún cambio en el input asociado al botón de añadir archivos
    $('.documental').change(function () {
        ////console.log((('Gestion documental');
        var entidad = $(this).data('documental');
        var campo = $(this).data('campo-documental');
        var id = $('#id').val();
        //Siempre añadimos archivos de 1 en 1
        var archivo_documental = this.files[0];
        //Archivo_documental es de tipo File https://developer.mozilla.org/en-US/docs/Web/API/File
        ////console.log(((archivo_documental);
        ////console.log((('Entidad: ' + entidad);
        ////console.log((('Campo: ' + campo);
        ////console.log((('ID : ' + id);
        if (archivo_documental !== undefined && id !== "") {
            //$('#id_fecha').attr('value', new Date(Date.now()).toLocaleDateString('es-ES', {day: '2-digit', month: '2-digit', year: 'numeric'}));
			$('#id_fecha').prop('value', new Date(Date.now()).toLocaleDateString('es-ES', {day: '2-digit', month: '2-digit', year: 'numeric'}));
            //El nombre de usuario se almacena en sesión al entrar en el formulario de clientes
            //$('#id_autor').attr('value', sessionStorage.nombreUsuario);
			 $('#id_autor').prop('value', sessionStorage.nombreUsuario);
            //Recoger ruta /documental/eja/clientes
            //$('#id_path').attr('value', id + '_' + archivo_documental.name);
			$('#id_path').prop('value', id + '_' + archivo_documental.name);
        }

        // se genera un formulario virtual para subir el archivo
        var formData = new FormData();

        // se añade el archivo al formulario
        formData.append('archivo_objeto', archivo_documental);

        // se sube el archivo mediante AJAX llamando a ajaxController@subirDocumento
        // se espera como respuesta la ruta temporal del archivo que, posteriormente,
        // se moverá a su localización definitiva una vez se guarde el registro

        $.ajax({
            async: true,
            crossDomain: true,
            url: "/subir_documento",
            method: "POST",
            processData: false,
            contentType: false,
            mimeType: "multipart/form-data",
            data: formData,
            success: function (response, txtStatus, xhr) {

                ////console.log((('Respuesta:', response);
                sessionStorage.documento_origen = JSON.stringify('/storage/app/documental/tmp/'
                        + archivo_documental.name);
                sessionStorage.documento_destino = JSON.stringify('/storage/app/documental/eja/'
                        + entidad + '/' + id + '_' + archivo_documental.name);
            },
            error: function (textStatus, errorThrown) {

                ////console.log(((textStatus + ' ' + errorThrown);
            }
        });

    });

	// evento clic ver documento en la gestión documental
    $('.datagrid-ver-fichero').click(function (e) {
        ////console.log((('@Ver Fichero.');
		var entidad = $(this).attr('data-entidad');
		var nombre_archivo = $('#id_path').val();
		////console.log((('Entidad: '+entidad);
		////console.log((('Nombre Archivo: '+nombre_archivo);
		if (entidad !== "" && nombre_archivo !== ""){
			window.open('ver_documento/' + entidad + '/' + nombre_archivo, '_blank');
		}
    });

    ////////////////////////////////////////////////////////////////////////////
    //Cálculo de Totales del formulario presupuestos clientes

    //evento: clic en el tab de Totales de presupuestos clientes
    $('#calculaTotalesPC').click(function (e) {
        calculaTotalesPC();
    });

    //evento: perder el foco de %dto general en presupuestos clientes
    $('#PC_DTG').on("blur", function (e) {
        calculaTotalesPC();
    });

    //evento: perder el foco de %dto pronto pago en presupuestos clientes
    $('#PC_DTP').on("blur", function (e) {
        calculaTotalesPC();
    });

    //evento: perder el foco de gastos financieros en presupuestos clientes
    $('#PC_GFIN').on("blur", function (e) {
        calculaTotalesPC();
    });

    //evento: perder el foco de coste transporte en presupuestos clientes
    $('#PC_CTR').on("blur", function (e) {
        calculaTotalesPC();
    });

    //evento: botón Calcular Reposición de la reposición automática
    $('.calcular-rep-btn').click(function (e) {
        ////console.log((('@Calcular Reposición Automática.');
        $('#form-reposauto').attr('action', '/calcular_en_reposauto');
        $('#form-reposauto').submit();
    });


    //evento: botón Recalcular en Previsión Tesorería
    $('.recalcular-prtesoreria-btn').click(function (e) {
        ////console.log((('@Recalcular Previsión Tesorería.');
        $('#form-prtesoreria').attr('action', '/recalcular_en_prtesoreria');
        $('#form-prtesoreria').submit();
    });


    //evento: botón Prueba Contabilización Registros en Conexión Contable
    $('.test-contabilizar-conexcontable-btn').click(function (e) {
        ////console.log((('@Test Contabilizar Registros en Conexión Contable.');
        $('#form-conexcontable').attr('action', '/contabilizar_en_conexcontable/1');
        $('#form-conexcontable').submit();
    });

    //evento: botón Contabilizar Registros en Conexión Contable
    $('.contabilizar-conexcontable-btn').click(function (e) {
        ////console.log((('@Contabilizar Registros en Conexión Contable.');
        $('#form-conexcontable').attr('action', '/contabilizar_en_conexcontable/0');
        $('#form-conexcontable').submit();
    });


    //evento: botón Exportar en Conexión Contable
    $('.exportar-conexcontable-btn').click(function (e) {
        ////console.log((('@Exportar en Conexión Contable.');
        var datos = $('#EX_TXT').val();
        if (datos !== "") {
            descargarArchivo(generarTexto(datos), 'archivo.txt');
        } else {
            $('#alert_conexcontable').html("No hay datos para realizar la exportación.<button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\" aria-label=\"Cerrar\"></button>").addClass('alert-danger');
        }
    });

    //Evento: botón Calcular en Posibilidades Producción
    $('.calcular-posibilidades-btn').click(function (e) {
        ////console.log((('@Calcular posibilidades producción.');
        $('#form-posibilidades-produccion').attr('action', '/calcular_posibilidades_produccion');
        $('#form-posibilidades-produccion').submit();
    });

    //Evento: botón Calcular en Necesidades Producción
    $('.calcular-necesidades-btn').click(function (e) {
        ////console.log((('@Calcular necesidades producción.');
        $('#form-necesidades-produccion').attr('action', '/calcular_necesidades_produccion');
        $('#form-necesidades-produccion').submit();
    });

    //Evento: botón Cargar fichero en la ventana Importación de tarifas
    $('.carga-fichero-tarifas-btn').click(function (e) {
        ////console.log((('@Carga Fichero tarifas.');
        $('#form-importatarifas').attr('action', '/insertar_en_importatarifas/1');
        $('#form-importatarifas').submit();
    });

    //Evento: botón Guardar en la ventana Importación de tarifas
    $('.guardar-fichero-tarifas-btn').click(function (e) {
        ////console.log((('@Guardar Fichero tarifas.');
        $('#form-importatarifas').attr('action', '/insertar_en_importatarifas/0');
        $('#form-importatarifas').submit();
    });

    //Evento: cualquier fila de un grid que recibe el foco a través del teclado (tabulador)
    $('.tbody-grids').on('focus', '.fake-tabindex-grid', function () {
        ////console.log((('Fila grid ha recibido el foco');
        //Llamar al evento de datagrids
        $(this).parents('tr').trigger('click');
        $(this).parents('tr').addClass('highlighted-li selected');
    });

    //Evento: cualquier fila de un grid que pierde el foco a través del teclado (tabulador)
    $('.tbody-grids').on('blur', '.fake-tabindex-grid', function () {
        ////console.log((('Fila grid ha perdido el foco');
        $(this).parents('tr').removeClass('highlighted-li selected');
    });

});

////////////////////////////////////////////////////////////////////////////////
// evento: clic en exportar excel ----------------------------------------------
$('#exportar-excel').on('click', function () {

    // este valor se toma del atributo data-entidad del botón buscar
    var entidad = $('.buscar-btn').data('entidad');
    var campos_a_mostrar = $('.buscar-btn').data('campos-mostrar');
    var campos_cabecera = $('.buscar-btn').data('campos-cabecera');
    var preguntas = $('.buscar-btn').data('preguntas');

    obtenerTodosRegistros(entidad, campos_a_mostrar, crearExcel, campos_cabecera, preguntas);
});



////////////////////////////////////////////////////////////////////////////////
// evento: clic en la lupa de Incidencias Doc. ----------------------------------------------
$('#idx_busqueda_cajena').on('click', function () {
    //Leemos la entidad seleccionada
    var entidad = $('#HN_ENT').val();
    if (entidad !== "") {
        cambiaListadoEntidad(entidad);
    }

    var entidad = $(this).attr('data-entidad');
    ////console.log((("La entidad es: " + entidad);
    if (entidad !== "") {
        var campos_a_mostrar = $(this).attr('data-campos-mostrar');
        sessionStorage.campos_a_mostrar = campos_a_mostrar;

        // se guardan los campos que necesitamos en sesión para poder rellenarlos
        // sin tener que usar la función "escribirDatos"
        var campos_clave_ajena = $(this).data('campos-clave-ajena');
        sessionStorage.campos_clave_ajena = campos_clave_ajena;

        // escribimos el valor anterior en el atributo value del input hidden en
        // formulario búsqueda
        $('#entidad').attr('value', entidad);

        //MC - 23/05/2017 - Hemos tenido que crear un nuevo atributo para poder escribir distintas claves ajenas que apuntan a una misma entidad
        var entidad_e = $(this).data('entidad-e');
        if (entidad_e !== undefined) {
            ////console.log((("Entidad a escribir " + entidad_e);
            $('#entidad_e').attr('value', entidad_e);
        } else {
            ////console.log((("Entidad a escribir " + entidad);
            $('#entidad_e').attr('value', '');
        }

        // ponemos en sesión un indicador de que tratamos una clave ajena y su
        // nombre
        sessionStorage.fk = entidad;

        //var campos_cabecera = $(this).data('campos-cabecera');
        var campos_cabecera = $(this).attr('data-campos-cabecera');

        //Recogemos las preguntas de la entidad
        var preguntas = $(this).data('preguntas');

        // cargamos la lista de registros a filtrar usando ajax
        obtenerTodosRegistros(entidad, campos_a_mostrar, crearListaFiltrada, campos_cabecera, preguntas);
    }
});




/***EVENTOS DE TECLADO***/
//EVENTOS CRUD + EVENTOS ESPECIALES (Facturar, Servir Pedido, etc.)
$(document).on('keydown', function (e) {
    entidad = sessionStorage.entidad;

    //Buscar
    if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'b')) {
        $('#teclado-buscar').click();
    }
    //Nuevo
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'n')) {
        $('#teclado-nuevo').click();
    }
    //Guardar
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'g')) {
        $('#teclado-guardar').click();
    }
    //Borrar - POR HACER, NO FUNCIONA (ES UN ENLACE) - Cambiar texto por 'Eliminar' cuando esté operativo
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'e')) {
        $('#teclado-borrar').trigger('click');
    }

    //Volver - POR HACER, IGUAL QUE BORRAR
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'v')) {
        $('#teclado-volver').trigger('click');
    }




    //Impresión cualquier documento de venta
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'i')) {
        $('#teclado-imprimir').trigger('click');
    }

    //Recepcionar Pedido
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'r')) {
        $('#teclado-recepcionar-pedido').trigger('click');
    }

    //Facturar (albcompra o albventa)
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'f')) {
        if(entidad == 'importatarifas'){
            $('#teclado-cargar-fichero').trigger('click');
        }
        else if(entidad == 'alb-venta' || entidad == 'alb-compra'){
            $('#teclado-facturar').trigger('click');
        }

    }

    //Aceptar presupuesto
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'a')) {
        $('#teclado-aceptar-ppto').trigger('click');
    }

    //Servir pedido cliente
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 's')) {
        $('#teclado-servir-pedidocl').trigger('click');
    }

    //Recalcular de Previsión Tesorería
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'l')) {
        $('#teclado-recalcular-prtesoreria').trigger('click');
    }

    //Contabilizar Registros en Conexión Contable
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'c')) {
        if (entidad == 'importatarifas') {
            $('#fich').trigger('click');
        } else if (entidad == 'conexcontable'){
            $('#teclado-contabilizar-reg').trigger('click');
        } else if (entidad == 'clientes' || entidad == 'proveedores' || entidad == 'articulos'){
            $('#archivo-doc').trigger('click');
        }

    }

    //Prueba Contabilizar Registros en Conexión Contable
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'p')) {
        if (entidad == 'pagos') {
            $('#teclado-prevision-pagos').trigger('click');
        } else if (entidad == 'conexcontable'){
            $('#teclado-prueba-contabilizar-reg').trigger('click');
        }

    }

    //Exportar en Conexión Contable y en SEPA XML
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'x')) {
        if (entidad == 'conexcontable') {
            $('#teclado-exportar').trigger('click');
        } else if (entidad == 'transferencias'){
            $('#teclado-sepa-xml').trigger('click');
        }
    }


    //Enviar documentos por email
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (String.fromCharCode(e.which).toLowerCase() === 'm')) {
        if (entidad == 'cobros') {
            $('#teclado-morosidad').trigger('click');
        } else if (entidad == 'presupuestos' || entidad == 'pedidos_cl' || entidad == 'alb-venta' || entidad == 'facturas-e'){

            $('#teclado-email').trigger('click');
        }

    }

    //Botón '+' de los grids (tablas)
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (e.which === 171)) {
        $('.datagrid-add').trigger('click');
    }

    //Botón '+' de los grids (tablas)
    else if ((e.metaKey || e.ctrlKey) && (e.metaKey || e.altKey) && (e.which === 173)) {
        $('.datagrid-rem').trigger('click');
    }

});
