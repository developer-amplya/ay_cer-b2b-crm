<!-- Modal -->
<div id="formulario-busqueda" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <style>
            #loading-spinner {
                border: 16px solid #fff7ed;
                border-top: 16px solid #ea580c;
                border-radius: 50%;
                width: 120px;
                height: 120px;
                animation: spin 1s linear infinite;
                position: absolute;
                top: 35%;
                left: 39%;
                transform: translate(-50%, -50%);
            }

            @keyframes spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        </style>
        <!-- Modal content-->
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h2 class="modal-title" id="titulo_busqueda">Búsqueda</h2>
            </div>

            <div class="modal-body">

                <div id="buscador">
                    <div class="form-group has-feedback">
                        <input aria-labelledby="buscador" class="search form-control" placeholder="Introducir aquí el término a buscar" />
                        <input type="hidden" id="entidad" value="">
                        <!-- MC - 23/05/2017 - Nuevo campo para poder escribir distintas claves ajenas que apuntan a una misma entidad -->
                        <input type="hidden" id="entidad_e" value="">
                        <i class="glyphicon glyphicon-search form-control-feedback"></i>
                    </div>
                    <br>
                    <p id="add-filter" class="btn btn-custom btn-custom-red" style="float: none"><i class="glyphicon glyphicon-filter"></i> Añadir filtro</p>
                    <br>
                    <div class="destacado" id="filtro"></div>
                    <input type="hidden" id="valor_filtro" value="">
                    <div id="loading-spinner"></div>
                    <div id="datos-filtro"></div>
                    <table class="tabla_busqueda">
                        <!-- IMPORTANT, class="list" have to be at tbody -->
                        <thead class="list-header"></thead>
                        <tbody class="list"></tbody>
                    </table>
                    <ul class="pagination"></ul>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-custom btn-custom-blue" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Cerrar</button>
                <button type="button" class="btn btn-custom btn-custom-blue" id="exportar-excel"><i class="glyphicon glyphicon-file"></i> Exportar Excel</button>
            </div>
        </div>

    </div>
</div>

<script>
    $(document).ready(function () {

        // Cambia el color de fondo del TR al poner el foco en un enlace de la
        // línea, previamete retira el color de cualquier otra línea
        $('.list').on('blur', '.fake-tabindex', function () {
            $(this).parents('tr').removeClass('highlighted-li');
        });
        $('.list').on('focus', '.fake-tabindex', function () {
            $(this).parents('tr').addClass('highlighted-li');
        });
    });
</script>
<script>
    function eliminarFiltro(boton) {
        console.log('eliminar_filtro',boton);
        // Obtener el valor del botón (el filtro a eliminar)
        const filtroAEliminar = boton.id.trim(); // Eliminamos espacios en blanco
        const valorFiltroInput = document.getElementById('valor_filtro').value;
        const filtros = valorFiltroInput.split(',');
        const nuevosFiltros = filtros.filter(filtro => !filtro.includes(filtroAEliminar));
        document.getElementById('valor_filtro').value = nuevosFiltros.join(',');
        boton.style.display = 'none';
        var entidad = $('#entidad').val();
        var campos_a_mostrar = campos_a_mostrar_new;
        var campos_cabecera = campos_cabecera_new;
        $('#entidad').attr('value', entidad);
        var preguntas = $("#valor_filtro").val();
        console.log('preguntas',preguntas);
        var orden = '';
        obtenerTodosRegistros(entidad, campos_a_mostrar, crearListaFiltrada, campos_cabecera, preguntas, orden);
    }
</script>
<script>
    $(document).ready(function() {
        console.log('añadir filtros');
        // Estos filtros deberian llegar por parametros
        //var filtros = [
        //    { id: 1, name: "Pais" },
        //    { id: 2, name: "Forma de Pago" }
        //];

        // Creo una lista con tantos filtros tenga
        function createFilterList(filters) {
            // Obtener el valor del campo oculto
            var valorFiltro = $("#valor_filtro").val();
            console.log('crea valorFiltro',valorFiltro);
            // Parsear el valor (ajusta este parse según tu formato específico)
            var filtros_old = valorFiltro.split(",");
            var filtrosObj = {};
            filtros_old.forEach(function(filtro) {
                var partes = filtro.split("|");
                filtrosObj[partes[0]] = partes[2];
            });
            console.log('crea filtros',filtros);
            console.log('crea filtros_old',filtros_old);
            console.log('crea filtrosObj',filtrosObj);
            console.log('campos_filtrar',sessionStorage.campos_filtrar);
            console.log('campos_filtrar_nombre',sessionStorage.campos_filtrar_nombre);
            $("#filterList").empty(); // borro los elementos
            $.each(filtros, function(index, filter) {
                var esCampoFecha = (filter.id === 'FC_FPA' || /fecha/i.test(filter.name));
                if (esCampoFecha) {
                    $("#filterList").append(`
                                        <div class="form-group">
                                          <label for="filter-${filter.id}">${filter.name}</label>
                                          <div class="input-group calendario-filtro">
                                            <input type="text" class="form-control filtro-fecha" id="filter-${filter.id}" data-filter-id="${filter.id}" data-filter-name="${filter.name}" placeholder="dd/mm/aaaa" autocomplete="off" value="${filtrosObj[filter.id] || ''}">
                                            <span class="input-group-addon btn-abrir-calendario" style="cursor: pointer;" title="Seleccionar fecha">
                                              <i class="glyphicon glyphicon-calendar"></i>
                                            </span>
                                          </div>
                                        </div>
                                      `);
                } else {
                    $("#filterList").append(`
                                        <div class="form-group">
                                          <label for="filter-${filter.id}">${filter.name}</label>
                                          <input type="text" class="form-control" id="filter-${filter.id}" data-filter-id="${filter.id}" data-filter-name="${filter.name}" placeholder="Ingresa el valor del filtro" value="${filtrosObj[filter.id] || ''}">
                                        </div>
                                      `);
                }
            });

            $("#filterList .filtro-fecha").datepicker({
                format: "dd/mm/yyyy",
                weekStart: 1,
                todayBtn: "linked",
                clearBtn: true,
                autoclose: true,
                todayHighlight: true,
                orientation: "auto",
                container: "#filterModal",
                zIndexOffset: 100
            });

            $("#filterList .btn-abrir-calendario").on("click", function() {
                $(this).siblings("input.filtro-fecha").datepicker("show").focus();
            });
        }

        // este es el evento al pulsar sobre Añadir Filtro
        $("#add-filter").click(function() {
            $("#filterModal").find(".filtro-fecha").each(function() {
                if ($(this).data("datepicker")) {
                    $(this).datepicker("destroy");
                }
            });
            $("#filterModal").remove();

            // Lo creamos Dinamicamente
            var modalContent = '<div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModalLabel" aria-hidden="true" style="z-index: 1060;">';
            modalContent += '<div class="modal-dialog" role="document">';
            modalContent += '<div class="modal-content">';
            modalContent += '<div class="modal-header">';
            modalContent += '<h5 class="modal-title" id="filterModalLabel">Selecciona Filtros</h5>';
            modalContent += '<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>';
            modalContent += '</div>';
            modalContent += '<div class="modal-body">';
            modalContent += '<div id="filterList"></div>';
            modalContent += '</div>';
            modalContent += '<div class="modal-footer">';
            modalContent += '<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>';
            modalContent += '<button type="button" class="btn btn-primary" id="applyFilter">Aplicar</button>';
            modalContent += '</div>';
            modalContent += '</div>';
            modalContent += '</div>';
            modalContent += '</div>';

            // Lo añado al contenido de la pagina
            $("body").append(modalContent);

            createFilterList(filtros); // LLamo a la función que los crea.

            $("#filterModal").on("hide.bs.modal", function() {
                $("#filterModal .filtro-fecha").datepicker("hide");
            });

            // lo muestro modal
             $("#filterModal").modal("show");

            // Aqui tengo que desarrollar la logica que aplica los filtros.
            $("#applyFilter").click(function() {
                var selectedFilters = {};
                var pregunta_add =[];
                var pregunta_string="";
                $("#filterList input").each(function() {
                    var filterId = $(this).data("filter-id");
                    var filterName = $(this).data("filter-name");
                    var filterValue = $(this).val();
                    console.log("Campos Nuevos:",filterId,filterName,filterValue)
                    if (filterValue) {
                        selectedFilters[filterId] = filterValue;
                        pregunta_add.push(filterId+'|=|'+filterValue);
                        pregunta_string=pregunta_string+"<button onclick='eliminarFiltro(this)' class='btn-custom-white' id='"+filterId+'|=|'+filterValue+"'><span class='custom-close'>&times;</span> " + filterName+'->'+filterValue + "</button>";
                    }
                });
                console.log("preguntas=",pregunta_add);
                sessionStorage.removeItem('fk');
                var entidad = $('#entidad').val();
                var campos_a_mostrar = campos_a_mostrar_new;
                var campos_cabecera = campos_cabecera_new;
                $('#entidad').attr('value', entidad);
                var preguntas = pregunta_add;
                var orden = '';
                var id = $(this).data('id-registro');
                console.log(entidad,campos_a_mostrar,campos_cabecera,preguntas,orden,id);
                let divFiltro = document.getElementById("filtro");
                // Cambiar el contenido y el estilo
                divFiltro.style.display = "";
                divFiltro.innerHTML = "Filtros: "+ pregunta_string;
                divFiltro.style.color = "Black";
                divFiltro.style.textAlign = "left";
                divFiltro.style.margin ="7px 50px";
                var valorFiltro = document.getElementById('valor_filtro');
                valorFiltro.value = preguntas;
                if (preguntas.length === 0) {
                    preguntas = "";
                    divFiltro.style.display = "none";
                    };
                // Agregar una nueva clase
                divFiltro.classList.add("destacado");

                obtenerTodosRegistros(entidad, campos_a_mostrar, crearListaFiltrada, campos_cabecera, preguntas, orden);
                $('#loading-spinner').hide();
                $("#filterModal").modal("hide");
            });
        });
    });
</script>
<?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/layouts/formulario_busqueda.blade.php ENDPATH**/ ?>