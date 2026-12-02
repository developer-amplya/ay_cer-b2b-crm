/**
 * Motor completo de Estudio Obra (presupuestos) + Vista en Árbol (dl-arbol-ppto)
 * Replica la lógica de presupuestos_client.py, presupuestos_server.py y dl-arbol-ppto_client.py.
 */
(function ($) {
    'use strict';

    var CSRF = $('meta[name="csrf-token"]').attr('content');
    $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': CSRF } });

    function num(v, def) {
        if (v === null || v === undefined || v === '') return def !== undefined ? def : 0;
        var n = parseFloat(String(v).replace(',', '.'));
        return isNaN(n) ? (def !== undefined ? def : 0) : n;
    }

    function red(v, dec) {
        dec = dec === undefined ? 2 : dec;
        var f = Math.pow(10, dec);
        return Math.round((num(v) + 1e-12) * f) / f;
    }

    function fmtEur(v, dec) {
        dec = dec === undefined ? 2 : dec;
        return red(v, dec).toLocaleString('es-ES', { minimumFractionDigits: dec, maximumFractionDigits: dec }) + ' €';
    }

    function fmtPct(v) {
        return red(v, 2).toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' %';
    }

    function esc(str) {
        return String(str === null || str === undefined ? '' : str)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function parseJsonSafe(raw, fallback) {
        if (Array.isArray(raw)) return raw;
        if (typeof raw !== 'string') return fallback;
        var t = raw.trim();
        if (!t || t === 'None') return fallback;
        try {
            var p = JSON.parse(t);
            return Array.isArray(p) ? p : fallback;
        } catch (e) {
            // Intento básico con comillas simples de Python
            try {
                var p2 = JSON.parse(t.replace(/'/g, '"').replace(/\bNone\b/g, 'null').replace(/\bTrue\b/g, 'true').replace(/\bFalse\b/g, 'false'));
                return Array.isArray(p2) ? p2 : fallback;
            } catch (e2) {
                return fallback;
            }
        }
    }

    function dmyToDate(s) {
        var m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(String(s || '').trim());
        if (!m) return null;
        return new Date(parseInt(m[3], 10), parseInt(m[2], 10) - 1, parseInt(m[1], 10));
    }

    function dateToDmy(d) {
        if (!(d instanceof Date) || isNaN(d.getTime())) return '';
        var dd = String(d.getDate()).padStart(2, '0');
        var mm = String(d.getMonth() + 1).padStart(2, '0');
        return dd + '/' + mm + '/' + d.getFullYear();
    }

    var CIND_LABELS = [
        'Costes Indirectos',
        'Costes Indirectos Venta',
        'Costes Indirectos Estudio',
        'Gastos Generales',
        'Beneficio Industrial',
        'Baja Adjudicación'
    ];

    var ESTADO_TEXTO = {
        'CF': 'CF · ESTUDIO',
        'PS': 'PS · PRESENTADO',
        'AC': 'AC · ACEPTADO',
        'NA': 'NA · NO ACEPTADO'
    };

    var EO = {
        params: {
            P_IVA: [[21, 5.2], [10, 1.4], [4, 0.5], [0, 0]],
            P_IVAO: [],
            P_FIVA: '',
            P_GRAP: ['Alta', 'Media', 'Baja'],
            P_SINCO: false,
            P_ALM: '',
            P_MAXLIN: 95,
            P_DECIPRINT: 2,
            P_IGIC: false,
            mod_iva_por_lineas: false,
            mod_costes_detallados: false,
            mod_familias_coste: false
        },
        capitulos: {},
        familiasMo: [],
        tiposObra: [],
        familiasCoste: [],
        fcartas: [],
        articulosCache: {},
        usuario: 'web',
        opciones: {
            A: { lna: [], cind: [], bas: [], pmo: 0 },
            B: { lna: [], cind: [], bas: [], pmo: 0 },
            C: { lna: [], cind: [], bas: [], pmo: 0 }
        },
        hce: [],
        hest: [],
        fdc: { A: [], B: [], C: [] },
        cdet: [[1, 1, 1, 1, 1, 1]],
        cdetr: [],
        activeOpc: 'A',
        coefOpc: 'A',
        dirty: false,
        loadingRecord: false,

        // Estado interno del modal dl-arbol-ppto
        tree: {
            opc: 'A',
            dtAb: {},         // clave `${cdca}||${cdpt}||${numLinea}` -> array 28 cols
            root: [],         // estructura visual ordenada [{type:'cap', id, deno, children:[...]}]
            selectedNode: null, // ref al nodo en tree.root o {type, ...}
            selectedPath: null, // key única de selección visual
            maxNumLinea: 0,
            currentEditKey: null, // clave `${cdca}||${cdpt}||${numLinea}` actualmente volcada al panel derecho
            currentG0: [],
            currentG1: [],
            currentG2: [],
            selectorCallback: null
        }
    };

    window.EstudioObra = EO;

    // Compatible con llamadas heredadas de scripts.js
    window.calculaTotalesPC = function () {
        EO.recalcularOpcion('A');
    };

    EO.mostrarAlerta = function (msg, tipo) {
        tipo = tipo || 'info';
        var $al = $('#alert_presupuestos');
        $al.removeClass('alert-success alert-danger alert-warning alert-info')
            .addClass('alert-' + tipo)
            .html(esc(msg) + '<button type="button" class="close" onclick="$(this).parent().hide();">&times;</button>')
            .show();
    };

    EO.sufijo = function (opc) {
        return opc === 'B' ? '1' : (opc === 'C' ? '2' : '');
    };

    EO.cindKey = function (opc) {
        return opc === 'B' ? 'PC_CIND2' : (opc === 'C' ? 'PC_CIND3' : 'PC_CIND1');
    };

    EO.keyLinea = function (cdca, cdpt, numLin) {
        return String(cdca || '') + '||' + String(cdpt || '') + '||' + String(numLin || 0);
    };

    EO.lineaVacia28 = function (cdpt, cdca, numLin) {
        return [
            cdpt || '', 1, 0, 0, 0, cdca || '', '', '', '',
            0, 0, 0, '', '[]', '[]', '', '', '[]', '[0,0,0,0,0,0]',
            0, '', 1, '', '', 0, numLin || 0, '', 0
        ];
    };

    EO.normalizar28 = function (ln) {
        var r = Array.isArray(ln) ? ln.slice(0, 28) : [];
        var def = EO.lineaVacia28('', '', 0);
        for (var i = r.length; i < 28; i++) r.push(def[i]);
        r[1] = num(r[1]);
        r[2] = num(r[2]);
        r[3] = num(r[3]);
        r[4] = num(r[4]);
        r[9] = num(r[9]);
        r[10] = num(r[10]);
        r[11] = num(r[11]);
        r[19] = parseInt(r[19] || 0, 10) || 0;
        r[21] = (r[21] === '' || r[21] === null || r[21] === undefined) ? r[1] : num(r[21]);
        r[24] = parseInt(r[24] || 0, 10) ? 1 : 0;
        r[25] = parseInt(r[25] || 0, 10) || 0;
        r[27] = parseInt(r[27] || 0, 10) ? 1 : 0;
        return r;
    };

    EO.parseCompos = function (txCompo) {
        if (!txCompo) return [];
        var parts = String(txCompo).split('//');
        var out = [];
        parts.forEach(function (u) {
            if (!u || !u.trim()) return;
            var f = u.split('|');
            while (f.length < 11) f.push('');
            out.push([
                String(f[0] || '').replace(/\//g, ''), // 0 cdar
                String(f[1] || ''),                    // 1 cdprv
                num(f[2]),                             // 2 uds
                num(f[3]),                             // 3 coste
                num(f[4]),                             // 4 margen
                num(f[5]),                             // 5 pvp
                num(f[6]),                             // 6 ar_pta
                num(f[7]),                             // 7 ar_dto
                num(f[8]),                             // 8 ar_mar
                String(f[9] || ''),                    // 9 deno_comodin
                num(f[10])                             // 10 dto_descompuesto
            ]);
        });
        return out;
    };

    EO.serializeCompos = function (ls) {
        if (!Array.isArray(ls) || !ls.length) return '';
        return ls.map(function (ln) {
            return [
                String(ln[0] || ''),
                String(ln[1] || ''),
                red(ln[2], 5).toFixed(5),
                red(ln[3], 5).toFixed(5),
                red(ln[4], 5).toFixed(5),
                red(ln[5], 5).toFixed(5),
                red(ln[6], 5).toFixed(5),
                red(ln[7], 5).toFixed(5),
                red(ln[8], 5).toFixed(5),
                String(ln[9] || ''),
                red(ln[10], 5).toFixed(5)
            ].join('|');
        }).join('//');
    };

    EO.bootstrap = function () {
        return $.post('/presupuestos/bootstrap').done(function (res) {
            if (!res || !res.ok) return;
            EO.params = $.extend({}, EO.params, res.parametros || {});
            EO.capitulos = res.capitulos || {};
            EO.familiasMo = res.familias_mo || [];
            EO.tiposObra = res.tipos_obra || [];
            EO.familiasCoste = res.familias_coste || [];
            EO.fcartas = res.fcartas || [];
            EO.usuario = res.usuario || 'web';

            if (EO.params.P_IVA) {
                $('#P_IVA').val(JSON.stringify(EO.params.P_IVA));
            }
            if (!$('#id').val() && EO.params.P_ALM) {
                $('#PC_ALM').val(EO.params.P_ALM);
            }

            // Rellenar combos
            var $prob = $('#PC_PROB').empty().append('<option value="">-- Seleccionar --</option>');
            (EO.params.P_GRAP || []).forEach(function (g) {
                $prob.append('<option value="' + esc(g) + '">' + esc(g) + '</option>');
            });

            var $tpo = $('#PC_TPO').empty().append('<option value="">-- Seleccionar --</option>');
            EO.tiposObra.forEach(function (t) {
                $tpo.append('<option value="' + esc(t.id) + '">' + esc(t.id + ' - ' + (t.TO_DENO || '')) + '</option>');
            });

            var $cart = $('#PC_CART').empty().append('<option value="">-- Sin portada --</option>');
            EO.fcartas.forEach(function (c) {
                $cart.append('<option value="' + esc(c.id) + '">' + esc(c.id + ' - ' + (c.FA_DENO || '')) + '</option>');
            });

            var $tiva = $('#AR_TIVA').empty();
            (EO.params.P_IVA || []).forEach(function (iv, idx) {
                $tiva.append('<option value="' + idx + '">' + idx + ' (' + num(iv[0]) + '%)</option>');
            });
            if (!EO.params.mod_iva_por_lineas) {
                $tiva.prop('disabled', true);
            }
            if (!EO.params.mod_costes_detallados) {
                $('#cdet-disabled-msg').show();
            }

            var idInicial = ($('#id').val() || '').trim();
            if (idInicial) {
                EO.cargarRegistroLimpio(idInicial);
            }
        });
    };

    EO.cargarRegistroLimpio = function (id) {
        if (!id) return;
        EO.loadingRecord = true;
        $.get('/presupuestos/registro/' + encodeURIComponent(id)).done(function (res) {
            if (!res || !res.ok || !res.registro) {
                EO.mostrarAlerta((res && res.msg) || 'No se pudo cargar el estudio.', 'danger');
                return;
            }
            EO.aplicarRegistroEnFormulario(res.registro);
        }).fail(function () {
            EO.mostrarAlerta('Error al cargar el registro limpio de Estudio Obra.', 'danger');
        }).always(function () {
            EO.loadingRecord = false;
        });
    };

    EO.aplicarRegistroEnFormulario = function (r) {
        sessionStorage.accion = 'actualizar';
        sessionStorage.id_registro_activo = r.id;
        $('#form-presupuestos').attr('action', '/actualizar_en_presupuestos');
        $('.borrar-presupuestos').attr('href', '/borrar_en_presupuestos/' + r.id);

        // Campos simples
        var simples = [
            'id', 'PC_PCI', 'PC_REV', 'PC_UREV', 'PC_TIPC', 'PC_CCL', 'CL_DENO', 'CL_POB', 'CL_TEL', 'CL_TPIVA', 'CL_EMA',
            'PC_FEC', 'PC_FVT', 'PC_VD', 'VD_DENO', 'PC_GES', 'PC_NGES', 'PC_ALM', 'AM_DENO', 'PC_ATEN', 'PC_TPO',
            'PC_PROB', 'PC_UBIC', 'PC_OBR', 'PC_OAC', 'PC_FCE', 'PC_MOT', 'PC_FTER', 'PC_FEP', 'PC_FPC', 'PC_FPE',
            'PC_ASU', 'PC_NMPR', 'PC_CART', 'PC_CAR', 'PC_NOTI', 'PC_GOBR', 'PC_CCOR', 'PC_EST', 'PC_EST1', 'PC_EST2',
            'PC_FP', 'FP_DENO', 'PC_DTG', 'PC_DTP', 'PC_PGF', 'PC_GFIN', 'PC_CTR',
            'PC_FP1', 'FP_DENO1', 'PC_DTG1', 'PC_DTP1', 'PC_PGF1', 'PC_GFIN1', 'PC_CTR1',
            'PC_FP2', 'FP_DENO2', 'PC_DTG2', 'PC_DTP2', 'PC_PGF2', 'PC_GFIN2', 'PC_CTR2'
        ];
        simples.forEach(function (c) {
            var $el = $('#' + c);
            if ($el.length) {
                $el.val(r[c] !== undefined && r[c] !== null ? r[c] : '');
            }
        });

        $('#PC_DSC').val(r.PC_DSC_TXT || '');
        $('#PC_DSC1').val(r.PC_DSC1_TXT || '');
        $('#PC_DSC2').val(r.PC_DSC2_TXT || '');
        $('#PC_OBS').val(r.PC_OBS_TXT || '');
        $('#PC_OBS1').val(r.PC_OBS1_TXT || '');
        $('#PC_OBS2').val(r.PC_OBS2_TXT || '');
        $('#PC_MOT_VIEW').val(r.PC_MOT || '');

        // Datalist de contactos
        var $dl = $('#datalist-contactos-cli').empty();
        (r.CONTACTOS_CLI || []).forEach(function (ct) {
            $dl.append('<option value="' + esc(ct) + '">');
        });

        EO.actualizarSelectorTipoCliente(r.PC_TIPC || 'C', true);
        EO.actualizarBadgeEstado(r.PC_EST || 'CF');

        if (r.PC_UREV && r.PC_REV !== r.PC_UREV) {
            $('#btn-ir-urev').show();
        } else {
            $('#btn-ir-urev').hide();
        }

        if (r.OPCION_ACEPTADA_TXT) {
            $('#eo-opcion-aceptada-badge').text(r.OPCION_ACEPTADA_TXT).show();
        } else {
            $('#eo-opcion-aceptada-badge').hide();
        }

        EO.pintarBloqueos(r.BLOQUEOS || {});

        // Opciones A / B / C
        EO.opciones.A.lna = (r.PC_LNA || []).map(EO.normalizar28);
        EO.opciones.B.lna = (r.PC_LNA1 || []).map(EO.normalizar28);
        EO.opciones.C.lna = (r.PC_LNA2 || []).map(EO.normalizar28);
        EO.opciones.A.cind = parseJsonSafe(r.PC_CIND1, []);
        EO.opciones.B.cind = parseJsonSafe(r.PC_CIND2, []);
        EO.opciones.C.cind = parseJsonSafe(r.PC_CIND3, []);
        EO.opciones.A.pmo = num(r.PC_PMO);
        EO.opciones.B.pmo = num(r.PC_PMO1);
        EO.opciones.C.pmo = num(r.PC_PMO2);

        EO.cdet = parseJsonSafe(r.PC_CDET, [[1, 1, 1, 1, 1, 1]]);
        if (!EO.cdet.length) EO.cdet = [[1, 1, 1, 1, 1, 1]];
        for (var i = 0; i < 6; i++) {
            $('#CDET_' + i).val(num(EO.cdet[0][i], 1));
        }

        EO.hce = parseJsonSafe(r.PC_HCE, []);
        EO.hest = parseJsonSafe(r.PC_HEST, []);
        EO.fdc.A = parseJsonSafe(r.PC_FDC, []);
        EO.fdc.B = parseJsonSafe(r.PC_FDC1, []);
        EO.fdc.C = parseJsonSafe(r.PC_FDC2, []);

        EO.renderHce();
        EO.renderFdc();
        ['A', 'B', 'C'].forEach(function (opc) {
            EO.recalcularOpcion(opc);
            EO.renderTablaDetalle(opc);
        });
        EO.cargarDocumentos(r.id);
        EO.dirty = false;
    };

    EO.actualizarBadgeEstado = function (est) {
        est = est || 'CF';
        var $b = $('#eo-estado-badge');
        $b.removeClass('eo-est-CF eo-est-PS eo-est-AC eo-est-NA').addClass('eo-est-' + est);
        $b.text(ESTADO_TEXTO[est] || est);
    };

    EO.pintarBloqueos = function (blq) {
        if (blq && blq.bloqueado_por) {
            $('#eo-bloqueo-badge').html('<i class="glyphicon glyphicon-lock"></i> Bloqueado por ' + esc(blq.bloqueado_por)).show();
        } else {
            $('#eo-bloqueo-badge').hide();
        }
        var usus = (blq && Array.isArray(blq.usuarios)) ? blq.usuarios.filter(function (u) { return u !== EO.usuario; }) : [];
        if (usus.length) {
            $('#eo-conectados-badge').text('Conectados: ' + usus.join(', ')).show();
        } else {
            $('#eo-conectados-badge').hide();
        }
    };

    EO.actualizarSelectorTipoCliente = function (tipc, conservarValores) {
        var $btn = $('#btn-buscar-cliente');
        if (tipc === 'F') {
            $btn.data('entidad', 'fclientes').attr('data-entidad', 'fclientes')
                .data('campos-mostrar', 'id,FC_DENO,FC_POB,FC_EMA,FC_TEL').attr('data-campos-mostrar', 'id,FC_DENO,FC_POB,FC_EMA,FC_TEL')
                .data('campos-cabecera', 'F.Cliente,Nombre,Población,E-mail,Teléfonos').attr('data-campos-cabecera', 'F.Cliente,Nombre,Población,E-mail,Teléfonos');
        } else {
            $btn.data('entidad', 'clientes').attr('data-entidad', 'clientes')
                .data('campos-mostrar', 'id,CL_DENO,CL_POB,CL_EMA,CL_TEL').attr('data-campos-mostrar', 'id,CL_DENO,CL_POB,CL_EMA,CL_TEL')
                .data('campos-cabecera', 'Cliente,Nombre Cliente,Población,E-mail,Teléfonos').attr('data-campos-cabecera', 'Cliente,Nombre Cliente,Población,E-mail,Teléfonos');
        }
        if (!conservarValores) {
            $('#PC_CCL, #CL_DENO, #CL_POB, #CL_TEL, #CL_EMA').val('');
            $('#CL_TPIVA').val('0');
        }
    };

    EO.getIvasActivos = function () {
        var fec = dmyToDate($('#PC_FEC').val());
        var fiva = dmyToDate(EO.params.P_FIVA);
        if (fec && fiva && fec < fiva && Array.isArray(EO.params.P_IVAO) && EO.params.P_IVAO.length) {
            return EO.params.P_IVAO;
        }
        return Array.isArray(EO.params.P_IVA) && EO.params.P_IVA.length
            ? EO.params.P_IVA : [[21, 5.2], [10, 1.4], [4, 0.5], [0, 0]];
    };

    EO.recalcularOpcion = function (opc) {
        var suf = EO.sufijo(opc);
        var o = EO.opciones[opc];
        var lna = o.lna || [];
        $('#badge-cnt-' + opc).text(lna.length);

        var ivTable = EO.getIvasActivos();
        var numIvas = ivTable.length;
        var tpIvaCli = parseInt($('#CL_TPIVA').val() || '0', 10) || 0;
        var ivaFijo = null;
        var eqv = false;
        switch (tpIvaCli) {
            case 1: eqv = true; break;
            case 2: ivaFijo = 3; break;
            case 3: ivaFijo = 0; break;
            case 4: ivaFijo = 1; break;
            case 7: ivaFijo = 2; break;
            case 8: ivaFijo = 5; break;
            case 9: ivaFijo = 6; break;
            case 10: ivaFijo = 4; break;
        }

        var tbru = 0, costeLineas = 0;
        var bases = new Array(numIvas).fill(0);
        lna.forEach(function (ln) {
            if (!ln[0]) return;
            var uds = num(ln[1]), pvp = num(ln[2]), dto = num(ln[3]), pcos = red(ln[4], 5);
            var udsCoste = num(ln[21], uds);
            var impLin = red(uds * (pvp - red(pvp * dto / 100, 5)), 2);
            tbru += impLin;
            costeLineas += red(udsCoste * pcos, 2);

            var k = ivaFijo !== null ? ivaFijo : (parseInt(ln[19] || 0, 10) || 0);
            if (k < 0 || k >= numIvas) k = 0;
            bases[k] += impLin;
        });

        tbru = red(tbru, 2);
        var basesOrig = bases.slice();
        var pdg = num($('#PC_DTG' + suf).val());
        var pdp = num($('#PC_DTP' + suf).val());
        var dtg = 0, dtp = 0;

        if (pdg !== 0) {
            dtg = red(tbru * pdg / 100, 2);
            for (var k = 0; k < numIvas; k++) bases[k] -= red(bases[k] * pdg / 100, 2);
        }
        if (pdp !== 0) {
            dtp = red((tbru - dtg) * pdp / 100, 2);
            for (var k2 = 0; k2 < numIvas; k2++) bases[k2] -= red(bases[k2] * pdp / 100, 2);
        }

        // Actualizar PC_CINDx (6 filas)
        var cind = Array.isArray(o.cind) ? o.cind : [];
        var cindNorm = [];
        for (var i = 0; i < 6; i++) {
            var pct = red(cind[i] ? cind[i][0] : 0, 2);
            cindNorm.push([pct, 0]);
        }
        cindNorm[0][1] = red(cindNorm[0][0] * (costeLineas / 100), 2);
        cindNorm[1][1] = red(cindNorm[1][0] * (costeLineas / 100), 2);
        cindNorm[2][1] = red(cindNorm[2][0] * (costeLineas / 100), 2);
        cindNorm[3][1] = red(cindNorm[3][0] * (tbru / 100), 2);
        cindNorm[4][1] = red(cindNorm[4][0] * (tbru / 100), 2);
        var vtaGG = tbru + cindNorm[3][1] + cindNorm[4][1];
        cindNorm[5][1] = red(cindNorm[5][0] * (vtaGG / 100), 2);
        o.cind = cindNorm;

        var tieneCind = cindNorm.some(function (x) { return num(x[0]) !== 0 || num(x[1]) !== 0; });
        if (tieneCind) {
            for (var k3 = 0; k3 < numIvas; k3++) {
                var gg = basesOrig[k3] * (cindNorm[3][0] / 100);
                var bi = basesOrig[k3] * (cindNorm[4][0] / 100);
                var ba = (basesOrig[k3] + gg + bi) * (cindNorm[5][0] / 100);
                bases[k3] += gg + bi + ba;
            }
        }

        var trans = num($('#PC_CTR' + suf).val());
        var gfin = num($('#PC_GFIN' + suf).val());
        var tpIvaTr = ivaFijo !== null ? ivaFijo : 0;
        bases[tpIvaTr] += trans;
        if (numIvas > 3) bases[3] += gfin;

        var neto = red(tbru - dtg - dtp + gfin + trans + cindNorm[3][1] + cindNorm[4][1] + cindNorm[5][1], 2);
        var costeTot = red(costeLineas + trans + gfin, 2);
        var bene = red(neto - costeTot, 2);
        var pbene = neto !== 0 ? red((bene / neto) * 100, 2) : 0;

        var sumB = bases.reduce(function (a, b) { return a + b; }, 0);
        var dif = red(neto - sumB, 2);
        var nbas = [], tbas = 0, impu = 0;
        for (var k4 = 0; k4 < numIvas; k4++) {
            if (dif !== 0 && bases[k4] !== 0) {
                bases[k4] += dif;
                dif = 0;
            }
            if (red(bases[k4], 2) !== 0) {
                var bR = red(bases[k4], 2);
                var ivaQ = red(bR * num(ivTable[k4][0]) / 100, 2);
                var reqQ = eqv ? red(bR * num(ivTable[k4][1]) / 100, 2) : 0;
                nbas.push([bR, k4, ivaQ, reqQ]);
                tbas += bR;
                impu += ivaQ + reqQ;
            }
        }
        var ttt = red(tbas + impu, 2);
        o.bas = nbas;

        $('#PC_BRU' + suf).val(tbru);
        $('#PC_TDG' + suf).val(dtg);
        $('#PC_TPP' + suf).val(dtp);
        $('#PC_NETO' + suf).val(neto);
        $('#PC_IMPU' + suf).val(red(impu, 2));
        $('#PC_TTT' + suf).val(ttt);
        $('#PC_COV' + suf).val(costeTot);
        $('#PC_BENE' + suf).val(bene);
        $('#PC_PBN' + suf).val(pbene);

        $('#VIEW_BRU_' + opc).text(fmtEur(tbru));
        $('#VIEW_TDT_' + opc).text(fmtEur(dtg + dtp));
        $('#VIEW_NETO_' + opc).text(fmtEur(neto));
        $('#VIEW_IMPU_' + opc).text(fmtEur(impu));
        $('#VIEW_TTT_' + opc).text(fmtEur(ttt));
        $('#VIEW_COV_' + opc).text(fmtEur(costeTot));
        $('#VIEW_BENE_' + opc).text(fmtEur(bene) + ' (' + red(pbene, 2) + ' %)');
        $('#VIEW_PMO_' + opc).text(fmtPct(o.pmo || 0));

        // Pintar tabla bases
        var $tbB = $('#tbody-bases-' + opc).empty();
        if (!nbas.length) {
            $tbB.html('<tr><td colspan="4" class="text-center text-muted">Sin bases imponibles</td></tr>');
        } else {
            nbas.forEach(function (b) {
                var pct = ivTable[b[1]] ? num(ivTable[b[1]][0]) : 0;
                $tbB.append('<tr><td class="text-right">' + fmtEur(b[0]) + '</td><td class="text-right">' + pct + ' %</td><td class="text-right">' + fmtEur(b[2]) + '</td><td class="text-right">' + fmtEur(b[3]) + '</td></tr>');
            });
        }

        // Pintar tabla coeficientes
        var $tbC = $('#tbody-cind-' + opc).empty();
        if (!tieneCind) {
            $tbC.html('<tr><td colspan="3" class="text-center text-muted">Sin coeficientes indirectos</td></tr>');
        } else {
            cindNorm.forEach(function (c, idx) {
                if (c[0] === 0 && c[1] === 0) return;
                $tbC.append('<tr><td>' + esc(CIND_LABELS[idx]) + '</td><td class="text-right">' + red(c[0], 2) + ' %</td><td class="text-right">' + fmtEur(c[1]) + '</td></tr>');
            });
        }
    };

    EO.renderTablaDetalle = function (opc) {
        var lna = (EO.opciones[opc].lna || []).slice().sort(function (a, b) {
            return String(a[12] || '').localeCompare(String(b[12] || ''), undefined, { numeric: true });
        });
        var $tb = $('#tbody-lna-' + opc).empty();
        if (!lna.length) {
            $tb.html('<tr><td colspan="10" class="text-center text-muted">Sin partidas en la Opción ' + opc + '. Pulsa "Editar en Árbol (dl-arbol-ppto)".</td></tr>');
            return;
        }
        lna.forEach(function (ln) {
            var imp = red(num(ln[1]) * (num(ln[2]) - red(num(ln[2]) * num(ln[3]) / 100, 5)), 2);
            var cls = ln[27] === 1 ? ' class="row-no-imprimir"' : '';
            var capName = EO.capitulos[ln[5]] ? (ln[5] + ' - ' + EO.capitulos[ln[5]]) : ln[5];
            $tb.append(
                '<tr' + cls + '>' +
                '<td><b>' + esc(ln[12] || '') + '</b></td>' +
                '<td>' + esc(capName) + '</td>' +
                '<td>' + esc(ln[0]) + '</td>' +
                '<td>' + esc(ln[8] || ln[0]) + '</td>' +
                '<td class="text-right">' + red(ln[1], 4) + '</td>' +
                '<td class="text-right">' + fmtEur(ln[2], 2) + '</td>' +
                '<td class="text-right">' + red(ln[3], 2) + ' %</td>' +
                '<td class="text-right"><b>' + fmtEur(imp) + '</b></td>' +
                '<td class="text-right">' + fmtEur(ln[4], 2) + '</td>' +
                '<td class="text-center">' + (ln[27] === 1 ? '<span class="label label-info">No</span>' : 'Sí') + '</td>' +
                '</tr>'
            );
        });
    };

    EO.renderHce = function () {
        var $tb = $('#tbody-hce').empty();
        if (!EO.hce.length) {
            $tb.html('<tr><td colspan="4" class="text-center text-muted">Sin movimientos de estado</td></tr>');
            return;
        }
        EO.hce.forEach(function (h) {
            $tb.append('<tr><td>' + esc(h[0] || '') + '</td><td>' + esc(h[1] || '') + '</td><td>' + esc(h[2] || '') + '</td><td>' + esc(h[3] || '') + '</td></tr>');
        });
    };

    EO.renderFdc = function () {
        var $tb = $('#tbody-fdc').empty();
        var total = 0;
        ['A', 'B', 'C'].forEach(function (opc) {
            (EO.fdc[opc] || []).forEach(function (row, idx) {
                total++;
                var opts = '<option value="">-- Familia coste --</option>';
                EO.familiasCoste.forEach(function (fc) {
                    var sel = (String(row[2] || '') === String(fc.id)) ? ' selected' : '';
                    opts += '<option value="' + esc(fc.id) + '"' + sel + '>' + esc(fc.id + ' - ' + (fc.FT_DENO || '')) + '</option>';
                });
                $tb.append(
                    '<tr><td>' + opc + '</td><td>' + esc(row[0] || '') + '</td><td>' + esc(row[1] || '') + '</td>' +
                    '<td><select class="form-control input-sm fdc-select" data-opc="' + opc + '" data-idx="' + idx + '">' + opts + '</select></td>' +
                    '<td>' + esc(row[3] || '') + '</td></tr>'
                );
            });
        });
        if (!total) {
            $tb.html('<tr><td colspan="5" class="text-center text-muted">Sin familias de coste asignadas</td></tr>');
        }
    };

    EO.cargarDocumentos = function (id) {
        if (!id) return;
        $.get('/presupuestos/documentos/' + encodeURIComponent(id)).done(function (res) {
            var $tb = $('#tbody-eo-docs').empty();
            var docs = (res && res.documentos) || [];
            if (!docs.length) {
                $tb.html('<tr><td colspan="5" class="text-center text-muted">Sin documentación adjunta</td></tr>');
                return;
            }
            docs.forEach(function (d) {
                var did = d.id || d['0'] || '';
                $tb.append(
                    '<tr>' +
                    '<td>' + esc(did) + '</td>' +
                    '<td>' + esc(d.DPC_DENO || '') + '</td>' +
                    '<td>' + esc(d.DPC_FEC || '') + '</td>' +
                    '<td>' + esc(d.DPC_AU || '') + '</td>' +
                    '<td class="text-center">' +
                    '<a class="btn btn-xs btn-default" target="_blank" href="/presupuestos/documentos/' + encodeURIComponent(id) + '/' + encodeURIComponent(did) + '/descargar" title="Ver/Descargar"><i class="glyphicon glyphicon-download-alt"></i></a> ' +
                    '<button type="button" class="btn btn-xs btn-danger btn-del-doc" data-id="' + esc(id) + '" data-doc="' + esc(did) + '"><i class="glyphicon glyphicon-trash"></i></button>' +
                    '</td></tr>'
                );
            });
        });
    };

    EO.sincronizarHiddensParaEnvio = function () {
        for (var i = 0; i < 6; i++) {
            EO.cdet[0][i] = num($('#CDET_' + i).val(), 1);
        }
        $('#PC_LNA').val(JSON.stringify(EO.opciones.A.lna));
        $('#PC_LNA1').val(JSON.stringify(EO.opciones.B.lna));
        $('#PC_LNA2').val(JSON.stringify(EO.opciones.C.lna));
        $('#PC_CIND1').val(JSON.stringify(EO.opciones.A.cind));
        $('#PC_CIND2').val(JSON.stringify(EO.opciones.B.cind));
        $('#PC_CIND3').val(JSON.stringify(EO.opciones.C.cind));
        $('#PC_CDET').val(JSON.stringify(EO.cdet));
        $('#PC_CDETR').val(JSON.stringify(EO.cdetr));
        $('#PC_FDC').val(JSON.stringify(EO.fdc.A));
        $('#PC_FDC1').val(JSON.stringify(EO.fdc.B));
        $('#PC_FDC2').val(JSON.stringify(EO.fdc.C));
        $('#PC_HEST').val(JSON.stringify(EO.hest));
        $('#PC_HCE').val(JSON.stringify(EO.hce));
    };

    EO.guardarEstudio = function (callbackOk) {
        // Validar capítulos vacíos (a_comprueba_capitulos_vacios)
        var capError = null;
        ['A', 'B', 'C'].forEach(function (opc) {
            (EO.opciones[opc].lna || []).forEach(function (ln, idx) {
                if (!String(ln[5] || '').trim()) {
                    capError = 'La línea ' + (idx + 1) + ' de la Opción ' + opc + ' no tiene Capítulo asignado.';
                }
            });
        });
        if (capError) {
            EO.mostrarAlerta(capError, 'danger');
            return;
        }

        EO.sincronizarHiddensParaEnvio();
        var esUpdate = Boolean(($('#id').val() || '').trim());
        var url = esUpdate ? '/actualizar_en_presupuestos' : '/insertar_en_presupuestos';

        $.ajax({
            type: 'POST',
            url: url,
            data: $('#form-presupuestos').serialize(),
            dataType: 'json'
        }).done(function (res) {
            if (res && res.ok && res.registro) {
                EO.aplicarRegistroEnFormulario(res.registro);
                EO.mostrarAlerta(res.msg || 'Estudio Obra guardado correctamente.', 'success');
                if (typeof callbackOk === 'function') callbackOk(res.registro);
            } else {
                EO.mostrarAlerta((res && res.msg) || 'No se pudo guardar el Estudio Obra.', 'danger');
            }
        }).fail(function (xhr) {
            var msg = 'Error al guardar el Estudio Obra.';
            if (xhr.responseJSON) {
                if (xhr.responseJSON.msg) msg = xhr.responseJSON.msg;
                else if (xhr.responseJSON.errors) {
                    var first = Object.values(xhr.responseJSON.errors)[0];
                    if (Array.isArray(first) && first.length) msg = first[0];
                }
            }
            EO.mostrarAlerta(msg, 'danger');
        });
    };

    // =========================================================================
    // MOTOR DEL EDITOR JERÁRQUICO EN ÁRBOL (dl-arbol-ppto)
    // =========================================================================
    var T = EO.tree;

    T.abrir = function (opc) {
        var id = ($('#id').val() || '').trim();
        if (!id) {
            EO.mostrarAlerta('Debes guardar el Estudio Obra antes de entrar en el Árbol (dl-arbol-ppto).', 'warning');
            return;
        }
        if (EO.dirty) {
            EO.mostrarAlerta('Hay cambios pendientes en cabecera. Guarda antes de abrir el Árbol.', 'warning');
            return;
        }

        T.opc = opc || EO.activeOpc || 'A';
        T.dtAb = {};
        T.currentEditKey = null;
        T.selectedNode = null;
        T.selectedPath = null;
        T.maxNumLinea = 0;

        var est = $('#PC_EST').val() || 'CF';
        var bloqueadoEdicion = (est === 'AC' || est === 'NA');
        $('#arbol-btn-add-cap, #arbol-btn-add-sub, #arbol-btn-add-pt, #arbol-btn-del-rama, #arbol-btn-guardar-cont, #arbol-btn-guardar-cerrar')
            .prop('disabled', bloqueadoEdicion);

        var dsc = ($('#PC_DSC' + EO.sufijo(T.opc)).val() || $('#PC_DSC').val() || '').split('\n')[0];
        $('#arbol-titulo-estudio').text(id + ' · ' + dsc + ' (Opción ' + T.opc + ')');

        var lna = (EO.opciones[T.opc].lna || []).map(EO.normalizar28);
        lna.sort(function (a, b) {
            return String(a[12] || '').localeCompare(String(b[12] || ''), undefined, { numeric: true });
        });

        lna.forEach(function (ln) {
            var nLin = parseInt(ln[25] || 0, 10);
            if (nLin > T.maxNumLinea) T.maxNumLinea = nLin;
            T.dtAb[EO.keyLinea(ln[5], ln[0], nLin)] = ln;
        });

        T.construirArbolDesdeLineas(lna);
        T.limpiarPanelDerecho();
        T.renderArbol();
        T.calculaProyecto();
        $('#modal-arbol-ppto').modal('show');
    };

    T.construirArbolDesdeLineas = function (lna) {
        var caps = [];
        var capById = {};
        lna.forEach(function (ln) {
            var cdca = ln[5];
            if (!cdca) return;
            if (!capById[cdca]) {
                var capNode = { type: 'cap', id: cdca, deno: EO.capitulos[cdca] || ('Cap. ' + cdca), children: [], subMap: {} };
                capById[cdca] = capNode;
                caps.push(capNode);
            }
            var cap = capById[cdca];
            var parentContainer = cap.children;
            var subs = parseJsonSafe(ln[17], []);
            subs.forEach(function (sb) {
                var sId = String(sb[0] || '');
                var sPadre = String(sb[1] || cdca);
                var sDeno = String(sb[2] || '').replace(/^\|-+/, '');
                if (!sId) return;
                if (!cap.subMap[sId]) {
                    var subNode = { type: 'sub', id: sId, cdca: cdca, parentId: sPadre, deno: sDeno, children: [] };
                    cap.subMap[sId] = subNode;
                    parentContainer.push(subNode);
                }
                parentContainer = cap.subMap[sId].children;
            });
            parentContainer.push({
                type: 'pt',
                cdca: cdca,
                cdpt: ln[0],
                numLinea: ln[25],
                key: EO.keyLinea(cdca, ln[0], ln[25])
            });
        });
        T.root = caps;
    };

    T.renderArbol = function () {
        var $box = $('#arbol-tree-container').empty();
        if (!T.root.length) {
            $box.html('<div class="text-muted text-center" style="padding:30px 10px;">Sin estructura todavía. Pulsa <b>+ Capítulo</b> para comenzar.</div>');
            $('#arbol-badge-noimp').hide();
            return;
        }
        var hayNoImp = false;

        function calcSubStats(subNode) {
            var allNoImp = true, anyNoImp = false, hasPt = false;
            subNode.children.forEach(function (ch) {
                if (ch.type === 'pt') {
                    hasPt = true;
                    var ln = T.dtAb[ch.key];
                    if (ln && ln[27] === 1) anyNoImp = true;
                    else allNoImp = false;
                } else {
                    var st = calcSubStats(ch);
                    if (st.hasPt) hasPt = true;
                    if (st.anyNoImp) anyNoImp = true;
                    if (!st.allNoImp) allNoImp = false;
                }
            });
            return { hasPt: hasPt, anyNoImp: anyNoImp, allNoImp: hasPt && allNoImp };
        }

        function renderSub(subNode, prefix, depth) {
            var st = calcSubStats(subNode);
            if (st.anyNoImp) hayNoImp = true;
            var path = 'sub:' + subNode.cdca + ':' + subNode.id;
            var sel = T.selectedPath === path ? ' selected' : '';
            var ni = st.anyNoImp ? ' no-imprimir' : '';
            $box.append(
                '<div class="arbol-node arbol-node-sub' + sel + ni + '" style="padding-left:' + (depth * 14 + 6) + 'px;" data-path="' + esc(path) + '">' +
                '<i class="glyphicon glyphicon-folder-open" style="color:#d97706;"></i>' +
                '<span>' + esc(prefix + ' - ' + subNode.deno) + '</span></div>'
            );
            var subC = 0, ptC = 0;
            subNode.children.forEach(function (ch) {
                if (ch.type === 'sub') {
                    subC++;
                    renderSub(ch, prefix + '.' + String(subC).padStart(2, '0'), depth + 1);
                } else {
                    ptC++;
                    renderPt(ch, prefix + '.' + String(ptC).padStart(2, '0'), depth + 1);
                }
            });
        }

        function renderPt(ptNode, orden, depth) {
            var ln = T.dtAb[ptNode.key];
            if (!ln) return;
            var noImp = ln[27] === 1;
            if (noImp) hayNoImp = true;
            var path = 'pt:' + ptNode.key;
            var sel = T.selectedPath === path ? ' selected' : '';
            var ni = noImp ? ' no-imprimir' : '';
            var deno = ln[8] || ptNode.cdpt;
            $box.append(
                '<div class="arbol-node arbol-node-pt' + sel + ni + '" style="padding-left:' + (depth * 14 + 6) + 'px;" data-path="' + esc(path) + '">' +
                '<i class="glyphicon glyphicon-file" style="color:#0284c7;"></i>' +
                '<span style="flex:1;">' + esc(orden + ' - ' + deno) + '</span>' +
                '<span class="text-muted" style="font-size:11px;">' + fmtEur(num(ln[1]) * num(ln[2])) + '</span></div>'
            );
            var compos = EO.parseCompos(ln[7]);
            compos.forEach(function (u) {
                var uDeno = u[9] || u[0];
                $box.append(
                    '<div class="arbol-node arbol-node-uni' + ni + '" style="padding-left:' + ((depth + 1) * 14 + 6) + 'px;" data-path="' + esc(path) + '">' +
                    '<i class="glyphicon glyphicon-minus"></i> <span>' + esc(u[0] + ' · ' + uDeno + ' (' + red(u[2], 3) + ' u)') + '</span></div>'
                );
            });
        }

        T.root.forEach(function (cap, cIdx) {
            var capOrd = String(cIdx + 1).padStart(2, '0');
            var st = calcSubStats({ children: cap.children });
            if (st.anyNoImp) hayNoImp = true;
            var path = 'cap:' + cap.id;
            var sel = T.selectedPath === path ? ' selected' : '';
            var ni = st.anyNoImp ? ' no-imprimir' : '';
            $box.append(
                '<div class="arbol-node arbol-node-cap' + sel + ni + '" data-path="' + esc(path) + '">' +
                '<i class="glyphicon glyphicon-book"></i>' +
                '<span>' + esc(capOrd + ' - ' + cap.deno) + '</span></div>'
            );
            var subC = 0, ptC = 0;
            cap.children.forEach(function (ch) {
                if (ch.type === 'sub') {
                    subC++;
                    renderSub(ch, capOrd + '.' + String(subC).padStart(2, '0'), 1);
                } else {
                    ptC++;
                    renderPt(ch, capOrd + '.' + String(ptC).padStart(2, '0'), 1);
                }
            });
        });

        $('#arbol-badge-noimp').toggle(hayNoImp);
    };

    T.encontrarNodoPorPath = function (path) {
        if (!path) return null;
        if (path.indexOf('cap:') === 0) {
            var cid = path.slice(4);
            for (var i = 0; i < T.root.length; i++) {
                if (T.root[i].id === cid) return { node: T.root[i], parentList: T.root, index: i, cap: T.root[i], sub: null };
            }
        } else if (path.indexOf('sub:') === 0) {
            var parts = path.slice(4).split(':');
            var scid = parts[0], sid = parts[1];
            for (var j = 0; j < T.root.length; j++) {
                if (T.root[j].id !== scid) continue;
                var found = null;
                (function walk(list) {
                    for (var k = 0; k < list.length; k++) {
                        if (list[k].type === 'sub') {
                            if (list[k].id === sid) { found = { node: list[k], parentList: list, index: k, cap: T.root[j], sub: list[k] }; return; }
                            walk(list[k].children);
                            if (found) return;
                        }
                    }
                })(T.root[j].children);
                if (found) return found;
            }
        } else if (path.indexOf('pt:') === 0) {
            var pKey = path.slice(3);
            for (var m = 0; m < T.root.length; m++) {
                var fPt = null;
                (function walkPt(list, lastSub) {
                    for (var k = 0; k < list.length; k++) {
                        if (list[k].type === 'pt' && list[k].key === pKey) {
                            fPt = { node: list[k], parentList: list, index: k, cap: T.root[m], sub: lastSub };
                            return;
                        }
                        if (list[k].type === 'sub') {
                            walkPt(list[k].children, list[k]);
                            if (fPt) return;
                        }
                    }
                })(T.root[m].children, null);
                if (fPt) return fPt;
            }
        }
        return null;
    };

    T.limpiarPanelDerecho = function () {
        T.currentEditKey = null;
        T.currentG0 = [];
        T.currentG1 = [];
        T.currentG2 = [];
        $('#AR_CDCA, #AR_CA_DENO, #AR_CDSB, #AR_SB_DENO, #AR_CDPT, #AR_PT_DENO, #AR_PT_UMED, #AR_PT_NUMLIN, #AR_TX_DESC, #AR_TX_DESCINT, #AR_TX_DESCLI').val('');
        $('#AR_CA_COSTE, #AR_CA_COST_PO, #AR_CA_COST_D, #AR_CA_IMP, #AR_CA_MAR, #AR_SB_COSTE, #AR_SB_COST_PO, #AR_SB_COST_D, #AR_SB_IMP, #AR_SB_MAR, #AR_PT_UNI, #AR_PT_PVP, #AR_PT_COS, #AR_PT_COSTEIN, #AR_PT_COSTE, #AR_PT_COSTO, #AR_PT_COSTOT, #AR_PT_IMP, #AR_PT_MARG, #AR_MARGEN, #AR_APPPVP').val('0');
        $('#AR_C1, #AR_C2').prop('checked', false);
        T.renderG0();
        T.renderG1();
        T.renderG2();
    };

    T.guardaDatosNodoActual = function () {
        if (!T.currentEditKey || !T.dtAb[T.currentEditKey]) return;
        var ln = T.dtAb[T.currentEditKey];
        T.calculaPartidaActual();

        ln[8] = $('#AR_PT_DENO').val() || '';
        ln[1] = num($('#AR_PT_UNI').val());
        ln[22] = $('#AR_PT_UMED').val() || '';
        ln[2] = red($('#AR_PT_PVP').val(), 5);
        ln[4] = red($('#AR_PT_COS').val(), 5);
        ln[19] = parseInt($('#AR_TIVA').val() || 0, 10) || 0;
        ln[24] = $('#AR_C1').is(':checked') ? 1 : 0;
        ln[27] = $('#AR_C2').is(':checked') ? 1 : 0;
        ln[21] = ln[1]; // sincronizar mediciones coste si se edita cantidad

        // Descripción extendida
        var descLines = String($('#AR_TX_DESC').val() || '').replace(/\|/g, 'l').split('\n');
        ln[6] = JSON.stringify(descLines);

        // Composición G0
        ln[7] = EO.serializeCompos(T.currentG0);

        // Medición G1 & Gantt G2 & Comentarios
        ln[13] = JSON.stringify(T.currentG1 || []);
        ln[14] = JSON.stringify(T.currentG2 || []);
        ln[23] = JSON.stringify([String($('#AR_TX_DESCINT').val() || '')]);
        ln[26] = JSON.stringify([String($('#AR_TX_DESCLI').val() || '')]);

        T.dtAb[T.currentEditKey] = ln;
        T.calculaProyecto();
    };

    T.seleccionarNodoPorPath = function (path) {
        T.guardaDatosNodoActual();
        T.selectedPath = path;
        var info = T.encontrarNodoPorPath(path);
        T.selectedNode = info ? info.node : null;
        T.renderArbol();
        if (!info) {
            T.limpiarPanelDerecho();
            return;
        }
        T.cargarInfoNodo(info);
    };

    T.cargarInfoNodo = function (info) {
        var cap = info.cap;
        var sub = info.sub;
        var cdca = cap.id;
        var cdsb = sub ? sub.id : '';

        // Calcular totales de capítulo y subcapítulo
        var caImp = 0, caCos = 0, sbImp = 0, sbCos = 0;
        Object.values(T.dtAb).forEach(function (ln) {
            if (!ln || ln[5] !== cdca) return;
            var lImp = red(num(ln[1]) * num(ln[2]), 2);
            var lCos = red(num(ln[1]) * num(ln[4]), 2);
            caImp += lImp;
            caCos += lCos;
            if (cdsb) {
                var sbs = parseJsonSafe(ln[17], []);
                if (sbs.some(function (s) { return String(s[0]) === cdsb; })) {
                    sbImp += lImp;
                    sbCos += lCos;
                }
            }
        });

        var cind = EO.opciones[T.opc].cind || [];
        var pctInd = 0;
        for (var i = 0; i < 3 && i < cind.length; i++) pctInd += num(cind[i][0]);
        var caCostPo = red(caCos * pctInd / 100, 2);
        var sbCostPo = red(sbCos * pctInd / 100, 2);

        $('#AR_CDCA').val(cdca);
        $('#AR_CA_DENO').val(cap.deno);
        $('#AR_CA_COSTE').val(red(caCos, 2));
        $('#AR_CA_COST_PO').val(caCostPo);
        $('#AR_CA_COST_D').val(red(caCos + caCostPo, 2));
        $('#AR_CA_IMP').val(red(caImp, 2));
        $('#AR_CA_MAR').val(caCos > 0 ? red((caImp - caCos) / caCos * 100, 2) : (caImp > 0 ? 100 : 0));

        $('#AR_CDSB').val(cdsb);
        $('#AR_SB_DENO').val(sub ? sub.deno : '');
        $('#AR_SB_COSTE').val(red(sbCos, 2));
        $('#AR_SB_COST_PO').val(sbCostPo);
        $('#AR_SB_COST_D').val(red(sbCos + sbCostPo, 2));
        $('#AR_SB_IMP').val(red(sbImp, 2));
        $('#AR_SB_MAR').val(sbCos > 0 ? red((sbImp - sbCos) / sbCos * 100, 2) : (sbImp > 0 ? 100 : 0));

        if (info.node.type !== 'pt') {
            T.currentEditKey = null;
            $('#AR_CDPT, #AR_PT_DENO, #AR_PT_UMED, #AR_PT_NUMLIN, #AR_TX_DESC, #AR_TX_DESCINT, #AR_TX_DESCLI').val('');
            $('#AR_PT_UNI, #AR_PT_PVP, #AR_PT_COS, #AR_PT_COSTEIN, #AR_PT_COSTE, #AR_PT_COSTO, #AR_PT_COSTOT, #AR_PT_IMP, #AR_PT_MARG, #AR_MARGEN, #AR_APPPVP').val('0');
            T.currentG0 = []; T.currentG1 = []; T.currentG2 = [];
            T.renderG0(); T.renderG1(); T.renderG2();
            return;
        }

        var ln = T.dtAb[info.node.key];
        if (!ln) return;
        T.currentEditKey = info.node.key;

        $('#AR_CDPT').val(ln[0]);
        $('#AR_PT_DENO').val(ln[8] || ln[0]);
        $('#AR_PT_UNI').val(num(ln[1]));
        $('#AR_PT_UMED').val(ln[22] || ln[20] || '');
        $('#AR_PT_PVP').val(num(ln[2]));
        $('#AR_PT_COS').val(num(ln[4]));
        $('#AR_PT_NUMLIN').val(ln[25]);
        $('#AR_TIVA').val(String(ln[19] || 0));
        $('#AR_C1').prop('checked', ln[24] === 1);
        $('#AR_C2').prop('checked', ln[27] === 1);

        // Descripción extendida (puede venir lista JSON, Python repr o string '//')
        var dExt = String(ln[6] || '').split('|')[0];
        var dArr = parseJsonSafe(dExt, null);
        $('#AR_TX_DESC').val(dArr ? dArr.join('\n') : dExt.replace(/\/\//g, '\n'));

        var dInt = parseJsonSafe(ln[23], []);
        $('#AR_TX_DESCINT').val(Array.isArray(dInt) ? dInt.join('\n') : String(ln[23] || ''));
        var dCli = parseJsonSafe(ln[26], []);
        $('#AR_TX_DESCLI').val(Array.isArray(dCli) ? dCli.join('\n') : String(ln[26] || ''));

        T.currentG0 = EO.parseCompos(ln[7]);
        T.currentG1 = parseJsonSafe(ln[13], []);
        T.currentG2 = parseJsonSafe(ln[14], []);

        T.renderG0();
        T.renderG1();
        T.renderG2();
        T.calculaPartidaActual(true);
    };

    T.calculaPartidaActual = function (noSobreescribirPvt) {
        var uds = num($('#AR_PT_UNI').val());
        var g1Sum = T.currentG1.reduce(function (acc, m) { return acc + num(m[5]); }, 0);
        if (g1Sum !== 0 && g1Sum !== uds) {
            uds = red(g1Sum, 4);
            $('#AR_PT_UNI').val(uds);
        }

        var g0Cost = 0, g0Pvp = 0;
        T.currentG0.forEach(function (u) {
            var neto = num(u[3]) - num(u[3]) * num(u[10]) / 100;
            g0Cost += num(u[2]) * neto;
            g0Pvp += num(u[2]) * num(u[5]);
        });
        g0Cost = red(g0Cost, 5);
        g0Pvp = red(g0Pvp, 5);

        var pCos = num($('#AR_PT_COS').val());
        var pPvp = num($('#AR_PT_PVP').val());
        if (!noSobreescribirPvt) {
            if (pCos === 0 && g0Cost !== 0) { pCos = g0Cost; $('#AR_PT_COS').val(pCos); }
            if (pPvp === 0 && g0Pvp !== 0) { pPvp = g0Pvp; $('#AR_PT_PVP').val(pPvp); }
        }

        var cind = EO.opciones[T.opc].cind || [];
        var pctInd = 0;
        for (var i = 0; i < 3 && i < cind.length; i++) pctInd += num(cind[i][0]);
        var costInUni = red(pCos * pctInd / 100, 4);

        $('#AR_PT_COSTEIN').val(costInUni);
        $('#AR_PT_COSTE').val(red(uds * pCos, 2));
        $('#AR_PT_COSTO').val(red(uds * costInUni, 2));
        $('#AR_PT_COSTOT').val(red(uds * (pCos + costInUni), 2));
        $('#AR_PT_IMP').val(red(uds * pPvp, 2));

        var mar = pCos !== 0 ? red((pPvp - pCos) / pCos * 100, 2) : (pPvp > 0 ? 100 : 0);
        $('#AR_PT_MARG').val(mar);
        if (!$('#AR_MARGEN').is(':focus')) $('#AR_MARGEN').val(mar);
    };

    T.calculaProyecto = function () {
        var venta = 0, costeDir = 0, costeMo = 0;
        Object.values(T.dtAb).forEach(function (ln) {
            if (!ln || !ln[0]) return;
            var uds = num(ln[1]), pvp = num(ln[2]), dto = num(ln[3]), cos = num(ln[4]);
            venta += red(uds * (pvp - red(pvp * dto / 100, 5)), 2);
            costeDir += red(uds * cos, 2);

            var compos = EO.parseCompos(ln[7]);
            compos.forEach(function (u) {
                var uNeto = num(u[3]) - num(u[3]) * num(u[10]) / 100;
                // Si conocemos familia MO por cache o asumimos el de cabecera
                if (EO.articulosCache[u[0]] && EO.articulosCache[u[0]].es_mo) {
                    costeMo += red(uds * num(u[2]) * uNeto, 2);
                }
            });
        });

        var dtg = num($('#PC_DTG' + EO.sufijo(T.opc)).val());
        venta = red(venta - red(venta * dtg / 100, 2), 2);
        costeDir = red(costeDir, 2);

        var cind = EO.opciones[T.opc].cind || [];
        var costInd = 0;
        for (var i = 0; i < 3 && i < cind.length; i++) {
            costInd += costeDir * (num(cind[i][0]) / 100);
        }
        costInd = red(costInd, 2);
        var costTot = red(costeDir + costInd, 2);
        var marDir = costeDir > 0 ? red((venta - costeDir) / costeDir * 100, 2) : (venta > 0 ? 100 : 0);
        var marTot = costTot > 0 ? red((venta - costTot) / costTot * 100, 2) : (venta > 0 ? 100 : 0);
        var pmo = costeDir > 0 ? red((costeMo / costeDir) * 100, 2) : (EO.opciones[T.opc].pmo || 0);

        $('#tt-coste').text(fmtEur(costeDir));
        $('#tt-costein').text(fmtEur(costInd));
        $('#tt-costett').text(fmtEur(costTot));
        $('#tt-venta').text(fmtEur(venta));
        $('#tt-mar').text(fmtPct(marDir));
        $('#tt-tmar').text(fmtPct(marTot));
        $('#tt-pmo').text(fmtPct(pmo));
    };

    T.renderG0 = function () {
        var $tb = $('#arbol-g0-tbody').empty();
        if (!T.currentG0.length) {
            $tb.html('<tr><td colspan="12" class="text-center text-muted">Partida sin descomposición (unitarios).</td></tr>');
            return;
        }
        T.currentG0.forEach(function (u, idx) {
            var neto = red(num(u[3]) - num(u[3]) * num(u[10]) / 100, 5);
            var totC = red(num(u[2]) * neto, 2);
            var totV = red(num(u[2]) * num(u[5]), 2);
            $tb.append(
                '<tr>' +
                '<td><b>' + esc(u[0]) + '</b></td>' +
                '<td><input type="text" class="form-control input-sm g0-inp" data-idx="' + idx + '" data-col="9" value="' + esc(u[9] || u[0]) + '"></td>' +
                '<td><input type="text" class="form-control input-sm g0-inp" style="width:62px;" data-idx="' + idx + '" data-col="1" value="' + esc(u[1]) + '"></td>' +
                '<td><input type="number" step="0.0001" class="form-control input-sm text-right g0-inp" style="width:72px;" data-idx="' + idx + '" data-col="2" value="' + num(u[2]) + '"></td>' +
                '<td><input type="number" step="0.0001" class="form-control input-sm text-right g0-inp" style="width:78px;" data-idx="' + idx + '" data-col="3" value="' + num(u[3]) + '"></td>' +
                '<td><input type="number" step="0.01" class="form-control input-sm text-right g0-inp" style="width:62px;" data-idx="' + idx + '" data-col="10" value="' + num(u[10]) + '"></td>' +
                '<td class="text-right">' + red(neto, 2) + '</td>' +
                '<td class="text-right">' + red(totC, 2) + '</td>' +
                '<td><input type="number" step="0.01" class="form-control input-sm text-right g0-inp" style="width:65px;" data-idx="' + idx + '" data-col="4" value="' + red(u[4], 2) + '"></td>' +
                '<td><input type="number" step="0.0001" class="form-control input-sm text-right g0-inp" style="width:78px;" data-idx="' + idx + '" data-col="5" value="' + num(u[5]) + '"></td>' +
                '<td class="text-right"><b>' + red(totV, 2) + '</b></td>' +
                '<td><button type="button" class="btn btn-xs btn-danger g0-del" data-idx="' + idx + '"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                '</tr>'
            );
        });
    };

    T.renderG1 = function () {
        var $tb = $('#arbol-g1-tbody').empty();
        $('#badge-med-count').text(T.currentG1.length);
        var sumU = 0, sumP = 0;
        if (!T.currentG1.length) {
            $tb.html('<tr><td colspan="7" class="text-center text-muted">Sin líneas de medición detallada.</td></tr>');
        } else {
            T.currentG1.forEach(function (m, idx) {
                sumU += num(m[1]);
                sumP += num(m[5]);
                $tb.append(
                    '<tr>' +
                    '<td><input type="text" class="form-control input-sm g1-inp" data-idx="' + idx + '" data-col="0" value="' + esc(m[0] || '') + '"></td>' +
                    '<td><input type="number" step="0.0001" class="form-control input-sm text-right g1-inp" data-idx="' + idx + '" data-col="1" value="' + num(m[1]) + '"></td>' +
                    '<td><input type="number" step="0.0001" class="form-control input-sm text-right g1-inp" data-idx="' + idx + '" data-col="2" value="' + num(m[2]) + '"></td>' +
                    '<td><input type="number" step="0.0001" class="form-control input-sm text-right g1-inp" data-idx="' + idx + '" data-col="3" value="' + num(m[3]) + '"></td>' +
                    '<td><input type="number" step="0.0001" class="form-control input-sm text-right g1-inp" data-idx="' + idx + '" data-col="4" value="' + num(m[4]) + '"></td>' +
                    '<td class="text-right"><b>' + red(m[5], 4) + '</b></td>' +
                    '<td><button type="button" class="btn btn-xs btn-danger g1-del" data-idx="' + idx + '"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                    '</tr>'
                );
            });
        }
        $('#g1-sum-uds').text(red(sumU, 4));
        $('#g1-sum-parcial').text(red(sumP, 4));
    };

    T.renderG2 = function () {
        var $tb = $('#arbol-g2-tbody').empty();
        $('#badge-gantt-count').text(T.currentG2.length);
        var sumD = 0;
        if (!T.currentG2.length) {
            $tb.html('<tr><td colspan="5" class="text-center text-muted">Sin tareas de Gantt planificadas.</td></tr>');
        } else {
            T.currentG2.forEach(function (g, idx) {
                sumD += parseInt(g[1] || 0, 10) || 0;
                $tb.append(
                    '<tr>' +
                    '<td><input type="text" placeholder="dd/mm/aaaa" class="form-control input-sm g2-inp" data-idx="' + idx + '" data-col="0" value="' + esc(g[0] || '') + '"></td>' +
                    '<td><input type="number" class="form-control input-sm text-right g2-inp" data-idx="' + idx + '" data-col="1" value="' + (parseInt(g[1] || 0, 10) || 0) + '"></td>' +
                    '<td><input type="text" placeholder="dd/mm/aaaa" class="form-control input-sm g2-inp" data-idx="' + idx + '" data-col="2" value="' + esc(g[2] || '') + '"></td>' +
                    '<td><input type="text" class="form-control input-sm g2-inp" data-idx="' + idx + '" data-col="3" value="' + esc(g[3] || '') + '"></td>' +
                    '<td><button type="button" class="btn btn-xs btn-danger g2-del" data-idx="' + idx + '"><i class="glyphicon glyphicon-trash"></i></button></td>' +
                    '</tr>'
                );
            });
        }
        $('#g2-sum-dias').text(sumD);
    };

    // Recorre el árbol en orden visual, renumera multinivel (01.01.01) y actualiza subcapítulos [17] y orden [12]
    T.exportarLineasOrdenadasYRenumeradas = function () {
        T.guardaDatosNodoActual();
        var lnaOut = [];

        function rec(list, cdca, subTrail, prefixArr) {
            var subSeq = 0;
            var ptSeq = 0;
            list.forEach(function (item) {
                if (item.type === 'sub') {
                    subSeq++;
                    var newPref = prefixArr.concat([subSeq]);
                    var subOrdenStr = newPref.map(function (n) { return String(n).padStart(2, '0'); }).join('.');
                    var newTrail = subTrail.concat([[item.id, item.parentId || cdca, item.deno, subOrdenStr]]);
                    rec(item.children, cdca, newTrail, newPref);
                } else if (item.type === 'pt') {
                    ptSeq++;
                    var ln = T.dtAb[item.key];
                    if (!ln) return;
                    var ptOrden = prefixArr.concat([ptSeq]).map(function (n) { return String(n).padStart(2, '0'); }).join('.');
                    ln[5] = cdca;
                    ln[12] = ptOrden;
                    ln[17] = JSON.stringify(subTrail);
                    lnaOut.push(ln);
                }
            });
        }

        T.root.forEach(function (cap, idx) {
            rec(cap.children, cap.id, [], [idx + 1]);
        });
        return lnaOut;
    };

    T.abrirSelector = function (tipo, titulo, callback) {
        T.selectorCallback = callback;
        $('#arbol-sel-titulo').text(titulo);
        $('#arbol-sel-filtro').val('');
        $('#arbol-sel-tbody').html('<tr><td colspan="4" class="text-center text-muted">Cargando...</td></tr>');
        $('#modal-arbol-selector').modal('show');

        var cargarLista = function (filtro) {
            if (tipo === 'capitulos') {
                var $tb = $('#arbol-sel-tbody').empty();
                Object.keys(EO.capitulos).sort().forEach(function (k) {
                    var deno = EO.capitulos[k] || '';
                    if (filtro && k.toLowerCase().indexOf(filtro) < 0 && deno.toLowerCase().indexOf(filtro) < 0) return;
                    $tb.append('<tr class="arbol-sel-row" style="cursor:pointer;" data-id="' + esc(k) + '"><td><b>' + esc(k) + '</b></td><td>' + esc(deno) + '</td><td></td><td></td></tr>');
                });
                return;
            }
            var preguntas = filtro ? [['AR_DENO', '*?', filtro]] : [];
            $.ajax({
                type: 'POST',
                url: '/obtener_registros_preguntas_orden/articulos/' + encodeURIComponent(JSON.stringify(preguntas)) + '/[]/' + encodeURIComponent('0 AR_DENO AR_PVP AR_PCO')
            }).done(function (res) {
                var regs = (res && res.registros) || [];
                var $tb = $('#arbol-sel-tbody').empty();
                if (!regs.length) {
                    $tb.html('<tr><td colspan="4" class="text-center text-muted">Sin resultados</td></tr>');
                    return;
                }
                regs.slice(0, 150).forEach(function (r) {
                    var rid = r.id || r['0'] || '';
                    $tb.append(
                        '<tr class="arbol-sel-row" style="cursor:pointer;" data-id="' + esc(rid) + '">' +
                        '<td><b>' + esc(rid) + '</b></td>' +
                        '<td>' + esc(r.AR_DENO || '') + '</td>' +
                        '<td class="text-right">' + fmtEur(r.AR_PVP || 0) + '</td>' +
                        '<td class="text-right">' + fmtEur(r.AR_PCO || 0) + '</td></tr>'
                    );
                });
            });
        };

        $('#arbol-sel-btn-buscar').off('click').on('click', function () {
            cargarLista($('#arbol-sel-filtro').val().trim().toLowerCase());
        });
        $('#arbol-sel-filtro').off('keypress').on('keypress', function (e) {
            if (e.which === 13) { e.preventDefault(); $('#arbol-sel-btn-buscar').click(); }
        });
        cargarLista('');
    };

    T.volcarYGuardarDesdeArbol = function (cerrarAlTerminar) {
        var nuevasLineas = T.exportarLineasOrdenadasYRenumeradas();
        EO.opciones[T.opc].lna = nuevasLineas;
        EO.recalcularOpcion(T.opc);
        EO.renderTablaDetalle(T.opc);

        EO.guardarEstudio(function () {
            if (cerrarAlTerminar) {
                $('#modal-arbol-ppto').modal('hide');
            } else {
                T.abrir(T.opc);
            }
        });
    };

    // =========================================================================
    // EVENTOS DE INTERFAZ
    // =========================================================================
    $(document).ready(function () {
        sessionStorage.entidad = 'presupuestos';
        EO.bootstrap();

        $(document).on('registro:cargado', function (e, reg, entidad) {
            if (entidad === 'presupuestos' && reg && (reg.id || reg['0']) && !EO.loadingRecord) {
                EO.cargarRegistroLimpio(reg.id || reg['0']);
            }
        });

        $('#form-presupuestos').on('change input', 'input, select, textarea', function () {
            if (!EO.loadingRecord) EO.dirty = true;
        });

        $('#PC_TIPC').on('change', function () {
            EO.actualizarSelectorTipoCliente($(this).val(), false);
        });

        $('#PC_CART').on('change', function () {
            var val = $(this).val();
            if (!val || $('#PC_CAR').val().trim() !== '') return;
            $.ajax({
                type: 'POST',
                url: '/obtener_registros_preguntas_orden/fcartas/' + encodeURIComponent(JSON.stringify([['0', '=', val]])) + '/[]/' + encodeURIComponent('0 FA_TXT')
            }).done(function (res) {
                if (res && res.registros && res.registros[0]) {
                    $('#PC_CAR').val(res.registros[0].FA_TXT || '');
                }
            });
        });

        $('#eo-opt-tabs a[data-toggle="tab"], #eo-det-tabs a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            EO.activeOpc = $(e.target).data('opc') || 'A';
        });

        $('.eo-recalc-trigger').on('change blur', function () {
            EO.recalcularOpcion($(this).data('opc'));
        });

        $('.eo-pgf-trigger').on('change blur', function () {
            var opc = $(this).data('opc');
            var suf = EO.sufijo(opc);
            var bru = num($('#PC_BRU' + suf).val());
            var dtg = num($('#PC_DTG' + suf).val());
            var dtp = num($('#PC_DTP' + suf).val());
            var pgf = num($(this).val());
            var netoBase = bru - red(bru * dtg / 100, 2);
            netoBase -= red(netoBase * dtp / 100, 2);
            $('#PC_GFIN' + suf).val(red(netoBase * pgf / 100, 2));
            EO.recalcularOpcion(opc);
        });

        $('.eo-btn-copiar-opc').on('click', function () {
            var dest = $(this).data('destino');
            var orig = dest === 'B' ? 'A' : 'B';
            var sOrig = EO.sufijo(orig);
            var sDest = EO.sufijo(dest);
            if (!confirm('¿Copiar líneas y condiciones de la Opción ' + orig + ' a la Opción ' + dest + '?')) return;
            EO.opciones[dest].lna = EO.opciones[orig].lna.map(function (r) { return r.slice(); });
            EO.opciones[dest].cind = JSON.parse(JSON.stringify(EO.opciones[orig].cind || []));
            ['FP', 'DTG', 'DTP', 'PGF', 'GFIN', 'CTR', 'DSC', 'OBS'].forEach(function (c) {
                $('#PC_' + c + sDest).val($('#PC_' + c + sOrig).val());
            });
            $('#FP_DENO' + sDest).val($('#FP_DENO' + sOrig).val());
            EO.recalcularOpcion(dest);
            EO.renderTablaDetalle(dest);
            EO.dirty = true;
        });

        $('#btn-guardar-estudio').on('click', function () {
            EO.guardarEstudio();
        });

        $('#btn-borrar-estudio').on('click', function (e) {
            e.preventDefault();
            var id = ($('#id').val() || '').trim();
            if (!id) { EO.mostrarAlerta('No hay ningún Estudio cargado para borrar.', 'warning'); return; }
            if ($('#PC_OBR').val().trim() !== '') {
                EO.mostrarAlerta('No se puede borrar el Estudio porque está vinculado a la Obra ' + $('#PC_OBR').val() + '.', 'danger'); return;
            }
            var est = $('#PC_EST').val();
            if (est === 'AC' || est === 'NA') {
                EO.mostrarAlerta('No se puede eliminar un Estudio en estado ' + est + '.', 'danger'); return;
            }
            if (!confirm('¿Desea eliminar permanentemente el Estudio Obra ' + id + ' y su documentación adjunta?')) return;
            window.location.href = '/borrar_en_presupuestos/' + encodeURIComponent(id);
        });

        $('#btn-duplicar-estudio').on('click', function () {
            var id = ($('#id').val() || '').trim();
            if (!id) { EO.mostrarAlerta('Carga un Estudio Obra antes de duplicar.', 'warning'); return; }
            if (EO.dirty) { EO.mostrarAlerta('Guarda los cambios antes de duplicar.', 'warning'); return; }
            if (!confirm('¿Duplicar el Estudio ' + id + ' en un nuevo registro?')) return;
            $.post('/presupuestos/duplicar/' + encodeURIComponent(id)).done(function (res) {
                if (res && res.ok && res.registro) {
                    EO.aplicarRegistroEnFormulario(res.registro);
                    EO.mostrarAlerta(res.msg, 'success');
                } else {
                    EO.mostrarAlerta((res && res.msg) || 'No se pudo duplicar.', 'danger');
                }
            }).fail(function (xhr) {
                EO.mostrarAlerta((xhr.responseJSON && xhr.responseJSON.msg) || 'Error al duplicar.', 'danger');
            });
        });

        $('#btn-revisar-estudio').on('click', function () {
            var id = ($('#id').val() || '').trim();
            if (!id) { EO.mostrarAlerta('Carga un Estudio Obra antes de revisar.', 'warning'); return; }
            if (EO.dirty) { EO.mostrarAlerta('Guarda el estudio antes de generar una revisión.', 'warning'); return; }
            if (!EO.opciones.C.lna.length) {
                EO.mostrarAlerta('Aún tienes la Opción C vacía; utilízala antes de crear una revisión.', 'warning'); return;
            }
            if (!confirm('¿Generar una nueva Revisión promocionando Opción C → Opción A?')) return;
            $.post('/presupuestos/revisar/' + encodeURIComponent(id)).done(function (res) {
                if (res && res.ok && res.registro) {
                    EO.aplicarRegistroEnFormulario(res.registro);
                    EO.mostrarAlerta(res.msg, 'success');
                } else {
                    EO.mostrarAlerta((res && res.msg) || 'No se pudo revisar.', 'danger');
                }
            }).fail(function (xhr) {
                EO.mostrarAlerta((xhr.responseJSON && xhr.responseJSON.msg) || 'Error al revisar.', 'danger');
            });
        });

        $('#btn-ir-urev').on('click', function () {
            var id = ($('#id').val() || '').trim();
            if (!id) return;
            $.get('/presupuestos/ultima-revision/' + encodeURIComponent(id)).done(function (res) {
                if (res && res.ok && res.ultimo_id) EO.cargarRegistroLimpio(res.ultimo_id);
            });
        });

        // Cambiar Estado modal
        $('#btn-cambiar-estado').on('click', function () {
            var id = ($('#id').val() || '').trim();
            if (!id) { EO.mostrarAlerta('Guarda primero el estudio para cambiar su estado.', 'warning'); return; }
            if ($('#PC_EST').val() === 'AC') {
                EO.mostrarAlerta('El estudio está Aceptado (AC); duplícalo para trabajar una nueva versión.', 'warning'); return;
            }
            var cur = $('#PC_EST').val() || 'CF';
            $('#EST_NUEVO').val(cur === 'AC' ? 'PS' : cur).trigger('change');
            $('#EST_MOTIVO').val($('#PC_MOT').val() || '');
            $('#modal-cambio-estado').modal('show');
        });
        $('#EST_NUEVO').on('change', function () {
            $('#grupo-motivo-rechazo').toggle($(this).val() === 'NA');
        });
        $('#btn-confirmar-estado').on('click', function () {
            var id = ($('#id').val() || '').trim();
            $.post('/presupuestos/cambiar-estado/' + encodeURIComponent(id), {
                estado: $('#EST_NUEVO').val(),
                motivo: $('#EST_MOTIVO').val()
            }).done(function (res) {
                if (res && res.ok && res.registro) {
                    $('#modal-cambio-estado').modal('hide');
                    EO.aplicarRegistroEnFormulario(res.registro);
                    EO.mostrarAlerta(res.msg, 'success');
                } else {
                    alert((res && res.msg) || 'No se pudo cambiar el estado.');
                }
            }).fail(function (xhr) {
                alert((xhr.responseJSON && xhr.responseJSON.msg) || 'Error al cambiar estado.');
            });
        });

        // Coeficientes Indirectos Modal (dl-coeficientes)
        $('.eo-btn-coeficientes').on('click', function () {
            var opc = $(this).data('opc');
            EO.coefOpc = opc;
            var suf = EO.sufijo(opc);
            var coste = num($('#PC_COV' + suf).val());
            var venta = num($('#PC_BRU' + suf).val());
            $('#coef-opcion-lbl').text('Opción ' + opc);
            $('#COEF_BASE_COSTE').val(red(coste, 2));
            $('#COEF_BASE_VENTA').val(red(venta, 2));

            var cind = EO.opciones[opc].cind || [];
            var $tb = $('#coef-tbody').empty();
            for (var i = 0; i < 6; i++) {
                var pct = cind[i] ? num(cind[i][0]) : 0;
                var imp = cind[i] ? num(cind[i][1]) : 0;
                $tb.append(
                    '<tr><td>' + esc(CIND_LABELS[i]) + '</td>' +
                    '<td><input type="number" step="0.01" class="form-control input-sm text-right coef-pct" data-i="' + i + '" value="' + pct + '"></td>' +
                    '<td><input type="number" step="0.01" class="form-control input-sm text-right coef-imp" data-i="' + i + '" value="' + imp + '"' + (i < 5 ? ' readonly' : '') + '></td></tr>'
                );
            }
            $('#modal-coeficientes').modal('show');
        });
        $(document).on('input', '.coef-pct', function () {
            var c = num($('#COEF_BASE_COSTE').val());
            var v = num($('#COEF_BASE_VENTA').val());
            for (var i = 0; i < 5; i++) {
                var pct = num($('.coef-pct[data-i="' + i + '"]').val());
                var base = i < 3 ? c : v;
                $('.coef-imp[data-i="' + i + '"]').val(red(pct * base / 100, 2));
            }
            var vGG = v + num($('.coef-imp[data-i="3"]').val()) + num($('.coef-imp[data-i="4"]').val());
            var pctB = num($('.coef-pct[data-i="5"]').val());
            $('.coef-imp[data-i="5"]').val(red(pctB * vGG / 100, 2));
        });
        $(document).on('input', '.coef-imp[data-i="5"]', function () {
            var v = num($('#COEF_BASE_VENTA').val());
            var vGG = v + num($('.coef-imp[data-i="3"]').val()) + num($('.coef-imp[data-i="4"]').val());
            var impB = num($(this).val());
            $('.coef-pct[data-i="5"]').val(vGG !== 0 ? red((impB / vGG) * 100, 2) : 0);
        });
        $('#btn-adj-directa').on('click', function () {
            var v = num($('#COEF_BASE_VENTA').val());
            var vGG = v + num($('.coef-imp[data-i="3"]').val()) + num($('.coef-imp[data-i="4"]').val());
            var cur = red(vGG + num($('.coef-imp[data-i="5"]').val()), 2);
            var nv = prompt('Introduce el importe total de Adjudicación (€):', String(cur));
            if (nv === null) return;
            var dif = num(nv) - vGG;
            $('.coef-imp[data-i="5"]').val(red(dif, 2)).trigger('input');
        });
        $('#btn-aplicar-coef').on('click', function () {
            var arr = [];
            for (var i = 0; i < 6; i++) {
                arr.push([num($('.coef-pct[data-i="' + i + '"]').val()), num($('.coef-imp[data-i="' + i + '"]').val())]);
            }
            EO.opciones[EO.coefOpc].cind = arr;
            EO.recalcularOpcion(EO.coefOpc);
            EO.dirty = true;
            $('#modal-coeficientes').modal('hide');
        });

        // Aplicar Costes Detallados sobre opción
        $('#btn-aplicar-cdet').on('click', function () {
            var opc = $('#CDET_OPC_APLICAR').val();
            var coefs = [];
            for (var i = 0; i < 6; i++) coefs.push(num($('#CDET_' + i).val(), 1));
            var ccor = num($('#PC_CCOR').val(), 1);
            EO.cdet = [coefs];
            EO.opciones[opc].lna.forEach(function (ln) {
                if (ln[24] === 1) return; // Respeta PVP Manual
                var cDet = parseJsonSafe(ln[18], [0, 0, 0, 0, 0, 0]);
                var pCos = red(ln[4], 2), inc = 0;
                for (var j = 0; j < 6; j++) {
                    if (num(cDet[j]) !== 0) inc += red((coefs[j] - 1) * num(cDet[j]), 2);
                }
                ln[2] = red((pCos + inc) * ccor, 2);
            });
            EO.recalcularOpcion(opc);
            EO.renderTablaDetalle(opc);
            EO.dirty = true;
            EO.mostrarAlerta('Coeficientes de Costes Detallados aplicados a Opción ' + opc + '.', 'info');
        });

        // Familias Coste
        $('#btn-generar-fdc').on('click', function () {
            ['A', 'B', 'C'].forEach(function (opc) {
                var prev = {};
                (EO.fdc[opc] || []).forEach(function (r) { prev[r[0] + '|' + r[1]] = r[2]; });
                EO.fdc[opc] = (EO.opciones[opc].lna || []).map(function (ln) {
                    return [ln[5], ln[0], prev[ln[5] + '|' + ln[0]] || '', String(ln[25] || '')];
                });
            });
            EO.renderFdc();
            EO.dirty = true;
        });
        $(document).on('change', '.fdc-select', function () {
            var opc = $(this).data('opc'), idx = parseInt($(this).data('idx'), 10);
            if (EO.fdc[opc] && EO.fdc[opc][idx]) {
                EO.fdc[opc][idx][2] = $(this).val();
                EO.dirty = true;
            }
        });

        // Documentación
        $('#btn-subir-doc').on('click', function () {
            var id = ($('#id').val() || '').trim();
            var f = $('#eo-doc-file')[0].files[0];
            if (!id || !f) { alert('Selecciona un archivo y asegúrate de tener guardado el Estudio.'); return; }
            var fd = new FormData();
            fd.append('fichero', f);
            $.ajax({ type: 'POST', url: '/presupuestos/documentos/' + encodeURIComponent(id), data: fd, processData: false, contentType: false })
                .done(function (res) {
                    if (res && res.ok) { $('#eo-doc-file').val(''); EO.cargarDocumentos(id); }
                    else alert((res && res.msg) || 'No se pudo subir el documento.');
                });
        });
        $(document).on('click', '.btn-del-doc', function () {
            var id = $(this).data('id'), doc = $(this).data('doc');
            if (!confirm('¿Eliminar el documento ' + doc + '?')) return;
            $.ajax({ type: 'DELETE', url: '/presupuestos/documentos/' + encodeURIComponent(id) + '/' + encodeURIComponent(doc) })
                .done(function () { EO.cargarDocumentos(id); });
        });

        // Impresión PDF
        $('#btn-abrir-imprimir').on('click', function () {
            var id = ($('#id').val() || '').trim();
            if (!id) { EO.mostrarAlerta('Guarda el Estudio Obra antes de imprimir.', 'warning'); return; }
            if (EO.dirty) { EO.mostrarAlerta('Guarda los cambios pendientes antes de imprimir.', 'warning'); return; }
            $('#IMP_ID').val(id);
            $('#IMP_OPCION').val(EO.activeOpc || 'A').trigger('change');
            $('#modal-imprimir-estudio').modal('show');
        });
        $('#IMP_OPCION').on('change', function () {
            var opc = $(this).val();
            var hayNI = (EO.opciones[opc].lna || []).some(function (l) { return l[27] === 1; });
            $('#imp-aviso-noimp').toggle(hayNI);
        });

        // =====================================================================
        // EVENTOS DEL MODAL DL-ARBOL-PPTO
        // =====================================================================
        $('#btn-abrir-arbol, .eo-btn-open-tree').on('click', function () {
            var opc = $(this).data('opc') || EO.activeOpc || 'A';
            T.abrir(opc);
        });

        $(document).on('click', '.arbol-node', function () {
            T.seleccionarNodoPorPath($(this).data('path'));
        });

        $('#arbol-btn-add-cap').on('click', function () {
            T.abrirSelector('capitulos', 'Añadir Capítulo al Árbol', function (cdca) {
                var ya = T.root.some(function (c) { return c.id === cdca; });
                if (ya) { alert('El capítulo ' + cdca + ' ya existe en este estudio.'); return; }
                T.guardaDatosNodoActual();
                var cap = { type: 'cap', id: cdca, deno: EO.capitulos[cdca] || ('Cap. ' + cdca), children: [], subMap: {} };
                T.root.push(cap);
                T.renderArbol();
                T.seleccionarNodoPorPath('cap:' + cdca);
            });
        });

        $('#arbol-btn-add-sub').on('click', function () {
            var info = T.encontrarNodoPorPath(T.selectedPath);
            if (!info || (info.node.type !== 'cap' && info.node.type !== 'sub')) {
                alert('Selecciona un Capítulo o Subcapítulo para insertar dentro un nuevo Subcapítulo.');
                return;
            }
            var deno = prompt('Denominación del nuevo Subcapítulo:');
            if (!deno || !deno.trim()) return;
            T.guardaDatosNodoActual();
            var cap = info.cap;
            var seq = Object.keys(cap.subMap).length + 1;
            var cdsub = (info.node.id || cap.id) + '_' + String(seq).padStart(3, '0');
            while (cap.subMap[cdsub]) { seq++; cdsub = (info.node.id || cap.id) + '_' + String(seq).padStart(3, '0'); }
            var subNode = { type: 'sub', id: cdsub, cdca: cap.id, parentId: info.node.id, deno: deno.trim(), children: [] };
            cap.subMap[cdsub] = subNode;
            info.node.children.push(subNode);
            T.renderArbol();
            T.seleccionarNodoPorPath('sub:' + cap.id + ':' + cdsub);
        });

        $('#btn-rename-sub').on('click', function () {
            var info = T.encontrarNodoPorPath(T.selectedPath);
            if (!info || info.node.type !== 'sub') { alert('Selecciona un Subcapítulo en el árbol para renombrarlo.'); return; }
            var nv = prompt('Nuevo nombre del Subcapítulo:', info.node.deno);
            if (!nv || !nv.trim()) return;
            info.node.deno = nv.trim();
            $('#AR_SB_DENO').val(info.node.deno);
            T.renderArbol();
        });

        $('#arbol-btn-add-pt, #btn-lookup-pt').on('click', function () {
            var info = T.encontrarNodoPorPath(T.selectedPath);
            if (!info) { alert('Selecciona primero un Capítulo, Subcapítulo o Partida en el árbol.'); return; }
            T.abrirSelector('articulos', 'Insertar Partida en Capítulo ' + info.cap.id, function (cdpt) {
                $.post('/presupuestos/articulo-precio', {
                    cdpt: cdpt,
                    ccl: $('#PC_CCL').val(),
                    tipc: $('#PC_TIPC').val() || 'C',
                    fecha: $('#PC_FEC').val(),
                    uds: 1
                }).done(function (res) {
                    if (!res || !res.ok || !res.articulo) { alert((res && res.msg) || 'No se pudo leer el artículo.'); return; }
                    var art = res.articulo;
                    T.guardaDatosNodoActual();
                    T.maxNumLinea++;
                    var newNumLin = T.maxNumLinea;
                    var ln = EO.lineaVacia28(art.id, info.cap.id, newNumLin);
                    ln[1] = 1;
                    ln[21] = 1;
                    ln[2] = num(art.AR_PVP);
                    ln[3] = num(art.dto_cli);
                    ln[4] = num(art.AR_PCO);
                    ln[6] = JSON.stringify(Array.isArray(art.AR_DSL) ? art.AR_DSL : []);
                    ln[8] = art.AR_DENO || art.id;
                    ln[9] = num(art.AR_PTA);
                    ln[10] = num(art.AR_DTO);
                    ln[11] = num(art.AR_MAR);
                    ln[16] = art.AR_PRV || '';
                    ln[19] = parseInt(art.AR_TIVA || 0, 10) || 0;
                    ln[20] = art.AR_FMV || '';
                    ln[22] = art.AR_FMV || '';

                    var uniList = (art.unitarios || []).map(function (u) {
                        EO.articulosCache[u.cdar] = EO.articulosCache[u.cdar] || {
                            es_mo: EO.familiasMo.indexOf(art.AR_GRP) >= 0 || EO.familiasMo.indexOf(art.AR_FAM) >= 0
                        };
                        return [u.cdar, u.cdprv, u.uds, u.coste, u.margen, u.pvp, u.tarifa, u.ar_dto, u.ar_mar, u.deno_comodin || u.deno, u.dto];
                    });
                    ln[7] = EO.serializeCompos(uniList);

                    var key = EO.keyLinea(info.cap.id, art.id, newNumLin);
                    T.dtAb[key] = ln;
                    var ptNode = { type: 'pt', cdca: info.cap.id, cdpt: art.id, numLinea: newNumLin, key: key };
                    var targetList = info.node.type === 'pt' ? info.parentList : info.node.children;
                    targetList.push(ptNode);

                    T.renderArbol();
                    T.seleccionarNodoPorPath('pt:' + key);
                    T.calculaProyecto();
                });
            });
        });

        $(document).on('click', '.arbol-sel-row', function () {
            var id = $(this).data('id');
            $('#modal-arbol-selector').modal('hide');
            if (typeof T.selectorCallback === 'function') T.selectorCallback(String(id));
        });

        $('#arbol-btn-del-rama').on('click', function () {
            var info = T.encontrarNodoPorPath(T.selectedPath);
            if (!info) { alert('Selecciona un Capítulo, Subcapítulo o Partida para eliminar.'); return; }
            var label = info.node.type === 'cap' ? ('el Capítulo ' + info.cap.id) : (info.node.type === 'sub' ? ('el Subcapítulo ' + info.node.deno) : ('la Partida ' + info.node.cdpt));
            if (!confirm('¿Eliminar ' + label + ' y todo su contenido?')) return;

            function delRec(node) {
                if (node.type === 'pt') delete T.dtAb[node.key];
                else if (node.children) node.children.forEach(delRec);
            }
            delRec(info.node);
            info.parentList.splice(info.index, 1);
            T.selectedPath = null;
            T.selectedNode = null;
            T.limpiarPanelDerecho();
            T.renderArbol();
            T.calculaProyecto();
        });

        function moverRama(delta) {
            var info = T.encontrarNodoPorPath(T.selectedPath);
            if (!info) return;
            var nuevaPos = info.index + delta;
            if (nuevaPos < 0 || nuevaPos >= info.parentList.length) return;
            var tmp = info.parentList[info.index];
            info.parentList[info.index] = info.parentList[nuevaPos];
            info.parentList[nuevaPos] = tmp;
            T.renderArbol();
        }
        $('#arbol-btn-up').on('click', function () { moverRama(-1); });
        $('#arbol-btn-down').on('click', function () { moverRama(1); });

        $('#arbol-btn-toggle-noimp').on('click', function () {
            var info = T.encontrarNodoPorPath(T.selectedPath);
            if (!info) return;
            var nuevoVal = null;
            function toggleRec(n) {
                if (n.type === 'pt' && T.dtAb[n.key]) {
                    if (nuevoVal === null) nuevoVal = T.dtAb[n.key][27] === 1 ? 0 : 1;
                    T.dtAb[n.key][27] = nuevoVal;
                } else if (n.children) n.children.forEach(toggleRec);
            }
            toggleRec(info.node);
            if (info.node.type === 'pt') $('#AR_C2').prop('checked', nuevoVal === 1);
            T.renderArbol();
        });

        // Edición en vivo de campos de partida
        $('#AR_PT_DENO').on('input', function () {
            if (T.currentEditKey && T.dtAb[T.currentEditKey]) {
                T.dtAb[T.currentEditKey][8] = $(this).val();
                T.renderArbol();
            }
        });
        $('#AR_PT_UNI').on('change blur', function () {
            var g1Sum = T.currentG1.reduce(function (a, m) { return a + num(m[5]); }, 0);
            if (g1Sum !== 0 && num($(this).val()) !== red(g1Sum, 4)) {
                alert('La cantidad debe coincidir con la suma de mediciones (' + red(g1Sum, 4) + ').');
                $(this).val(red(g1Sum, 4));
            }
            T.calculaPartidaActual(true);
            T.guardaDatosNodoActual();
            T.renderArbol();
        });
        $('#AR_PT_PVP').on('change blur', function () {
            if (T.currentG0.length > 0) {
                var g0Pvp = T.currentG0.reduce(function (a, u) { return a + num(u[2]) * num(u[5]); }, 0);
                if (red(g0Pvp, 2) !== 0 && red(num($(this).val()), 2) !== red(g0Pvp, 2)) {
                    alert('No puedes modificar el PVP directamente si la partida tiene descompuesto. Modifica los unitarios o usa Aplicar Margen / Absoluto.');
                    $(this).val(red(g0Pvp, 5));
                    return;
                }
            }
            T.calculaPartidaActual(true);
            T.guardaDatosNodoActual();
            T.renderArbol();
        });
        $('#AR_PT_COS').on('change blur', function () {
            T.calculaPartidaActual(true);
            T.guardaDatosNodoActual();
        });

        // Aplicar Margen / Absoluto (a_aplica_margen)
        $('#arbol-btn-app-margen').on('click', function () {
            var margen = num($('#AR_MARGEN').val());
            var absoluto = num($('#AR_APPPVP').val());
            var pCos = num($('#AR_PT_COS').val());
            var uds = num($('#AR_PT_UNI').val());
            if (!T.currentG0.length && absoluto > 0) {
                alert('Sin descompuesto, modifica directamente el campo P.V.P.');
                return;
            }
            if (absoluto > 0 && T.currentG0.length) {
                var totCosUni = 0;
                T.currentG0.forEach(function (u) {
                    var neto = num(u[3]) - num(u[3]) * num(u[10]) / 100;
                    totCosUni += red(num(u[2]) * neto, 5);
                });
                if (totCosUni <= 0) { alert('Coste total de unitarios es 0; no se puede calcular margen sobre absoluto.'); return; }
                margen = red((absoluto - totCosUni) / totCosUni * 100, 5);
                pCos = red(totCosUni, 5);
                $('#AR_PT_COS').val(pCos);
                $('#AR_MARGEN').val(red(margen, 2));
            }
            T.currentG0.forEach(function (u) {
                var neto = num(u[3]) - num(u[3]) * num(u[10]) / 100;
                var pvp = red(neto + neto * margen / 100, 5);
                u[4] = margen; u[5] = pvp; u[8] = margen;
            });
            var ptPvp = pCos !== 0 ? red(pCos + pCos * margen / 100, 5) : num($('#AR_PT_PVP').val());
            $('#AR_PT_PVP').val(ptPvp);
            $('#AR_PT_IMP').val(red(ptPvp * uds, 2));
            T.renderG0();
            T.calculaPartidaActual(true);
            T.guardaDatosNodoActual();
            T.renderArbol();
        });

        $('#arbol-btn-app-coste').on('click', function () {
            if (!T.currentG0.length) { alert('No hay unitarios en Composición.'); return; }
            var totC = 0, totV = 0;
            T.currentG0.forEach(function (u) {
                var neto = num(u[3]) - num(u[3]) * num(u[10]) / 100;
                totC += num(u[2]) * neto;
                totV += num(u[2]) * num(u[5]);
            });
            $('#AR_PT_COS').val(red(totC, 5));
            $('#AR_PT_PVP').val(red(totV, 5));
            T.calculaPartidaActual(true);
            T.guardaDatosNodoActual();
            T.renderArbol();
        });

        // G0 eventos
        $('#arbol-btn-add-uni').on('click', function () {
            if (!T.currentEditKey) { alert('Selecciona primero una Partida.'); return; }
            T.abrirSelector('articulos', 'Añadir Unitario a Composición', function (cdar) {
                $.post('/presupuestos/articulo-precio', { cdpt: cdar, ccl: $('#PC_CCL').val(), tipc: $('#PC_TIPC').val() || 'C', fecha: $('#PC_FEC').val(), uds: 1 })
                    .done(function (res) {
                        if (!res || !res.ok || !res.articulo) return;
                        var a = res.articulo;
                        EO.articulosCache[a.id] = {
                            es_mo: EO.familiasMo.indexOf(a.AR_GRP) >= 0 || EO.familiasMo.indexOf(a.AR_FAM) >= 0
                        };
                        var pco = num(a.AR_PCO), mar = num(a.AR_MAR);
                        var pvp = mar !== 0 ? red(pco + pco * mar / 100, 5) : num(a.AR_PVP);
                        T.currentG0.push([a.id, a.AR_PRV || '', 1, pco, mar, pvp, num(a.AR_PTA), num(a.AR_DTO), mar, a.AR_DENO, 0]);
                        T.renderG0();
                        T.guardaDatosNodoActual();
                        T.renderArbol();
                    });
            });
        });
        $(document).on('change', '.g0-inp', function () {
            var idx = parseInt($(this).data('idx'), 10), col = parseInt($(this).data('col'), 10);
            var u = T.currentG0[idx];
            if (!u) return;
            u[col] = (col === 9 || col === 1) ? $(this).val() : num($(this).val());
            var neto = num(u[3]) - num(u[3]) * num(u[10]) / 100;
            if (col === 4 || col === 3 || col === 10) {
                u[5] = red(neto + neto * num(u[4]) / 100, 5);
                u[8] = num(u[4]);
            } else if (col === 5 && neto > 0) {
                var nm = red((num(u[5]) - neto) / neto * 100, 2);
                u[4] = nm; u[8] = nm;
            }
            T.renderG0();
            T.guardaDatosNodoActual();
        });
        $(document).on('click', '.g0-del', function () {
            T.currentG0.splice(parseInt($(this).data('idx'), 10), 1);
            T.renderG0();
            T.guardaDatosNodoActual();
            T.renderArbol();
        });

        // G1 Mediciones eventos
        $('#arbol-btn-add-med').on('click', function () {
            if (!T.currentEditKey) { alert('Selecciona primero una Partida.'); return; }
            T.currentG1.push(['', 1, 0, 0, 0, 1]);
            T.renderG1();
            T.calculaPartidaActual(true);
            T.guardaDatosNodoActual();
        });
        $(document).on('change', '.g1-inp', function () {
            var idx = parseInt($(this).data('idx'), 10), col = parseInt($(this).data('col'), 10);
            var m = T.currentG1[idx];
            if (!m) return;
            m[col] = col === 0 ? $(this).val() : num($(this).val());
            var p = num(m[1]);
            if (num(m[2]) !== 0) p *= num(m[2]);
            if (num(m[3]) !== 0) p *= num(m[3]);
            if (num(m[4]) !== 0) p *= num(m[4]);
            m[5] = red(p, 4);
            T.renderG1();
            T.calculaPartidaActual(true);
            T.guardaDatosNodoActual();
            T.renderArbol();
        });
        $(document).on('click', '.g1-del', function () {
            T.currentG1.splice(parseInt($(this).data('idx'), 10), 1);
            T.renderG1();
            T.calculaPartidaActual(true);
            T.guardaDatosNodoActual();
        });

        // G2 Gantt eventos
        $('#arbol-btn-add-gantt').on('click', function () {
            if (!T.currentEditKey) { alert('Selecciona primero una Partida.'); return; }
            var hoy = dateToDmy(new Date());
            T.currentG2.push([hoy, 1, hoy, '']);
            T.renderG2();
            T.guardaDatosNodoActual();
        });
        $(document).on('change', '.g2-inp', function () {
            var idx = parseInt($(this).data('idx'), 10), col = parseInt($(this).data('col'), 10);
            var g = T.currentG2[idx];
            if (!g) return;
            g[col] = col === 1 ? (parseInt($(this).val() || 0, 10) || 0) : $(this).val();
            var dIni = dmyToDate(g[0]), dFin = dmyToDate(g[2]);
            if (col === 1 && dIni && g[1] >= 0) {
                var nf = new Date(dIni.getTime());
                nf.setDate(nf.getDate() + g[1]);
                g[2] = dateToDmy(nf);
            } else if ((col === 0 || col === 2) && dIni && dFin) {
                if (dFin < dIni) { alert('La fecha fin no puede ser anterior a la fecha inicio.'); g[2] = g[0]; g[1] = 0; }
                else g[1] = Math.round((dFin - dIni) / 86400000);
            }
            T.renderG2();
            T.guardaDatosNodoActual();
        });
        $(document).on('click', '.g2-del', function () {
            T.currentG2.splice(parseInt($(this).data('idx'), 10), 1);
            T.renderG2();
            T.guardaDatosNodoActual();
        });

        $('#btn-lookup-cap').on('click', function () {
            $('#arbol-btn-add-cap').click();
        });

        $(document).on('dblclick', '#tbody-lna-A tr, #tbody-lna-B tr, #tbody-lna-C tr', function () {
            var tbId = $(this).closest('tbody').attr('id') || '';
            var opc = tbId.slice(-1);
            if (['A', 'B', 'C'].indexOf(opc) >= 0) T.abrir(opc);
        });

        // Guardar y Cerrar / Continuar del Árbol
        $('#arbol-btn-guardar-cont').on('click', function () { T.volcarYGuardarDesdeArbol(false); });
        $('#arbol-btn-guardar-cerrar').on('click', function () { T.volcarYGuardarDesdeArbol(true); });
        $('#arbol-btn-salir, #arbol-btn-cerrar-x').on('click', function () {
            if (confirm('¿Cerrar el Árbol sin guardar los últimos cambios, o pulsa Cancelar para guardar primero?')) {
                $('#modal-arbol-ppto').modal('hide');
            }
        });
    });

    // =========================================================================
    // MOTOR INTERACTIVO DIAGRAMA DE GANTT (Replicación de dl-gantt_client.py)
    // =========================================================================
    var ZOOM_PX = [10, 14, 18, 24, 30, 38, 48, 60, 76, 96];

    function parseDmyUtc(s) {
        if (typeof s === 'number' || /^\d+$/.test(String(s || '').trim())) {
            var n = parseInt(s, 10);
            if (n > 0) {
                var yOff = Math.floor(n / 372);
                var v = n - 372 * yOff;
                var m = Math.floor(v / 31) + 1;
                var d = v - 31 * (m - 1) + 1;
                return Date.UTC(yOff + 2000, m - 1, d);
            }
        }
        var m2 = /^(\d{1,2})\/(\d{1,2})\/(\d{4})$/.exec(String(s || '').trim());
        if (!m2) return null;
        return Date.UTC(parseInt(m2[3], 10), parseInt(m2[2], 10) - 1, parseInt(m2[1], 10));
    }

    function utcToDmy(ts) {
        if (ts === null || ts === undefined || isNaN(ts)) return '';
        var d = new Date(ts);
        var dd = String(d.getUTCDate()).padStart(2, '0');
        var mm = String(d.getUTCMonth() + 1).padStart(2, '0');
        return dd + '/' + mm + '/' + d.getUTCFullYear();
    }

    function addDaysUtc(ts, dias) {
        return ts + (dias * 86400000);
    }

    function diffDaysUtc(tsIni, tsFin) {
        return Math.round((tsFin - tsIni) / 86400000);
    }

    EO.gantt = {
        opc: 'A',
        fromArbol: false,
        lineas: [],
        zoom: 4,
        pxPerDay: 24,
        ordenFechas: false,
        soloCapitulos: false,
        dirty: false,
        minTs: null,
        maxTs: null,
        dragState: null
    };

    var G = EO.gantt;

    G.abrir = function (opc, fromArbol) {
        G.fromArbol = !!fromArbol;
        G.opc = opc || (G.fromArbol ? T.opc : (EO.activeOpc || 'A'));
        G.cargarLineasOpcion(G.opc, G.fromArbol);
        $('#gantt-sel-opcion').val(G.opc);
        var idEst = ($('#id').val() || '').trim();
        $('#gantt-lbl-estudio').text('Estudio ' + (idEst || 'Nuevo') + ' · Opc. ' + G.opc);
        G.dirty = false;
        $('#modal-diagrama-gantt').modal('show');
        G.recalcula();
    };

    G.cargarLineasOpcion = function (opc, pullFromArbol) {
        var src = [];
        if (pullFromArbol && $('#modal-arbol-ppto').hasClass('in') && opc === T.opc) {
            src = T.exportarLineasOrdenadasYRenumeradas();
        } else {
            src = (EO.opciones[opc] && EO.opciones[opc].lna) ? EO.opciones[opc].lna : [];
        }
        G.lineas = JSON.parse(JSON.stringify(src || []));
    };

    G.parseTareasLinea = function (ln) {
        var raw = ln[14];
        var list = parseJsonSafe(raw, []);
        return Array.isArray(list) ? list : [];
    };

    G.saveTareasLinea = function (ln, tareas) {
        ln[14] = JSON.stringify(tareas || []);
    };

    G.inicial = function () {
        if (!G.lineas.length) {
            alert('La Opción ' + G.opc + ' no tiene líneas de estudio para planificar.');
            return;
        }
        var hayExistentes = G.lineas.some(function (ln) { return G.parseTareasLinea(ln).length > 0; });
        if (hayExistentes) {
            if (!confirm('¿Reiniciar todas las fechas Gantt de la Opción ' + G.opc + '? Cada partida tomará 10 días de duración escalonados (+1 día por partida).')) {
                return;
            }
        }
        var baseTs = parseDmyUtc($('#PC_FEC').val()) || Date.UTC(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
        G.lineas.forEach(function (ln, idx) {
            var tsIni = addDaysUtc(baseTs, idx);
            var dias = 10;
            var tsFin = addDaysUtc(tsIni, dias - 1);
            G.saveTareasLinea(ln, [[utcToDmy(tsIni), dias, utcToDmy(tsFin), '']]);
        });
        G.dirty = true;
        $('#gantt-status-hint').text('Planificación inicial generada (10 días/partida). Recuerda Guardar o Aplicar.');
        G.recalcula();
    };

    G.recalcula = function () {
        G.zoom = parseInt($('#gantt-slider-zoom').val(), 10) || 4;
        $('#gantt-lbl-zoom').text(G.zoom);
        G.pxPerDay = ZOOM_PX[Math.max(0, Math.min(ZOOM_PX.length - 1, G.zoom - 1))];
        G.ordenFechas = $('#gantt-chk-orden-fechas').is(':checked');
        G.soloCapitulos = $('#gantt-chk-solo-caps').is(':checked');

        var capsMap = {};
        var capsOrden = [];
        var tareas = [];
        var minTs = null;
        var maxTs = null;
        var sinPlanificar = 0;

        G.lineas.forEach(function (ln, lineIdx) {
            var capCod = String(ln[5] || '').trim();
            var capKey = capCod || '__SIN_CAP__';
            if (!capsMap[capKey]) {
                var capNom = capCod ? (EO.capitulos[capCod] || capCod) : 'Sin Capítulo';
                capsMap[capKey] = {
                    key: capKey,
                    codigo: capCod,
                    nombre: capNom,
                    orden: capsOrden.length,
                    minTs: null,
                    maxTs: null
                };
                capsOrden.push(capsMap[capKey]);
            }

            var gList = G.parseTareasLinea(ln);
            if (!gList.length) {
                sinPlanificar++;
                return;
            }

            var artCod = String(ln[0] || '').trim();
            var artCache = EO.articulosCache[artCod];
            var partNom = String(ln[8] || '').trim() || (artCache && artCache.AR_DENO) || artCod;
            var numLin = String(ln[12] || ln[25] || (lineIdx + 1)).trim();

            gList.forEach(function (t, taskIdx) {
                if (!Array.isArray(t)) return;
                var tsIni = parseDmyUtc(t[0]);
                if (tsIni === null) return;
                var dias = Math.max(1, parseInt(t[1] || 1, 10) || 1);
                var tsFin = parseDmyUtc(t[2]);
                if (tsFin !== null && tsFin >= tsIni) {
                    dias = Math.max(1, diffDaysUtc(tsIni, tsFin) + 1);
                } else {
                    tsFin = addDaysUtc(tsIni, dias - 1);
                }

                if (minTs === null || tsIni < minTs) minTs = tsIni;
                if (maxTs === null || tsFin > maxTs) maxTs = tsFin;

                var c = capsMap[capKey];
                if (c.minTs === null || tsIni < c.minTs) c.minTs = tsIni;
                if (c.maxTs === null || tsFin > c.maxTs) c.maxTs = tsFin;

                var descT = String(t[3] || '').trim();
                tareas.push({
                    lineIdx: lineIdx,
                    taskIdx: taskIdx,
                    capKey: capKey,
                    orden: lineIdx,
                    numLin: numLin,
                    artCod: artCod,
                    partNom: partNom,
                    titulo: descT || partNom,
                    descRaw: descT,
                    iniTs: tsIni,
                    finTs: tsFin,
                    dias: dias
                });
            });
        });

        var idEst = ($('#id').val() || '').trim();
        $('#gantt-lbl-estudio').text('Estudio ' + (idEst || 'Nuevo') + ' · Opc. ' + G.opc);

        if (minTs === null || maxTs === null) {
            G.minTs = null;
            G.maxTs = null;
            $('#gantt-lbl-rango').text('Sin tareas planificadas');
            $('#gantt-header-days').empty();
            $('#gantt-grid-rows').html(
                '<div style="padding:40px 24px; text-align:center; color:#64748b;">' +
                '<p style="font-size:14px; font-weight:600; color:#334155; margin-bottom:10px;">No hay partidas con fechas Gantt en la Opción ' + esc(G.opc) + '.</p>' +
                (G.lineas.length
                    ? '<button type="button" class="btn btn-warning" id="gantt-empty-init-btn"><i class="glyphicon glyphicon-flash"></i> Generar Gantt Inicial (10 días por partida)</button>'
                    : '<span>Añade primero líneas o capítulos en el estudio o desde el Árbol.</span>') +
                '</div>'
            );
            $('#gantt-left-rows').html('<div style="padding:20px; color:#94a3b8; font-size:12px;">Sin filas para mostrar.</div>');
            $('#gantt-status-hint').text(sinPlanificar ? (sinPlanificar + ' partidas sin fechas Gantt') : '');
            return;
        }

        // Margen visual: -1 día al inicio, +3 días al final (mínimo 14 días visibles)
        var viewIni = addDaysUtc(minTs, -1);
        var viewFin = addDaysUtc(maxTs, 3);
        var totalDays = Math.max(14, diffDaysUtc(viewIni, viewFin) + 1);
        G.minTs = viewIni;
        G.maxTs = addDaysUtc(viewIni, totalDays - 1);

        var totalProjDias = diffDaysUtc(minTs, maxTs) + 1;
        $('#gantt-lbl-rango').text(utcToDmy(minTs) + ' → ' + utcToDmy(maxTs) + ' (' + totalProjDias + ' días)');
        $('#gantt-status-hint').text(tareas.length + ' tareas' + (sinPlanificar ? (' · ' + sinPlanificar + ' partidas sin fecha') : '') + (G.dirty ? ' · Cambios sin guardar' : ''));

        var capsActivos = capsOrden.filter(function (c) { return c.minTs !== null && c.maxTs !== null; });
        if (G.ordenFechas) {
            capsActivos.sort(function (a, b) { return (a.minTs - b.minTs) || (a.orden - b.orden); });
            tareas.sort(function (a, b) { return (a.iniTs - b.iniTs) || (a.orden - b.orden) || (a.taskIdx - b.taskIdx); });
        }

        // Construir filas finales
        var filas = [];
        if (G.soloCapitulos) {
            capsActivos.forEach(function (c) {
                filas.push({
                    esCap: true,
                    etiqueta: (c.codigo ? (c.codigo + ' - ') : '') + c.nombre,
                    iniTs: c.minTs,
                    finTs: c.maxTs,
                    dias: diffDaysUtc(c.minTs, c.maxTs) + 1
                });
            });
        } else if (G.ordenFechas) {
            var mostrados = {};
            tareas.forEach(function (t) {
                if (!mostrados[t.capKey] && capsMap[t.capKey] && capsMap[t.capKey].minTs !== null) {
                    mostrados[t.capKey] = true;
                    var cc = capsMap[t.capKey];
                    filas.push({
                        esCap: true,
                        etiqueta: (cc.codigo ? (cc.codigo + ' - ') : '') + cc.nombre,
                        iniTs: cc.minTs,
                        finTs: cc.maxTs,
                        dias: diffDaysUtc(cc.minTs, cc.maxTs) + 1
                    });
                }
                filas.push({
                    esCap: false,
                    etiqueta: (t.numLin ? (t.numLin + ' · ') : '') + t.titulo,
                    tarea: t
                });
            });
        } else {
            capsActivos.forEach(function (c) {
                filas.push({
                    esCap: true,
                    etiqueta: (c.codigo ? (c.codigo + ' - ') : '') + c.nombre,
                    iniTs: c.minTs,
                    finTs: c.maxTs,
                    dias: diffDaysUtc(c.minTs, c.maxTs) + 1
                });
                tareas.forEach(function (t) {
                    if (t.capKey === c.key) {
                        filas.push({
                            esCap: false,
                            etiqueta: (t.numLin ? (t.numLin + ' · ') : '') + t.titulo,
                            tarea: t
                        });
                    }
                });
            });
        }

        var canvasW = Math.max($('#gantt-timeline-scroll').width() || 700, totalDays * G.pxPerDay);
        $('#gantt-canvas-inner').css('width', canvasW + 'px');

        // Renderizar cabecera de días y semanas
        var hdrHtml = '<div style="position:relative; height:22px; background:#1e293b; color:#f8fafc; font-size:10px; font-weight:700; border-bottom:1px solid #334155;">';
        var daysHtml = '<div style="position:relative; height:24px; background:#f1f5f9; font-size:10px; color:#334155;">';
        var bgDecorHtml = '';

        for (var i = 0; i < totalDays; i++) {
            var curTs = addDaysUtc(viewIni, i);
            var dt = new Date(curTs);
            var dow = dt.getUTCDay(); // 0=Dom, 1=Lun, 6=Sab
            var x = i * G.pxPerDay;
            var esFinde = (dow === 0 || dow === 6);

            if (esFinde) {
                bgDecorHtml += '<div class="gantt-weekend-col" style="left:' + x + 'px; width:' + G.pxPerDay + 'px;"></div>';
            }
            if (dow === 1 || i === 0) {
                bgDecorHtml += '<div class="gantt-week-line" style="left:' + x + 'px;"></div>';
                hdrHtml += '<div style="position:absolute; left:' + (x + 4) + 'px; top:3px; white-space:nowrap;">' + esc(utcToDmy(curTs)) + '</div>';
            }

            if (G.pxPerDay >= 18) {
                var dayNum = String(dt.getUTCDate()).padStart(2, '0');
                var bgD = esFinde ? '#fee2e2' : 'transparent';
                daysHtml += '<div style="position:absolute; left:' + x + 'px; width:' + G.pxPerDay + 'px; height:24px; line-height:24px; text-align:center; border-right:1px solid #e2e8f0; background:' + bgD + '; box-sizing:border-box;">' + dayNum + '</div>';
            } else if (i % 7 === 0) {
                daysHtml += '<div style="position:absolute; left:' + (x + 2) + 'px; top:5px; font-size:9px; color:#64748b;">' + dt.getUTCDate() + '/' + (dt.getUTCMonth() + 1) + '</div>';
            }
        }
        hdrHtml += '</div>';
        daysHtml += '</div>';
        $('#gantt-header-days').html(hdrHtml + daysHtml);

        // Renderizar filas izquierda y barras derecha
        var leftHtml = '';
        var gridHtml = bgDecorHtml;

        filas.forEach(function (f) {
            if (f.esCap) {
                var iniStrC = utcToDmy(f.iniTs);
                var finStrC = utcToDmy(f.finTs);
                var leftPxC = diffDaysUtc(viewIni, f.iniTs) * G.pxPerDay;
                var widthPxC = Math.max(G.pxPerDay, f.dias * G.pxPerDay);
                leftHtml +=
                    '<div class="gantt-row-left is-cap" title="' + esc(f.etiqueta) + '">' +
                    '<span class="gantt-row-title">' + esc(f.etiqueta) + '</span>' +
                    '<span class="gantt-row-dates">' + esc(iniStrC.slice(0, 5)) + ' · ' + f.dias + 'd · ' + esc(finStrC.slice(0, 5)) + '</span>' +
                    '</div>';
                gridHtml +=
                    '<div class="gantt-grid-row is-cap">' +
                    '<div class="gantt-bar-cap" style="left:' + leftPxC + 'px; width:' + widthPxC + 'px;" title="' + esc(f.etiqueta + ' (' + iniStrC + ' - ' + finStrC + ', ' + f.dias + ' días)') + '">' +
                    esc(f.dias + 'd · ' + f.etiqueta) +
                    '</div></div>';
            } else {
                var t = f.tarea;
                var iniStr = utcToDmy(t.iniTs);
                var finStr = utcToDmy(t.finTs);
                var leftPx = diffDaysUtc(viewIni, t.iniTs) * G.pxPerDay;
                var widthPx = Math.max(G.pxPerDay, t.dias * G.pxPerDay);
                leftHtml +=
                    '<div class="gantt-row-left is-task gantt-open-edit" data-line="' + t.lineIdx + '" data-task="' + t.taskIdx + '" title="Clic para editar: ' + esc(f.etiqueta) + '">' +
                    '<span class="gantt-row-title">&nbsp;&nbsp;' + esc(f.etiqueta) + '</span>' +
                    '<span class="gantt-row-dates">' + esc(iniStr.slice(0, 5)) + ' · ' + t.dias + 'd</span>' +
                    '</div>';
                gridHtml +=
                    '<div class="gantt-grid-row">' +
                    '<div class="gantt-bar-task" data-line="' + t.lineIdx + '" data-task="' + t.taskIdx + '" ' +
                    'style="left:' + leftPx + 'px; width:' + widthPx + 'px;" ' +
                    'title="' + esc(f.etiqueta + '\nInicio: ' + iniStr + '\nFin: ' + finStr + '\nDuración: ' + t.dias + ' días\n(Clic: editar · Arrastra: mover · Borde derecho: duración)') + '">' +
                    '<span class="gantt-bar-lbl">' + esc(t.dias + 'd · ' + t.titulo) + '</span>' +
                    '<div class="gantt-resize-handle" title="Arrastrar para cambiar duración"></div>' +
                    '</div></div>';
            }
        });

        $('#gantt-left-rows').html(leftHtml);
        $('#gantt-grid-rows').css('height', (filas.length * 30) + 'px').html(gridHtml);
    };

    G.abrirEditorTarea = function (lineIdx, taskIdx) {
        var ln = G.lineas[lineIdx];
        if (!ln) return;
        var gList = G.parseTareasLinea(ln);
        var t = gList[taskIdx];
        if (!t) return;

        var artCod = String(ln[0] || '').trim();
        var artCache = EO.articulosCache[artCod];
        var partNom = String(ln[8] || '').trim() || (artCache && artCache.AR_DENO) || artCod;
        var numLin = String(ln[12] || ln[25] || (lineIdx + 1)).trim();

        var tsIni = parseDmyUtc(t[0]);
        var dias = Math.max(1, parseInt(t[1] || 1, 10) || 1);
        var tsFin = parseDmyUtc(t[2]) || (tsIni !== null ? addDaysUtc(tsIni, dias - 1) : null);
        if (tsIni !== null && tsFin !== null && tsFin >= tsIni) {
            dias = Math.max(1, diffDaysUtc(tsIni, tsFin) + 1);
        }

        $('#GT_LINE_IDX').val(lineIdx);
        $('#GT_TASK_IDX').val(taskIdx);
        $('#GT_PARTIDA_LBL').text('Partida [' + numLin + '] ' + partNom + ' (' + artCod + ')');
        $('#GT_INI').val(tsIni !== null ? utcToDmy(tsIni) : (t[0] || ''));
        $('#GT_DIAS').val(dias);
        $('#GT_FIN').val(tsFin !== null ? utcToDmy(tsFin) : (t[2] || ''));
        $('#GT_DESC').val(t[3] || '');
        $('#modal-gantt-editar-tarea').modal('show');
    };

    G.aplicarCambiosAEstudio = function (guardarServidor, cerrarDespues) {
        EO.opciones[G.opc].lna = JSON.parse(JSON.stringify(G.lineas));
        EO.recalcularOpcion(G.opc);
        EO.renderTablaDetalle(G.opc);

        // Si el diálogo dl-arbol-ppto también está abierto en la misma opción, sincronizamos sus líneas
        if ($('#modal-arbol-ppto').hasClass('in') && T.opc === G.opc) {
            Object.keys(T.dtAb).forEach(function (k) {
                var lnT = T.dtAb[k];
                var match = G.lineas.find(function (gl) {
                    return String(gl[25] || '') !== '' && String(gl[25]) === String(lnT[25] || '');
                });
                if (match) {
                    lnT[14] = match[14];
                }
            });
            if (T.currentEditKey && T.dtAb[T.currentEditKey]) {
                T.currentG2 = parseJsonSafe(T.dtAb[T.currentEditKey][14], []);
                T.renderG2();
            }
        }

        G.dirty = false;
        EO.dirty = true;

        if (guardarServidor) {
            EO.guardarEstudio(function () {
                if (cerrarDespues) $('#modal-diagrama-gantt').modal('hide');
            });
        } else if (cerrarDespues) {
            $('#modal-diagrama-gantt').modal('hide');
        }
    };

    // Eventos UI del Diagrama de Gantt
    $(document).ready(function () {
        $('#btn-abrir-gantt').on('click', function () {
            G.abrir(EO.activeOpc || 'A', false);
        });

        $('#arbol-btn-ver-gantt').on('click', function () {
            G.abrir(T.opc || 'A', true);
        });

        $('#gantt-sel-opcion').on('change', function () {
            var nuevaOpc = $(this).val();
            if (nuevaOpc === G.opc) return;
            // Persistir edición en memoria de la opción previa antes de cambiar
            EO.opciones[G.opc].lna = JSON.parse(JSON.stringify(G.lineas));
            EO.renderTablaDetalle(G.opc);
            if (G.dirty) EO.dirty = true;
            G.opc = nuevaOpc;
            G.cargarLineasOpcion(nuevaOpc, G.fromArbol);
            G.dirty = false;
            G.recalcula();
        });

        $('#gantt-chk-orden-fechas, #gantt-chk-solo-caps, #gantt-slider-zoom').on('change input', function () {
            G.recalcula();
        });

        $('#gantt-btn-inicial').on('click', function () {
            G.inicial();
        });

        $(document).on('click', '#gantt-empty-init-btn', function () {
            G.inicial();
        });

        $('#gantt-btn-recalcula').on('click', function () {
            G.recalcula();
        });

        // Sincronizar scroll vertical entre panel izquierdo y cronograma
        $('#gantt-timeline-scroll').on('scroll', function () {
            $('#gantt-left-rows').scrollTop($(this).scrollTop());
        });
        $('#gantt-left-rows').on('scroll', function () {
            $('#gantt-timeline-scroll').scrollTop($(this).scrollTop());
        });

        // Clic en fila izquierda para abrir editor
        $(document).on('click', '.gantt-open-edit', function () {
            G.abrirEditorTarea(parseInt($(this).data('line'), 10), parseInt($(this).data('task'), 10));
        });

        // Arrastre horizontal (mover o redimensionar) sobre barras de tarea
        $(document).on('mousedown', '.gantt-bar-task', function (e) {
            if (e.which !== 1) return;
            e.preventDefault();
            var $bar = $(this);
            var lineIdx = parseInt($bar.data('line'), 10);
            var taskIdx = parseInt($bar.data('task'), 10);
            var ln = G.lineas[lineIdx];
            if (!ln) return;
            var gList = G.parseTareasLinea(ln);
            var t = gList[taskIdx];
            if (!t) return;
            var tsIni = parseDmyUtc(t[0]);
            if (tsIni === null) return;
            var dias = Math.max(1, parseInt(t[1] || 1, 10) || 1);
            var tsFin = parseDmyUtc(t[2]);
            if (tsFin !== null && tsFin >= tsIni) {
                dias = Math.max(1, diffDaysUtc(tsIni, tsFin) + 1);
            }

            G.dragState = {
                $bar: $bar,
                mode: $(e.target).hasClass('gantt-resize-handle') ? 'resize' : 'move',
                startX: e.clientX,
                origLeft: parseFloat($bar.css('left')) || 0,
                origWidth: parseFloat($bar.css('width')) || G.pxPerDay,
                lineIdx: lineIdx,
                taskIdx: taskIdx,
                iniTs: tsIni,
                dias: dias,
                movedPx: 0,
                deltaDays: 0
            };
            $bar.addClass('is-dragging');
        });

        $(document).on('mousemove', function (e) {
            if (!G.dragState) return;
            var ds = G.dragState;
            var dx = e.clientX - ds.startX;
            ds.movedPx = Math.max(ds.movedPx, Math.abs(dx));
            var dDays = Math.round(dx / G.pxPerDay);
            ds.deltaDays = dDays;

            if (ds.mode === 'move') {
                ds.$bar.css('left', (ds.origLeft + dDays * G.pxPerDay) + 'px');
                var nIni = addDaysUtc(ds.iniTs, dDays);
                var nFin = addDaysUtc(nIni, ds.dias - 1);
                $('#gantt-status-hint').text('Mover: ' + utcToDmy(nIni) + ' → ' + utcToDmy(nFin) + ' (' + ds.dias + ' días)');
            } else {
                var nDias = Math.max(1, ds.dias + dDays);
                ds.$bar.css('width', (nDias * G.pxPerDay) + 'px');
                var nFin2 = addDaysUtc(ds.iniTs, nDias - 1);
                $('#gantt-status-hint').text('Duración: ' + utcToDmy(ds.iniTs) + ' → ' + utcToDmy(nFin2) + ' (' + nDias + ' días)');
            }
        });

        $(document).on('mouseup', function () {
            if (!G.dragState) return;
            var ds = G.dragState;
            G.dragState = null;
            ds.$bar.removeClass('is-dragging');

            if (ds.movedPx <= 3 && ds.mode === 'move') {
                G.abrirEditorTarea(ds.lineIdx, ds.taskIdx);
                return;
            }

            if (ds.deltaDays !== 0) {
                var ln = G.lineas[ds.lineIdx];
                var gList = G.parseTareasLinea(ln);
                var t = gList[ds.taskIdx];
                if (t) {
                    if (ds.mode === 'move') {
                        var nIni = addDaysUtc(ds.iniTs, ds.deltaDays);
                        var nFin = addDaysUtc(nIni, ds.dias - 1);
                        t[0] = utcToDmy(nIni);
                        t[1] = ds.dias;
                        t[2] = utcToDmy(nFin);
                    } else {
                        var nDias = Math.max(1, ds.dias + ds.deltaDays);
                        var nFin2 = addDaysUtc(ds.iniTs, nDias - 1);
                        t[1] = nDias;
                        t[2] = utcToDmy(nFin2);
                    }
                    G.saveTareasLinea(ln, gList);
                    G.dirty = true;
                }
            }
            G.recalcula();
        });

        // Recálculo recíproco en el Submodal de Edición de Tarea
        $('#GT_INI, #GT_DIAS').on('change', function () {
            var tsIni = parseDmyUtc($('#GT_INI').val());
            var dias = Math.max(1, parseInt($('#GT_DIAS').val() || 1, 10) || 1);
            $('#GT_DIAS').val(dias);
            if (tsIni !== null) {
                $('#GT_INI').val(utcToDmy(tsIni));
                $('#GT_FIN').val(utcToDmy(addDaysUtc(tsIni, dias - 1)));
            }
        });

        $('#GT_FIN').on('change', function () {
            var tsIni = parseDmyUtc($('#GT_INI').val());
            var tsFin = parseDmyUtc($('#GT_FIN').val());
            if (tsIni !== null && tsFin !== null) {
                if (tsFin < tsIni) {
                    alert('La Fecha Final no puede ser anterior a la Fecha Inicial.');
                    $('#GT_FIN').val($('#GT_INI').val());
                    $('#GT_DIAS').val(1);
                } else {
                    $('#GT_FIN').val(utcToDmy(tsFin));
                    $('#GT_DIAS').val(diffDaysUtc(tsIni, tsFin) + 1);
                }
            }
        });

        $('.gantt-shift-btn').on('click', function () {
            var delta = parseInt($(this).data('days'), 10) || 0;
            var tsIni = parseDmyUtc($('#GT_INI').val());
            var dias = Math.max(1, parseInt($('#GT_DIAS').val() || 1, 10) || 1);
            if (tsIni === null) return;
            var nIni = addDaysUtc(tsIni, delta);
            $('#GT_INI').val(utcToDmy(nIni));
            $('#GT_FIN').val(utcToDmy(addDaysUtc(nIni, dias - 1)));
        });

        $('#GT_BTN_GUARDAR').on('click', function () {
            var lineIdx = parseInt($('#GT_LINE_IDX').val(), 10);
            var taskIdx = parseInt($('#GT_TASK_IDX').val(), 10);
            var tsIni = parseDmyUtc($('#GT_INI').val());
            var tsFin = parseDmyUtc($('#GT_FIN').val());
            var dias = Math.max(1, parseInt($('#GT_DIAS').val() || 1, 10) || 1);
            if (tsIni === null) {
                alert('Introduce una Fecha Inicial válida (dd/mm/yyyy).');
                return;
            }
            if (tsFin === null || tsFin < tsIni) {
                tsFin = addDaysUtc(tsIni, dias - 1);
            } else {
                dias = Math.max(1, diffDaysUtc(tsIni, tsFin) + 1);
            }
            var ln = G.lineas[lineIdx];
            if (!ln) return;
            var gList = G.parseTareasLinea(ln);
            gList[taskIdx] = [utcToDmy(tsIni), dias, utcToDmy(tsFin), $('#GT_DESC').val().trim()];
            G.saveTareasLinea(ln, gList);
            G.dirty = true;
            $('#modal-gantt-editar-tarea').modal('hide');
            G.recalcula();
        });

        $('#GT_BTN_ADD_SUB').on('click', function () {
            var lineIdx = parseInt($('#GT_LINE_IDX').val(), 10);
            var ln = G.lineas[lineIdx];
            if (!ln) return;
            var gList = G.parseTareasLinea(ln);
            var baseIni = parseDmyUtc($('#GT_FIN').val());
            var newIni = baseIni !== null ? addDaysUtc(baseIni, 1) : Date.UTC(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
            var newFin = addDaysUtc(newIni, 4);
            gList.push([utcToDmy(newIni), 5, utcToDmy(newFin), 'Subtarea ' + (gList.length + 1)]);
            G.saveTareasLinea(ln, gList);
            G.dirty = true;
            $('#modal-gantt-editar-tarea').modal('hide');
            G.recalcula();
            G.abrirEditorTarea(lineIdx, gList.length - 1);
        });

        $('#GT_BTN_DEL').on('click', function () {
            if (!confirm('¿Eliminar esta tarea Gantt?')) return;
            var lineIdx = parseInt($('#GT_LINE_IDX').val(), 10);
            var taskIdx = parseInt($('#GT_TASK_IDX').val(), 10);
            var ln = G.lineas[lineIdx];
            if (!ln) return;
            var gList = G.parseTareasLinea(ln);
            gList.splice(taskIdx, 1);
            G.saveTareasLinea(ln, gList);
            G.dirty = true;
            $('#modal-gantt-editar-tarea').modal('hide');
            G.recalcula();
        });

        // Botones pie de modal Gantt
        $('#gantt-btn-aplicar-cerrar').on('click', function () {
            G.aplicarCambiosAEstudio(false, true);
        });

        $('#gantt-btn-guardar').on('click', function () {
            G.aplicarCambiosAEstudio(true, true);
        });

        $('#gantt-btn-salir, #gantt-btn-cerrar-x').on('click', function () {
            if (G.dirty && !confirm('Hay cambios sin aplicar en el Diagrama de Gantt. ¿Salir sin aplicar?')) {
                return;
            }
            $('#modal-diagrama-gantt').modal('hide');
        });

        $('#gantt-btn-imprimir').on('click', function () {
            var idEst = ($('#id').val() || '').trim();
            if (!idEst) {
                alert('Guarda primero el Estudio Obra para poder generar el PDF del Diagrama de Gantt.');
                return;
            }
            $('#GIMP_ID').val(idEst);
            $('#GIMP_OPCION').val(G.opc);
            $('#GIMP_ORDEN').val($('#gantt-chk-orden-fechas').is(':checked') ? '1' : '0');
            $('#GIMP_SOLOCAP').val($('#gantt-chk-solo-caps').is(':checked') ? '1' : '0');
            $('#GIMP_LINEAS').val(JSON.stringify(G.lineas));
            $('#form-imprimir-gantt').submit();
        });
    });
})(jQuery);
