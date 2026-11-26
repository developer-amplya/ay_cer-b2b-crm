<!-- Modal de Búsqueda General y Claves Ajenas -->
<div id="formulario-busqueda" class="modal fade" role="dialog" tabindex="-1">
    <div class="modal-dialog modal-busqueda-dialog">
        <style>
            /* Adaptabilidad y diseño responsive de la ventana modal */
            #formulario-busqueda .modal-dialog {
                width: 95vw !important;
                max-width: 1280px !important;
                margin: 20px auto !important;
            }
            @media (max-width: 768px) {
                #formulario-busqueda .modal-dialog {
                    width: 98vw !important;
                    margin: 8px auto !important;
                }
            }

            #formulario-busqueda .modal-content {
                border-radius: 10px;
                box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
                border: 1px solid #cbd5e1;
                border-top: 3px solid #ea580c;
                overflow: hidden;
                background: #ffffff;
            }

            #formulario-busqueda .modal-header {
                background: linear-gradient(135deg, #1c1917 0%, #292524 60%, #431407 100%);
                color: #ffffff;
                padding: 13px 20px;
                border-bottom: 2px solid #ea580c;
            }

            #formulario-busqueda .modal-title {
                color: #ffffff;
                font-size: 16px;
                font-weight: 700;
                margin: 0;
                display: flex;
                align-items: center;
                gap: 8px;
            }

            #formulario-busqueda .modal-header .close {
                color: #ffffff;
                opacity: 0.85;
                font-size: 26px;
                margin-top: -2px;
                text-shadow: none;
            }
            #formulario-busqueda .modal-header .close:hover {
                opacity: 1;
            }

            #formulario-busqueda .modal-body {
                padding: 16px 20px 10px 20px;
                background: #faf8f6;
            }

            /* Barra de herramientas de búsqueda */
            .busqueda-toolbar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-bottom: 12px;
            }

            .busqueda-input-wrap {
                flex: 1 1 320px;
                position: relative;
            }

            .busqueda-input-wrap .search {
                width: 100% !important;
                height: 38px;
                padding-left: 36px;
                padding-right: 32px;
                border-radius: 6px;
                border: 1px solid #cbd5e1;
                font-size: 13.5px;
                background: #ffffff;
                color: #1e293b;
                box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.04);
            }
            .busqueda-input-wrap .search:focus {
                border-color: #ea580c;
                outline: none;
                box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.18);
            }

            .busqueda-input-wrap .search-icon {
                position: absolute;
                left: 12px;
                top: 11px;
                color: #ea580c;
                font-size: 14px;
                pointer-events: none;
            }

            .busqueda-input-wrap .btn-clear-search {
                position: absolute;
                right: 10px;
                top: 10px;
                color: #94a3b8;
                cursor: pointer;
                display: none;
                font-size: 16px;
            }
            .busqueda-input-wrap .btn-clear-search:hover {
                color: #ef4444;
            }

            .busqueda-tools-right {
                display: flex;
                align-items: center;
                gap: 10px;
                flex-wrap: wrap;
            }

            .busqueda-rpp-label {
                margin: 0;
                font-size: 12px;
                font-weight: 600;
                color: #475569;
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .busqueda-rpp-select {
                height: 36px;
                border-radius: 6px;
                border: 1px solid #cbd5e1;
                padding: 4px 8px;
                font-size: 12.5px;
                background: #ffffff;
                color: #1e293b;
            }
            .busqueda-rpp-select:focus {
                border-color: #ea580c;
                outline: none;
            }

            /* Contenedor de tabla con scroll horizontal/vertical responsive y cabecera pegajosa */
            .tabla-busqueda-container {
                width: 100%;
                overflow-x: auto;
                overflow-y: auto;
                max-height: calc(75vh - 175px);
                min-height: 270px;
                background: #ffffff;
                border: 1px solid #fed7aa;
                border-radius: 6px;
                position: relative;
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            }

            .tabla_busqueda {
                width: 100% !important;
                margin: 0 !important;
                border-collapse: separate;
                border-spacing: 0;
            }

            .tabla_busqueda thead th {
                position: sticky;
                top: 0;
                z-index: 10;
                background: #c2410c !important;
                color: #ffffff !important;
                font-size: 12.5px;
                font-weight: 700;
                padding: 9px 12px;
                border-bottom: 2px solid #9a3412;
                white-space: nowrap;
                user-select: none;
            }

            .tabla_busqueda thead th.sort:hover {
                background: #ea580c !important;
            }

            .tabla_busqueda tbody td {
                padding: 7px 12px;
                font-size: 13px;
                border-bottom: 1px solid #ffedd5;
                white-space: nowrap;
                max-width: 360px;
                overflow: hidden;
                text-overflow: ellipsis;
                vertical-align: middle;
            }

            .tabla_busqueda tbody tr:hover td {
                background-color: #fff7ed !important;
                cursor: pointer;
            }

            .tabla_busqueda tbody tr.highlighted-li td {
                background-color: #ffedd5 !important;
            }

            /* Pie de búsqueda: resumen y paginación */
            .busqueda-footer-bar {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin-top: 10px;
                padding-top: 6px;
            }

            .busqueda-info-txt {
                font-size: 12.5px;
                color: #475569;
                font-weight: 500;
            }

            .pagination-custom {
                display: flex;
                align-items: center;
                gap: 3px;
                margin: 0;
                padding: 0;
                list-style: none;
            }

            .pagination-custom li a,
            .pagination-custom li span {
                display: inline-block;
                padding: 5px 9px;
                font-size: 12px;
                font-weight: 600;
                border: 1px solid #cbd5e1;
                border-radius: 4px;
                color: #334155;
                background: #ffffff;
                text-decoration: none;
                cursor: pointer;
                transition: all 0.12s ease;
            }

            .pagination-custom li a:hover {
                background: #fff7ed;
                border-color: #fed7aa;
                color: #ea580c;
            }

            .pagination-custom li.active span {
                background: #ea580c;
                color: #ffffff;
                border-color: #ea580c;
            }

            .pagination-custom li.disabled span,
            .pagination-custom li.disabled a {
                color: #94a3b8;
                background: #f8fafc;
                border-color: #e2e8f0;
                cursor: not-allowed;
            }

            /* Overlay de carga elegante */
            #loading-spinner-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(255, 255, 255, 0.88);
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                z-index: 100;
            }

            .busqueda-spinner-circle {
                border: 4px solid #fed7aa;
                border-top: 4px solid #ea580c;
                border-radius: 50%;
                width: 44px;
                height: 44px;
                animation: spin-search 0.75s linear infinite;
                margin-bottom: 8px;
            }

            @keyframes spin-search {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .badge-total-busqueda {
                background: #ea580c;
                color: #ffffff;
                font-size: 11.5px;
                font-weight: 600;
                padding: 3px 8px;
                border-radius: 12px;
            }
        </style>

        <!-- Modal content-->
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" title="Cerrar ventana de búsqueda">&times;</button>
                <h4 class="modal-title" id="titulo_busqueda">
                    <i class="glyphicon glyphicon-search" style="color: #fb923c;"></i>
                    <span id="txt_titulo_busqueda">Búsqueda de Registros</span>
                    <span id="badge-contador-busqueda" class="badge-total-busqueda" style="display: none;"></span>
                </h4>
            </div>

            <div class="modal-body">

                <div id="buscador">
                    <!-- Barra de herramientas superior -->
                    <div class="busqueda-toolbar">
                        <div class="busqueda-input-wrap">
                            <i class="glyphicon glyphicon-search search-icon"></i>
                            <input aria-labelledby="buscador" class="search form-control" placeholder="Término a buscar (código, nombre, texto...)" autocomplete="off" />
                            <span class="glyphicon glyphicon-remove-circle btn-clear-search" title="Limpiar búsqueda"></span>
                            <input type="hidden" id="entidad" value="">
                            <input type="hidden" id="entidad_e" value="">
                        </div>

                        <div class="busqueda-tools-right">
                            <label class="busqueda-rpp-label">
                                <span>Mostrar:</span>
                                <select id="busqueda-por-pagina" class="busqueda-rpp-select" title="Cantidad de registros por página">
                                    <option value="15">15 por pág.</option>
                                    <option value="25" selected>25 por pág.</option>
                                    <option value="50">50 por pág.</option>
                                    <option value="100">100 por pág.</option>
                                </select>
                            </label>

                            <button type="button" id="add-filter" class="btn btn-custom btn-custom-red" style="float: none; margin: 0; padding: 7px 12px; font-size: 12.5px;">
                                <i class="glyphicon glyphicon-filter"></i> Añadir filtro
                            </button>
                        </div>
                    </div>

                    <!-- Filtros activos -->
                    <div class="destacado" id="filtro" style="display:none; margin: 0 0 10px 0; padding: 6px 12px; background: #fff7ed; border-radius: 6px; border: 1px solid #fed7aa; color: #9a3412;"></div>
                    <input type="hidden" id="valor_filtro" value="">
                    <div id="datos-filtro" style="display:none;"></div>

                    <!-- Contenedor scrollable y responsive de la tabla -->
                    <div class="tabla-busqueda-container">
                        <!-- Spinner elegante de carga -->
                        <div id="loading-spinner" style="display:none;">
                            <div id="loading-spinner-overlay">
                                <div class="busqueda-spinner-circle"></div>
                                <span style="font-size: 13px; font-weight: 600; color: #7c2d12;">Consultando registros...</span>
                            </div>
                        </div>

                        <table class="table table-hover tabla_busqueda">
                            <thead class="list-header"></thead>
                            <tbody class="list"></tbody>
                        </table>
                    </div>

                    <!-- Barra inferior con resumen y paginación inteligente -->
                    <div class="busqueda-footer-bar">
                        <div id="busqueda-info" class="busqueda-info-txt">
                            Sin registros que mostrar
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <ul class="pagination pagination-custom" id="busqueda-paginacion"></ul>
                            <div id="busqueda-jump-wrap" style="display: none; align-items: center; gap: 4px; font-size: 12px; color: #475569;">
                                <span>Ir a pág:</span>
                                <input type="number" id="jump-page-input" min="1" style="width: 52px; height: 28px; text-align: center; border: 1px solid #cbd5e1; border-radius: 4px; padding: 2px;">
                                <button type="button" id="btn-jump-page" class="btn btn-default btn-xs" style="height: 28px; padding: 0 8px;">Ir</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer" style="background: #faf8f6; border-top: 1px solid #fed7aa; padding: 10px 20px;">
                <button type="button" class="btn btn-custom btn-custom-blue" id="exportar-excel" style="margin-left: 8px;">
                    <i class="glyphicon glyphicon-file"></i> Exportar Excel
                </button>
                <button type="button" class="btn btn-default" data-dismiss="modal">
                    <i class="glyphicon glyphicon-remove"></i> Cerrar
                </button>
            </div>
        </div>

    </div>
</div>

<script>
    $(document).ready(function () {
        // Enfoque visual al navegar por la lista
        $('.list').on('blur', '.fake-tabindex', function () {
            $(this).parents('tr').removeClass('highlighted-li');
        });
        $('.list').on('focus', '.fake-tabindex', function () {
            $(this).parents('tr').addClass('highlighted-li');
        });

        // Búsqueda en tiempo real con debounce
        var timerBusqueda = null;
        $('#buscador').on('input', '.search', function () {
            var val = $(this).val();
            clearTimeout(timerBusqueda);
            timerBusqueda = setTimeout(function () {
                if (window.BusquedaEngine && window.BusquedaEngine.buscar) {
                    window.BusquedaEngine.buscar(val);
                }
            }, 100);
        });

        // Botón de limpiar búsqueda
        $('#buscador').on('click', '.btn-clear-search', function () {
            $('.search').val('');
            if (window.BusquedaEngine && window.BusquedaEngine.buscar) {
                window.BusquedaEngine.buscar('');
            }
            $('.search').focus();
        });

        // Clic en paginación
        $('#buscador').on('click', '#busqueda-paginacion a[data-page]', function (e) {
            e.preventDefault();
            var p = $(this).data('page');
            if (window.BusquedaEngine && window.BusquedaEngine.irAPagina) {
                window.BusquedaEngine.irAPagina(p);
            }
        });

        // Selector de registros por página
        $('#busqueda-por-pagina').on('change', function () {
            var rpp = parseInt($(this).val(), 10);
            if (window.BusquedaEngine) {
                window.BusquedaEngine.porPagina = rpp;
                window.BusquedaEngine.pagina = 1;
                window.BusquedaEngine.renderPagina();
            }
        });

        // Ordenación de columnas
        $('thead.list-header').on('click', 'th.sort', function () {
            var col = $(this).data('sort');
            if (window.BusquedaEngine && window.BusquedaEngine.ordenar) {
                window.BusquedaEngine.ordenar(col);
            }
        });

        // Salto rápido a número de página
        $('#btn-jump-page').on('click', function () {
            var p = $('#jump-page-input').val();
            if (window.BusquedaEngine && window.BusquedaEngine.irAPagina) {
                window.BusquedaEngine.irAPagina(p);
            }
        });
        $('#jump-page-input').on('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $('#btn-jump-page').click();
            }
        });

        // Auto-enfoque y actualización de título al abrir la ventana modal
        $('#formulario-busqueda').on('shown.bs.modal', function () {
            var entidad = $('#entidad').val() || '';
            if (entidad) {
                var entidadCap = entidad.charAt(0).toUpperCase() + entidad.slice(1);
                $('#txt_titulo_busqueda').text('Búsqueda: ' + entidadCap);
            } else {
                $('#txt_titulo_busqueda').text('Búsqueda de Registros');
            }
            $('.search').focus();
        });
    });
</script>

<script>
    function eliminarFiltro(boton) {
        const filtroAEliminar = boton.id.trim();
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
        var orden = '';
        obtenerTodosRegistros(entidad, campos_a_mostrar, crearListaFiltrada, campos_cabecera, preguntas, orden);
    }
</script>

<script>
    $(document).ready(function() {
        function createFilterList(filters) {
            var valorFiltro = $("#valor_filtro").val();
            var filtros_old = valorFiltro.split(",");
            var filtrosObj = {};
            filtros_old.forEach(function(filtro) {
                var partes = filtro.split("|");
                filtrosObj[partes[0]] = partes[2];
            });

            $("#filterList").empty();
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

        $("#add-filter").click(function() {
            $("#filterModal").find(".filtro-fecha").each(function() {
                if ($(this).data("datepicker")) {
                    $(this).datepicker("destroy");
                }
            });
            $("#filterModal").remove();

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

            $("body").append(modalContent);

            createFilterList(filtros);

            $("#filterModal").on("hide.bs.modal", function() {
                $("#filterModal .filtro-fecha").datepicker("hide");
            });

            $("#filterModal").modal("show");

            $("#applyFilter").click(function() {
                var selectedFilters = {};
                var pregunta_add = [];
                var pregunta_string = "";
                $("#filterList input").each(function() {
                    var filterId = $(this).data("filter-id");
                    var filterName = $(this).data("filter-name");
                    var filterValue = $(this).val();
                    if (filterValue) {
                        selectedFilters[filterId] = filterValue;
                        pregunta_add.push(filterId + '|=|' + filterValue);
                        pregunta_string += "<button onclick='eliminarFiltro(this)' class='btn-custom-white' id='" + filterId + '|=|' + filterValue + "' style='margin: 2px 4px;'><span class='custom-close'>&times;</span> " + filterName + '->' + filterValue + "</button>";
                    }
                });

                sessionStorage.removeItem('fk');
                var entidad = $('#entidad').val();
                var campos_a_mostrar = campos_a_mostrar_new;
                var campos_cabecera = campos_cabecera_new;
                $('#entidad').attr('value', entidad);
                var preguntas = pregunta_add;
                var orden = '';

                let divFiltro = document.getElementById("filtro");
                divFiltro.style.display = "";
                divFiltro.innerHTML = "<strong>Filtros activos:</strong> " + pregunta_string;
                divFiltro.style.color = "#0f172a";
                divFiltro.style.textAlign = "left";

                var valorFiltro = document.getElementById('valor_filtro');
                valorFiltro.value = preguntas;
                if (preguntas.length === 0) {
                    preguntas = "";
                    divFiltro.style.display = "none";
                }
                divFiltro.classList.add("destacado");

                obtenerTodosRegistros(entidad, campos_a_mostrar, crearListaFiltrada, campos_cabecera, preguntas, orden);
                $('#loading-spinner').hide();
                $("#filterModal").modal("hide");
            });
        });
    });
</script>
