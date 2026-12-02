{{-- Modal integrado: Vista en Árbol del Estudio de Obra (dl-arbol-ppto) --}}
<div id="modal-arbol-ppto" class="modal fade" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-arbol-dialog">
        <div class="modal-content">
            <div class="modal-header arbol-header">
                <button type="button" class="close" id="arbol-btn-cerrar-x" aria-label="Cerrar">&times;</button>
                <div class="arbol-title-wrap">
                    <h4 class="modal-title">
                        <i class="glyphicon glyphicon-tree-conifer"></i>
                        Vista en Árbol del Estudio de Obra — <span id="arbol-titulo-estudio">Opción A</span>
                    </h4>
                    <span id="arbol-badge-noimp" class="label label-info" style="display:none; background:#0891b2;">
                        Contiene partidas No Imprimibles (resaltadas)
                    </span>
                </div>
            </div>

            <div class="modal-body arbol-body">
                <div class="row arbol-split">
                    {{-- PANEL IZQUIERDO: Árbol jerárquico y Totales --}}
                    <div class="col-md-4 col-sm-12 arbol-left-col">
                        <div class="arbol-toolbar-btns">
                            <button type="button" class="btn btn-xs btn-primary" id="arbol-btn-add-cap" title="Insertar nuevo Capítulo">
                                <i class="glyphicon glyphicon-plus"></i> Capítulo
                            </button>
                            <button type="button" class="btn btn-xs btn-info" id="arbol-btn-add-sub" title="Insertar Subcapítulo bajo el Capítulo/Subcapítulo seleccionado">
                                <i class="glyphicon glyphicon-folder-open"></i> + Subcapítulo
                            </button>
                            <button type="button" class="btn btn-xs btn-success" id="arbol-btn-add-pt" title="Insertar nueva Partida">
                                <i class="glyphicon glyphicon-plus"></i> Partida
                            </button>
                            <button type="button" class="btn btn-xs btn-danger" id="arbol-btn-del-rama" title="Eliminar Capítulo, Subcapítulo o Partida seleccionada">
                                <i class="glyphicon glyphicon-trash"></i>
                            </button>
                            <div class="btn-group btn-group-xs" style="margin-left:auto;">
                                <button type="button" class="btn btn-default" id="arbol-btn-up" title="Subir posición en el árbol">
                                    <i class="glyphicon glyphicon-arrow-up"></i>
                                </button>
                                <button type="button" class="btn btn-default" id="arbol-btn-down" title="Bajar posición en el árbol">
                                    <i class="glyphicon glyphicon-arrow-down"></i>
                                </button>
                                <button type="button" class="btn btn-default" id="arbol-btn-toggle-noimp" title="Alternar No Imprimir en rama seleccionada">
                                    <i class="glyphicon glyphicon-eye-close"></i>
                                </button>
                            </div>
                        </div>

                        <div id="arbol-tree-container" class="arbol-tree-box">
                            <div class="text-muted text-center" style="padding:30px 10px;">Sin estructura todavía. Pulsa <b>+ Capítulo</b> para comenzar.</div>
                        </div>

                        {{-- Totales en tiempo real del proyecto (TT_VENTA, TT_COSTE, TT_COSTEIN, TT_COSTETT, TT_MAR, TT_TMAR, TT_PMO) --}}
                        <div class="arbol-totales-panel">
                            <div class="arbol-tot-row">
                                <div class="arbol-tot-cell">
                                    <span>C. Directo</span>
                                    <strong id="tt-coste">0,00 €</strong>
                                </div>
                                <div class="arbol-tot-cell">
                                    <span>C. Indirecto</span>
                                    <strong id="tt-costein">0,00 €</strong>
                                </div>
                                <div class="arbol-tot-cell arbol-tot-danger">
                                    <span>Total Coste</span>
                                    <strong id="tt-costett">0,00 €</strong>
                                </div>
                                <div class="arbol-tot-cell">
                                    <span>% Mar. Tot.</span>
                                    <strong id="tt-tmar">0,00 %</strong>
                                </div>
                            </div>
                            <div class="arbol-tot-row">
                                <div class="arbol-tot-cell arbol-tot-venta" style="flex:2;">
                                    <span>Total Venta</span>
                                    <strong id="tt-venta">0,00 €</strong>
                                </div>
                                <div class="arbol-tot-cell arbol-tot-blue">
                                    <span>% Mar. Dir.</span>
                                    <strong id="tt-mar">0,00 %</strong>
                                </div>
                                <div class="arbol-tot-cell arbol-tot-mo" title="Porcentaje del coste que corresponde a familias marcadas como Mano de Obra">
                                    <span>% M.O.</span>
                                    <strong id="tt-pmo">0,00 %</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PANEL DERECHO: Cabecera nodo + 4 Pestañas (General, Medición, Gantt, +Comentarios) --}}
                    <div class="col-md-8 col-sm-12 arbol-right-col">
                        <ul class="nav nav-tabs" id="arbol-tabs">
                            <li class="active"><a href="#arbol-tab-general" data-toggle="tab"><i class="glyphicon glyphicon-th-list"></i> General</a></li>
                            <li><a href="#arbol-tab-medicion" data-toggle="tab"><i class="glyphicon glyphicon-scale"></i> Medición <span class="badge" id="badge-med-count">0</span></a></li>
                            <li><a href="#arbol-tab-gantt" data-toggle="tab"><i class="glyphicon glyphicon-calendar"></i> Gantt <span class="badge" id="badge-gantt-count">0</span></a></li>
                            <li><a href="#arbol-tab-comentarios" data-toggle="tab"><i class="glyphicon glyphicon-comment"></i> +Comentarios</a></li>
                        </ul>

                        <div class="tab-content arbol-tab-content">
                            {{-- PESTAÑA GENERAL --}}
                            <div id="arbol-tab-general" class="tab-pane fade in active">
                                {{-- Bloque Capítulo --}}
                                <div class="arbol-context-box arbol-ctx-cap">
                                    <div class="row gs-row-tight">
                                        <div class="col-sm-2 gs-field">
                                            <label>Cd. Cap.</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" id="AR_CDCA" class="form-control" readonly>
                                                <span class="input-group-btn">
                                                    <button type="button" class="btn btn-default" id="btn-lookup-cap" title="Seleccionar Capítulo"><i class="glyphicon glyphicon-search"></i></button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 gs-field">
                                            <label>Denominación Capítulo</label>
                                            <input type="text" id="AR_CA_DENO" class="form-control input-sm" readonly>
                                        </div>
                                        <div class="col-sm-1 gs-field"><label>C. Dir.</label><input type="text" id="AR_CA_COSTE" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-1 gs-field"><label>C. Ind.</label><input type="text" id="AR_CA_COST_PO" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-1 gs-field"><label>Tot. Coste</label><input type="text" id="AR_CA_COST_D" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-2 gs-field"><label>Total Importe</label><input type="text" id="AR_CA_IMP" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-1 gs-field"><label>% Mar.</label><input type="text" id="AR_CA_MAR" class="form-control input-sm text-right" readonly></div>
                                    </div>

                                    {{-- Bloque Subcapítulo --}}
                                    <div class="row gs-row-tight">
                                        <div class="col-sm-2 gs-field">
                                            <label>Subcapítulo</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" id="AR_CDSB" class="form-control" readonly>
                                                <span class="input-group-btn">
                                                    <button type="button" class="btn btn-default" id="btn-rename-sub" title="Renombrar subcapítulo seleccionado"><i class="glyphicon glyphicon-pencil"></i></button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 gs-field">
                                            <label>Denominación Subcapítulo</label>
                                            <input type="text" id="AR_SB_DENO" class="form-control input-sm" readonly>
                                        </div>
                                        <div class="col-sm-1 gs-field"><label>C. Dir.</label><input type="text" id="AR_SB_COSTE" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-1 gs-field"><label>C. Ind.</label><input type="text" id="AR_SB_COST_PO" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-1 gs-field"><label>Tot. Coste</label><input type="text" id="AR_SB_COST_D" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-2 gs-field"><label>Total Importe</label><input type="text" id="AR_SB_IMP" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-1 gs-field"><label>% Mar.</label><input type="text" id="AR_SB_MAR" class="form-control input-sm text-right" readonly></div>
                                    </div>
                                </div>

                                {{-- Bloque Partida --}}
                                <div class="arbol-context-box arbol-ctx-pt">
                                    <div class="row gs-row-tight">
                                        <div class="col-sm-2 gs-field">
                                            <label>Cd. Partida</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" id="AR_CDPT" class="form-control" readonly>
                                                <span class="input-group-btn">
                                                    <button type="button" class="btn btn-default" id="btn-lookup-pt" title="Seleccionar Partida / Artículo"><i class="glyphicon glyphicon-search"></i></button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 gs-field">
                                            <label>Denominación Partida (Comodín)</label>
                                            <input type="text" id="AR_PT_DENO" class="form-control input-sm">
                                        </div>
                                        <div class="col-sm-2 gs-field">
                                            <label>Cantidad</label>
                                            <input type="number" step="0.00001" id="AR_PT_UNI" class="form-control input-sm text-right">
                                        </div>
                                        <div class="col-sm-1 gs-field">
                                            <label>U.Med.</label>
                                            <input type="text" id="AR_PT_UMED" class="form-control input-sm text-center" maxlength="10">
                                        </div>
                                        <div class="col-sm-2 gs-field">
                                            <label>P.V.P.</label>
                                            <input type="number" step="0.00001" id="AR_PT_PVP" class="form-control input-sm text-right">
                                        </div>
                                        <div class="col-sm-1 gs-field">
                                            <label>Coste</label>
                                            <input type="number" step="0.00001" id="AR_PT_COS" class="form-control input-sm text-right">
                                        </div>
                                    </div>
                                    <div class="row gs-row-tight" style="margin-top:4px;">
                                        <div class="col-sm-1 gs-field"><label>Línea</label><input type="text" id="AR_PT_NUMLIN" class="form-control input-sm text-center" readonly></div>
                                        <div class="col-sm-2 gs-field"><label>C. Ind. Uni</label><input type="text" id="AR_PT_COSTEIN" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-2 gs-field"><label>C. Total Dir.</label><input type="text" id="AR_PT_COSTE" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-2 gs-field"><label>C. Total Ind.</label><input type="text" id="AR_PT_COSTO" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-2 gs-field"><label>Total Coste</label><input type="text" id="AR_PT_COSTOT" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-2 gs-field"><label>Importe Venta</label><input type="text" id="AR_PT_IMP" class="form-control input-sm text-right" readonly></div>
                                        <div class="col-sm-1 gs-field"><label>% Marg.</label><input type="text" id="AR_PT_MARG" class="form-control input-sm text-right" readonly></div>
                                    </div>
                                </div>

                                {{-- Controles IVA / Margen / Absoluto / Checks + Descripción Extendida --}}
                                <div class="row gs-row-tight arbol-mid-controls">
                                    <div class="col-sm-7 gs-field">
                                        <label>Descripción Extendida (aparece en el impreso)</label>
                                        <textarea id="AR_TX_DESC" class="form-control input-sm" rows="4" placeholder="Descripción técnica detallada de la partida..."></textarea>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="row gs-row-tight">
                                            <div class="col-xs-4 gs-field">
                                                <label>Tipo IVA</label>
                                                <select id="AR_TIVA" class="form-control input-sm"></select>
                                            </div>
                                            <div class="col-xs-4 gs-field">
                                                <label>% Margen</label>
                                                <input type="number" step="0.01" id="AR_MARGEN" class="form-control input-sm text-right">
                                            </div>
                                            <div class="col-xs-4 gs-field">
                                                <label>Absoluto</label>
                                                <input type="number" step="0.01" id="AR_APPPVP" class="form-control input-sm text-right" title="PVP objetivo manual para recalcular % margen">
                                            </div>
                                        </div>
                                        <div class="row gs-row-tight" style="margin-top:6px;">
                                            <div class="col-xs-6">
                                                <label class="checkbox-inline" style="font-size:12px;">
                                                    <input type="checkbox" id="AR_C1"> PVP manual
                                                </label><br>
                                                <label class="checkbox-inline" style="font-size:12px;">
                                                    <input type="checkbox" id="AR_C2"> No Imprimir
                                                </label>
                                            </div>
                                            <div class="col-xs-6 text-right">
                                                <button type="button" class="btn btn-xs btn-warning btn-block" id="arbol-btn-app-margen" style="margin-bottom:4px;">
                                                    <i class="glyphicon glyphicon-download"></i> Aplicar Margen
                                                </button>
                                                <button type="button" class="btn btn-xs btn-default btn-block" id="arbol-btn-app-coste">
                                                    <i class="glyphicon glyphicon-refresh"></i> Aplicar Coste y Venta
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Grid Composición G0 (Unitarios) --}}
                                <div class="arbol-grid-card">
                                    <div class="arbol-grid-hdr">
                                        <span>Composición / Descompuesto de Partida (Unitarios)</span>
                                        <button type="button" class="btn btn-xs btn-primary" id="arbol-btn-add-uni">
                                            <i class="glyphicon glyphicon-plus"></i> Añadir Unitario
                                        </button>
                                    </div>
                                    <div class="table-responsive" style="max-height:200px; overflow-y:auto;">
                                        <table class="table table-bordered table-condensed table-hover" id="arbol-g0-table">
                                            <thead>
                                                <tr>
                                                    <th>Unitario</th>
                                                    <th>Denominación</th>
                                                    <th>CdPrv</th>
                                                    <th class="text-right">Udes</th>
                                                    <th class="text-right">Coste</th>
                                                    <th class="text-right">%Dto</th>
                                                    <th class="text-right">Neto</th>
                                                    <th class="text-right">Tot. Coste</th>
                                                    <th class="text-right">% Mar.</th>
                                                    <th class="text-right">PVP</th>
                                                    <th class="text-right">Tot. Venta</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody id="arbol-g0-tbody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- PESTAÑA MEDICIÓN (G1) --}}
                            <div id="arbol-tab-medicion" class="tab-pane fade">
                                <div class="arbol-grid-card">
                                    <div class="arbol-grid-hdr">
                                        <span>Medición Detallada (el sumatorio actualiza la Cantidad de la partida)</span>
                                        <button type="button" class="btn btn-xs btn-primary" id="arbol-btn-add-med">
                                            <i class="glyphicon glyphicon-plus"></i> Añadir Línea Medición
                                        </button>
                                    </div>
                                    <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                                        <table class="table table-bordered table-condensed" id="arbol-g1-table">
                                            <thead>
                                                <tr>
                                                    <th>Descripción</th>
                                                    <th class="text-right" style="width:95px;">Unidades</th>
                                                    <th class="text-right" style="width:95px;">Longitud</th>
                                                    <th class="text-right" style="width:95px;">Anchura</th>
                                                    <th class="text-right" style="width:95px;">Altura</th>
                                                    <th class="text-right" style="width:110px;">Parcial</th>
                                                    <th style="width:40px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody id="arbol-g1-tbody"></tbody>
                                            <tfoot>
                                                <tr style="background:#f8fafc; font-weight:700;">
                                                    <td>TOTAL MEDICIÓN</td>
                                                    <td class="text-right" id="g1-sum-uds">0</td>
                                                    <td colspan="3"></td>
                                                    <td class="text-right" id="g1-sum-parcial">0</td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- PESTAÑA GANTT (G2) --}}
                            <div id="arbol-tab-gantt" class="tab-pane fade">
                                <div class="arbol-grid-card">
                                    <div class="arbol-grid-hdr">
                                        <span>Planificación de Tareas (Gantt de la partida)</span>
                                        <button type="button" class="btn btn-xs btn-primary" id="arbol-btn-add-gantt">
                                            <i class="glyphicon glyphicon-plus"></i> Añadir Tarea
                                        </button>
                                    </div>
                                    <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                                        <table class="table table-bordered table-condensed" id="arbol-g2-table">
                                            <thead>
                                                <tr>
                                                    <th style="width:130px;">Desde Fecha</th>
                                                    <th class="text-right" style="width:85px;">Días</th>
                                                    <th style="width:130px;">Hasta Fecha</th>
                                                    <th>Tarea (vacío = nombre partida)</th>
                                                    <th style="width:40px;"></th>
                                                </tr>
                                            </thead>
                                            <tbody id="arbol-g2-tbody"></tbody>
                                            <tfoot>
                                                <tr style="background:#f8fafc; font-weight:700;">
                                                    <td>Total Días</td>
                                                    <td class="text-right" id="g2-sum-dias">0</td>
                                                    <td colspan="3"></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- PESTAÑA +COMENTARIOS --}}
                            <div id="arbol-tab-comentarios" class="tab-pane fade">
                                <div class="gs-field" style="margin-bottom:14px;">
                                    <label>Descripción Interna (solo uso interno, no se imprime)</label>
                                    <textarea id="AR_TX_DESCINT" class="form-control" rows="6"></textarea>
                                </div>
                                <div class="gs-field">
                                    <label>Comentario Cliente</label>
                                    <textarea id="AR_TX_DESCLI" class="form-control" rows="6"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer arbol-footer">
                <div class="pull-left text-muted" style="font-size:12px; padding-top:6px;">
                    <i class="glyphicon glyphicon-info-sign"></i> Los cambios del árbol se ordenan jerárquicamente (`01.01.01`) al aplicar o guardar.
                </div>
                <button type="button" class="btn btn-info" id="arbol-btn-ver-gantt" style="margin-right:6px;">
                    <i class="glyphicon glyphicon-tasks"></i> Diagrama Gantt
                </button>
                <button type="button" class="btn btn-default" id="arbol-btn-salir">Cancelar</button>
                <button type="button" class="btn btn-primary" id="arbol-btn-guardar-cont">
                    <i class="glyphicon glyphicon-floppy-disk"></i> Guardar y Continuar
                </button>
                <button type="button" class="btn btn-success" id="arbol-btn-guardar-cerrar">
                    <i class="glyphicon glyphicon-ok"></i> Aplicar y Guardar Estudio
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Buscador Rápido dentro del Árbol (Capítulos / Partidas / Unitarios) --}}
<div id="modal-arbol-selector" class="modal fade" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:#1c1917; color:#fff; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
                <h4 class="modal-title" id="arbol-sel-titulo">Seleccionar elemento</h4>
            </div>
            <div class="modal-body">
                <div class="input-group" style="margin-bottom:10px;">
                    <input type="text" id="arbol-sel-filtro" class="form-control" placeholder="Buscar por código o denominación...">
                    <span class="input-group-btn">
                        <button type="button" class="btn btn-primary" id="arbol-sel-btn-buscar"><i class="glyphicon glyphicon-search"></i> Buscar</button>
                    </span>
                </div>
                <div class="table-responsive" style="max-height:360px; overflow-y:auto;">
                    <table class="table table-bordered table-condensed table-hover">
                        <thead>
                            <tr style="background:#f5f3f0;">
                                <th style="width:120px;">Código</th>
                                <th>Denominación</th>
                                <th class="text-right" style="width:100px;">PVP</th>
                                <th class="text-right" style="width:100px;">Coste</th>
                            </tr>
                        </thead>
                        <tbody id="arbol-sel-tbody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Cambiar Estado / Motivo Rechazo (a_elige_estado) --}}
<div id="modal-cambio-estado" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#1c1917; color:#fff; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
                <h4 class="modal-title"><i class="glyphicon glyphicon-flag"></i> Cambiar Estado del Estudio Obra</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nuevo Estado:</label>
                    <select id="EST_NUEVO" class="form-control">
                        <option value="CF">CF - EN ESTUDIO</option>
                        <option value="PS">PS - PRESENTADO</option>
                        <option value="NA">NA - NO ACEPTADO</option>
                    </select>
                </div>
                <div class="form-group" id="grupo-motivo-rechazo" style="display:none;">
                    <label>Motivo de Rechazo (obligatorio en No Aceptado):</label>
                    <select id="EST_MOTIVO" class="form-control">
                        <option value="">-- Seleccione un motivo --</option>
                        <option value="Precio">Precio</option>
                        <option value="Falta capacitación">Falta capacitación</option>
                        <option value="Persecución defectuosa">Persecución defectuosa</option>
                        <option value="Presupuesto mal redactado">Presupuesto mal redactado</option>
                        <option value="Presupuesto de bulto">Presupuesto de bulto</option>
                        <option value="Mal posicionamiento">Mal posicionamiento</option>
                        <option value="Desestimación de la obra">Desestimación de la obra</option>
                        <option value="Al prescriptor no le dan la obra">Al prescriptor no le dan la obra</option>
                        <option value="Variante de presupuesto">Variante de presupuesto</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-confirmar-estado">Aplicar Estado</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Coeficientes Indirectos / Adjudicación (dl-coeficientes) --}}
<div id="modal-coeficientes" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#1c1917; color:#fff; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
                <h4 class="modal-title"><i class="glyphicon glyphicon-stats"></i> Coeficientes del Estudio (<span id="coef-opcion-lbl">Opción A</span>)</h4>
            </div>
            <div class="modal-body">
                <div class="row" style="margin-bottom:10px;">
                    <div class="col-xs-6">
                        <label>Coste Directo Base:</label>
                        <input type="text" id="COEF_BASE_COSTE" class="form-control input-sm text-right" readonly>
                    </div>
                    <div class="col-xs-6">
                        <label>Bruto Venta Base:</label>
                        <input type="text" id="COEF_BASE_VENTA" class="form-control input-sm text-right" readonly>
                    </div>
                </div>
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr style="background:#f5f3f0;">
                            <th>Concepto</th>
                            <th class="text-right" style="width:110px;">%</th>
                            <th class="text-right" style="width:140px;">Importe (€)</th>
                        </tr>
                    </thead>
                    <tbody id="coef-tbody"></tbody>
                </table>
                <div class="text-right" style="margin-top:8px;">
                    <button type="button" class="btn btn-xs btn-default" id="btn-adj-directa">
                        <i class="glyphicon glyphicon-edit"></i> Introducir Valor Adjudicación Final...
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-aplicar-coef">Aceptar Cambios</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Opciones de Impresión (equivalente a D3 de presupuestos.json) --}}
<div id="modal-imprimir-estudio" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#1c1917; color:#fff; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
                <h4 class="modal-title"><i class="glyphicon glyphicon-print"></i> Imprimir Estudio Obra (PDF)</h4>
            </div>
            <form id="form-imprimir-estudio" method="POST" action="{{ url('/presupuestos/imprimir') }}" target="_blank">
                {{ csrf_field() }}
                <input type="hidden" name="id" id="IMP_ID">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Opción a Imprimir:</label>
                        <select name="opcion" id="IMP_OPCION" class="form-control">
                            <option value="A">Opción A</option>
                            <option value="B">Opción B</option>
                            <option value="C">Opción C</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="checkbox"><label><input type="checkbox" name="valorar_presupuesto" value="1" checked> Valorar Partidas</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="valorar_capitulos" value="1" checked> Valorar Capítulos</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_capitulos" value="1" checked> Resumen de Capítulos</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_mediciones" value="1" checked> Imprimir Mediciones</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_desc_ext" value="1" checked> Descripción Extendida</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_unidades" value="1" checked> Imprimir Unidades e Importes</label></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_unitarios" value="1"> Imprimir Descompuestos (Unitarios)</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_totales" value="1" checked> Imprimir Totales</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_sin_iva" value="1"> Imprimir SIN Impuestos (IVA/IGIC)</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_proforma" value="1"> Título Proforma</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_cond_gen" value="1"> Incluir Condiciones Generales</label></div>
                            <div class="checkbox"><label><input type="checkbox" name="imprimir_sin_logo" value="1"> Sin Logotipo</label></div>
                        </div>
                    </div>
                    <div id="imp-aviso-noimp" class="alert alert-info" style="display:none; margin-top:8px; margin-bottom:0;">
                        <i class="glyphicon glyphicon-info-sign"></i> Hay partidas marcadas como <b>No Imprimibles</b> que se omitirán del PDF.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary"><i class="glyphicon glyphicon-print"></i> Generar PDF</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- =========================================================================
     MODAL DIAGRAMA DE GANTT (Replicación de dl-gantt de gsBase ay_obras)
     ========================================================================= --}}
<div id="modal-diagrama-gantt" class="modal fade" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-xl gantt-modal-dialog" style="width:96%; max-width:1620px; margin:14px auto;">
        <div class="modal-content gantt-modal-content">
            <div class="modal-header gantt-header" style="background:#1c1917; color:#fff; border-bottom:2px solid #ea580c; padding:10px 16px;">
                <button type="button" class="close" id="gantt-btn-cerrar-x" style="color:#fff; opacity:.9;">&times;</button>
                <h4 class="modal-title" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin:0; font-size:15px;">
                    <i class="glyphicon glyphicon-tasks" style="color:#f97316;"></i>
                    <span>Diagrama de Gantt (dl-gantt)</span>
                    <span class="label label-warning" id="gantt-lbl-estudio" style="font-size:12px;">Estudio —</span>
                    <span class="label label-info" id="gantt-lbl-rango" style="font-size:12px;">Sin fechas</span>
                </h4>
            </div>

            {{-- Barra de herramientas superior (Opciones, Orden, Solo Capítulos, Zoom, Reiniciar, Imprimir) --}}
            <div class="gantt-toolbar" style="background:#f8fafc; border-bottom:1px solid #e2e8f0; padding:8px 14px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                    <div class="form-inline" style="display:flex; align-items:center; gap:6px;">
                        <label for="gantt-sel-opcion" style="margin:0; font-size:12px; color:#334155;">Opción:</label>
                        <select id="gantt-sel-opcion" class="form-control input-sm" style="width:110px; font-weight:600;">
                            <option value="A">Opción A</option>
                            <option value="B">Opción B</option>
                            <option value="C">Opción C</option>
                        </select>
                    </div>

                    <label class="checkbox-inline" style="font-size:12px; font-weight:600; color:#1e293b; cursor:pointer; margin:0;">
                        <input type="checkbox" id="gantt-chk-orden-fechas"> Ordenar por Fechas
                    </label>

                    <label class="checkbox-inline" style="font-size:12px; font-weight:600; color:#1e293b; cursor:pointer; margin:0;">
                        <input type="checkbox" id="gantt-chk-solo-caps"> Solo Capítulos
                    </label>

                    <div style="display:flex; align-items:center; gap:6px; background:#fff; border:1px solid #cbd5e1; border-radius:4px; padding:3px 8px;">
                        <span style="font-size:11px; font-weight:700; color:#475569;">Zoom:</span>
                        <input type="range" id="gantt-slider-zoom" min="1" max="10" value="4" style="width:110px; cursor:pointer;">
                        <span id="gantt-lbl-zoom" class="badge" style="background:#334155; font-size:11px;">4</span>
                    </div>
                </div>

                <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                    <button type="button" class="btn btn-sm btn-warning" id="gantt-btn-inicial" title="Asigna 10 días por partida escalonados +1 día (a_gant_inicial)">
                        <i class="glyphicon glyphicon-flash"></i> Reiniciar Gantt
                    </button>
                    <button type="button" class="btn btn-sm btn-default" id="gantt-btn-recalcula" title="Recalcular vista (a_recalcula)">
                        <i class="glyphicon glyphicon-refresh"></i> Recalcular
                    </button>
                    <button type="button" class="btn btn-sm btn-primary" id="gantt-btn-imprimir" title="Imprimir Diagrama de Gantt en PDF">
                        <i class="glyphicon glyphicon-print"></i> Imprimir Gantt
                    </button>
                </div>
            </div>

            <div class="modal-body gantt-body" style="padding:0; background:#fff;">
                {{-- Contenedor dividido: Lista izquierda sincronizada con Cronograma derecho --}}
                <div id="gantt-viewport" class="gantt-viewport" style="display:flex; height:calc(100vh - 235px); min-height:420px; overflow:hidden; position:relative;">
                    {{-- Columna izquierda: Capítulos / Partidas / Tareas --}}
                    <div id="gantt-left-pane" style="width:410px; min-width:300px; max-width:520px; border-right:2px solid #cbd5e1; display:flex; flex-direction:column; background:#fff;">
                        <div style="height:46px; min-height:46px; background:#1e293b; color:#fff; font-size:11px; font-weight:700; display:flex; align-items:center; padding:0 10px; justify-content:space-between; border-bottom:1px solid #334155;">
                            <span>CAPÍTULO / PARTIDA / TAREA</span>
                            <span style="font-weight:400; color:#cbd5e1;">Inicio · Días · Fin</span>
                        </div>
                        <div id="gantt-left-rows" style="flex:1; overflow-y:auto; overflow-x:hidden;"></div>
                    </div>

                    {{-- Panel derecho: Escala temporal + barras interactivas --}}
                    <div id="gantt-right-pane" style="flex:1; display:flex; flex-direction:column; overflow:hidden; background:#ffffff;">
                        <div id="gantt-timeline-scroll" style="flex:1; overflow:auto; position:relative;">
                            <div id="gantt-canvas-inner" style="position:relative; min-width:100%;">
                                <div id="gantt-header-days" style="position:sticky; top:0; z-index:20; height:46px; background:#f1f5f9; border-bottom:1px solid #cbd5e1;"></div>
                                <div id="gantt-grid-rows" style="position:relative;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Leyenda + ayuda rápida --}}
                <div style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:6px 14px; font-size:11px; color:#475569; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
                    <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
                        <span><span style="display:inline-block; width:12px; height:10px; background:#1e40af; border-radius:2px; vertical-align:middle;"></span> Capítulo (resumen min..max)</span>
                        <span><span style="display:inline-block; width:12px; height:10px; background:#ea580c; border-radius:2px; vertical-align:middle;"></span> Partida / Tarea (clic para editar, arrastra para mover, borde derecho para redimensionar)</span>
                        <span><span style="display:inline-block; width:12px; height:10px; background:#fee2e2; border:1px solid #fca5a5; vertical-align:middle;"></span> Sábado / Domingo</span>
                    </div>
                    <div id="gantt-status-hint" style="font-weight:600; color:#0f172a;"></div>
                </div>
            </div>

            <div class="modal-footer" style="background:#f8fafc; border-top:1px solid #e2e8f0; padding:10px 16px;">
                <div class="pull-left text-muted" style="font-size:12px; padding-top:6px;">
                    <i class="glyphicon glyphicon-info-sign"></i> Haz clic sobre cualquier barra de tarea o fila para editar fechas, añadir subtareas o desplazar.
                </div>
                <button type="button" class="btn btn-default" id="gantt-btn-salir">Cancelar</button>
                <button type="button" class="btn btn-primary" id="gantt-btn-aplicar-cerrar" title="Aplicar cambios de fechas al formulario del Estudio">
                    <i class="glyphicon glyphicon-ok"></i> Aplicar al Estudio
                </button>
                <button type="button" class="btn btn-success" id="gantt-btn-guardar">
                    <i class="glyphicon glyphicon-floppy-disk"></i> Aplicar y Guardar Estudio
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Submodal Edición de Tarea Gantt (DL0 de dl-gantt.json) --}}
<div id="modal-gantt-editar-tarea" class="modal fade" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header" style="background:#1c1917; color:#fff; border-bottom:2px solid #ea580c;">
                <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
                <h4 class="modal-title"><i class="glyphicon glyphicon-calendar" style="color:#f97316;"></i> Editar Tarea Gantt</h4>
            </div>
            <div class="modal-body">
                <input type="hidden" id="GT_LINE_IDX">
                <input type="hidden" id="GT_TASK_IDX">
                <div class="alert alert-info" id="GT_PARTIDA_LBL" style="padding:7px 10px; margin-bottom:12px; font-size:12px; font-weight:600;"></div>

                <div class="row">
                    <div class="col-sm-4 form-group">
                        <label>Fecha Inicial:</label>
                        <input type="text" id="GT_INI" class="form-control" placeholder="dd/mm/yyyy">
                    </div>
                    <div class="col-sm-4 form-group">
                        <label>Duración (Días):</label>
                        <input type="number" id="GT_DIAS" class="form-control text-right" min="1" step="1">
                    </div>
                    <div class="col-sm-4 form-group">
                        <label>Fecha Final:</label>
                        <input type="text" id="GT_FIN" class="form-control" placeholder="dd/mm/yyyy">
                    </div>
                </div>

                <div class="form-group">
                    <label>Descripción Tarea (vacío = nombre de la partida):</label>
                    <input type="text" id="GT_DESC" class="form-control" placeholder="Nombre específico de esta subtarea...">
                </div>

                <div class="well well-sm" style="margin-bottom:0; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:6px;">
                    <span style="font-size:11px; font-weight:700; color:#475569;">Desplazamiento rápido (inicio):</span>
                    <div class="btn-group btn-group-xs">
                        <button type="button" class="btn btn-default gantt-shift-btn" data-days="-7">-7d</button>
                        <button type="button" class="btn btn-default gantt-shift-btn" data-days="-1">-1d</button>
                        <button type="button" class="btn btn-default gantt-shift-btn" data-days="1">+1d</button>
                        <button type="button" class="btn btn-default gantt-shift-btn" data-days="7">+7d</button>
                    </div>
                    <button type="button" class="btn btn-xs btn-info" id="GT_BTN_ADD_SUB" title="Añade una nueva subtarea adicional a esta misma partida">
                        <i class="glyphicon glyphicon-plus"></i> Nueva Subtarea
                    </button>
                    <button type="button" class="btn btn-xs btn-danger" id="GT_BTN_DEL">
                        <i class="glyphicon glyphicon-trash"></i> Eliminar Tarea
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="GT_BTN_GUARDAR"><i class="glyphicon glyphicon-ok"></i> Aceptar</button>
            </div>
        </div>
    </div>
</div>

{{-- Formulario oculto para Imprimir Gantt en PDF --}}
<form id="form-imprimir-gantt" method="POST" action="{{ url('/presupuestos/imprimir-gantt') }}" target="_blank" style="display:none;">
    {{ csrf_field() }}
    <input type="hidden" name="id" id="GIMP_ID">
    <input type="hidden" name="opcion" id="GIMP_OPCION">
    <input type="hidden" name="ordenar_fechas" id="GIMP_ORDEN">
    <input type="hidden" name="solo_capitulos" id="GIMP_SOLOCAP">
    <input type="hidden" name="lineas_json" id="GIMP_LINEAS">
</form>

<style>
.gantt-row-left {
    height: 30px;
    min-height: 30px;
    border-bottom: 1px solid #f1f5f9;
    padding: 0 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11.5px;
    cursor: pointer;
    box-sizing: border-box;
}
.gantt-row-left.is-cap {
    background: #fff7ed;
    font-weight: 700;
    color: #9a3412;
    border-bottom: 1px solid #fed7aa;
}
.gantt-row-left.is-task:hover {
    background: #f8fafc;
}
.gantt-row-title {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    padding-right: 6px;
}
.gantt-row-dates {
    font-size: 10px;
    color: #64748b;
    white-space: nowrap;
}
.gantt-grid-row {
    height: 30px;
    border-bottom: 1px solid #f1f5f9;
    position: relative;
    box-sizing: border-box;
}
.gantt-grid-row.is-cap {
    background: rgba(255, 247, 237, 0.45);
    border-bottom: 1px solid #fed7aa;
}
.gantt-bar-cap {
    position: absolute;
    top: 6px;
    height: 18px;
    background: linear-gradient(90deg, #1e3a8a, #2563eb);
    border-radius: 3px;
    color: #fff;
    font-size: 10px;
    line-height: 18px;
    padding: 0 5px;
    overflow: hidden;
    white-space: nowrap;
    box-shadow: 0 1px 2px rgba(0,0,0,0.15);
    z-index: 5;
}
.gantt-bar-task {
    position: absolute;
    top: 5px;
    height: 20px;
    background: linear-gradient(90deg, #ea580c, #f97316);
    border: 1px solid #c2410c;
    border-radius: 3px;
    color: #fff;
    font-size: 10px;
    line-height: 18px;
    padding: 0 8px 0 5px;
    overflow: hidden;
    white-space: nowrap;
    cursor: grab;
    user-select: none;
    box-shadow: 0 1px 2px rgba(0,0,0,0.18);
    z-index: 6;
}
.gantt-bar-task:hover {
    filter: brightness(1.06);
}
.gantt-bar-task.is-dragging {
    cursor: grabbing;
    opacity: 0.85;
    box-shadow: 0 4px 10px rgba(0,0,0,0.28);
    z-index: 15;
}
.gantt-resize-handle {
    position: absolute;
    top: 0;
    right: 0;
    width: 7px;
    height: 100%;
    background: rgba(0,0,0,0.22);
    cursor: ew-resize;
}
.gantt-weekend-col {
    position: absolute;
    top: 0;
    bottom: 0;
    background: rgba(254, 202, 202, 0.35);
    pointer-events: none;
    z-index: 1;
}
.gantt-week-line {
    position: absolute;
    top: 0;
    bottom: 0;
    border-left: 1px solid #cbd5e1;
    pointer-events: none;
    z-index: 2;
}
</style>
