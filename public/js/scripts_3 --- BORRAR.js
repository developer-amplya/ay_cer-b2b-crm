$(document).ready(function () {

    // evento: clic en la pestaña de relacionados ******************************
    // hardcodeado
    $('#grupos-usuarios').click(function (e) {

        var relacion = $('#tGrupoNombre').attr('value');// hardcodeado
        console.log(relacion);
        // cargamos la lista de registros a mostrar usando ajax
        obtenerRegistrosRelacionados(relacion);
    });

    // evento: clic en el botón de ver/editar registro *************************
    $('#usuarios-relacionados').on('click', 'button', function (e) {

        var registros = JSON.parse(sessionStorage.registros_entidad_relacionada);
        var id = $(this).data('id');
        var result = extraerRegistro(registros, id);
        sessionStorage.ver_registro = JSON.stringify(result);
        window.location.assign("/grupos/ver_usuario");


    });
    
    //evento: click en pestaña de permisos *************************************
    $('#grupos-permisos').click(function (e) {
        var grupo = $('#tGrupoNombre').attr('value');
        var relacion = 'r_gruposNivelTabla';
        console.log(relacion);
        var regs = obtenerRegistrosId(relacion, grupo);
        console.log(regs);
        
        /*var relacion = $('#tGrupoNombre').attr('value');
        // cargamos la lista de registros a mostrar usando ajax
        obtenerRegistrosRelacionados(relacion);
        var result = '<li>Item 1</li>';
        $('#lista-lectura').hmtl(result);*/
        
    });

    // evento: clic en el botón de ver/editar registro *************************
    $('#usuarios-relacionados').on('click', 'button', function (e) {

        var registros = JSON.parse(sessionStorage.registros_entidad_relacionada);
        var id = $(this).data('id');
        var result = extraerRegistro(registros, id);
        sessionStorage.ver_registro = JSON.stringify(result);
        window.location.assign("/grupos/ver_usuario");


    });

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name obtenerRegistrosRelacionados
     * @returns {undefined}
     */
    function obtenerRegistrosRelacionados(relacion) {

        // aquí 'relación' es el valor del campoRelacion

        var tablaRelacionada = 'usuarios'; // hardcodeado
        var campoRelacion = 'tGrupo'; // hardcodeado

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'POST',
            url: '/obtener_relacionados/' + tablaRelacionada + '/' + campoRelacion + '/' + relacion,
            data: '_token = <?php echo csrf_token() ?>',
            success: function (data) {

                // guardamos los registros en sessionStorage
                sessionStorage.registros_entidad_relacionada = JSON.stringify(data.registros);

                // llamada a la función que crea la lista
                crearListaRelacionados(data.registros);

            }, error: function () {
                console.log("error en la respuesta de ajax");
            }
        });
    }
    

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name crearListaRelacionados
     * @param {object} registros 
     * @param {string} campos_a_mostrar 
     * @returns {undefined}
     */
    function crearListaRelacionados(registros) {

        var html = '';
        var campos_a_mostrar = ['usuarioAlias'];  // hardcodeado

        for (i = 0; i < registros.length; i++) {

            html += '<tr class="registro">';

            for (j = 0; j < campos_a_mostrar.length; j++) {

                var campo = 'registros[' + i + '].' + campos_a_mostrar[j];
                html += '<td class="' + campos_a_mostrar[j] + '"> ' + eval(campo) + '</td>';
                html += '<td><button class="in-form-btn" data-id="' + registros[i].id + '"><i class="glyphicon glyphicon-eye-open ver"></i></button></td>';
            }
            html += '</tr>';
        }

        // escribimos la lista en el DOM
        $('#usuarios-relacionados tbody.list').html(html);

        // llamamos a la clase que filtrará la lista
        //filtrarLista(campos_a_mostrar);
    }

    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name extraerRegistro
     * @description Extrae un registro determinado de una lista de objetos dado
     * un identificador
     * @param {object} registros
     * @param {number} id 
     * @returns {object} 
     */
    function extraerRegistro(registros, id) {

        var lookup = {};

        for (var i = 0, len = registros.length; i < len; i++) {
            lookup[registros[i].id] = registros[i];
        }

        return lookup[id];
    }
    
    
        
    /**
     * +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
     * @name obtenerRegistrosId
     * @returns {undefined}
     */
    function obtenerRegistrosId(entidad, id) {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $.ajax({
            type: 'POST',
            url: '/obtener_registros/' + entidad + '/' + 'where' + '/'+id,
            data: '_token = <?php echo csrf_token() ?>',
            success: function (data) {
                sessionStorage.registro_activo = JSON.stringify(data.registro);
                console.log(data.registro);
                //Escribir datos en las dos listas
                //escribirListas(data.registro, entidad);
            }, error: function () {
                console.log("error en la respuesta de ajax");
            }
        });
    }

    /**************************************************************************/

    var options_a = {
        valueNames: ['ipBloqueada', 'motivo', 'created_at'],
        page: 2,
        plugins: [
            ListPagination({})
        ]
    };
    var listaBusqueda2 = new List('ips-list', options_a);

    var options_b = {
        valueNames: ['usuario', 'created_at'],
        page: 2,
        plugins: [
            ListPagination({})
        ]
    };

    var listaBusqueda2 = new List('accesos-list', options_b);

    var options_c = {
        valueNames: ['usuario', 'tabla', 'created_at'],
        page: 2,
        plugins: [
            ListPagination({})
        ]
    };

    var listaBusqueda2 = new List('auditoria-list', options_c);

    /**************************************************************************/


});

