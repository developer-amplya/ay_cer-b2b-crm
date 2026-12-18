/* B2B dentro del CRM: selector de cliente activo (y, más abajo, el panel de inicio). */
(function ($) {
    'use strict';

    var csrf = function () { return $('meta[name="csrf-token"]').attr('content'); };

    /* ---------- Cliente activo ---------- */
    var clientes = null;

    function pintarClientes(filtro) {
        var $lista = $('#modal-cliente-lista').empty();
        var f = (filtro || '').toLowerCase();
        var visibles = (clientes || []).filter(function (c) {
            return !f || (c.codigo + ' ' + c.nombre).toLowerCase().indexOf(f) !== -1;
        });
        visibles.forEach(function (c) {
            $('<button type="button" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">')
                .append($('<span>').text(c.nombre))
                .append($('<span class="badge text-bg-light">').text(c.codigo))
                .data('codigo', c.codigo)
                .appendTo($lista);
        });
        $('#modal-cliente-estado').text(
            clientes.length === 0 ? 'No tienes clientes asignados en la gestión.' :
            visibles.length === 0 ? 'Ningún cliente coincide con la búsqueda.' : ''
        ).toggle(clientes.length === 0 || visibles.length === 0);
    }

    $(document).on('show.bs.modal', '#modal-cliente', function () {
        if (clientes !== null) { pintarClientes($('#modal-cliente-buscar').val()); return; }
        $.getJSON(window.location.origin + '/b2b/clientes')
            .done(function (lista) { clientes = lista; pintarClientes(''); })
            .fail(function () { $('#modal-cliente-estado').text('No hemos podido cargar tus clientes. Prueba otra vez en un momento.').show(); });
    });
    $(document).on('shown.bs.modal', '#modal-cliente', function () { $('#modal-cliente-buscar').trigger('focus'); });
    $(document).on('input', '#modal-cliente-buscar', function () { if (clientes) { pintarClientes($(this).val()); } });

    $(document).on('click', '#modal-cliente-lista .list-group-item', function () {
        $.ajax({ url: window.location.origin + '/b2b/cliente', method: 'POST', data: { codigo: $(this).data('codigo') },
                 headers: { 'X-CSRF-TOKEN': csrf() } })
            .done(function () { window.location.reload(); })
            .fail(function (xhr) {
                $('#modal-cliente-estado').text((xhr.responseJSON && xhr.responseJSON.error) || 'No hemos podido elegir ese cliente.').show();
            });
    });
    $(document).on('click', '#modal-cliente-quitar', function () {
        $.ajax({ url: window.location.origin + '/b2b/cliente/quitar', method: 'POST', headers: { 'X-CSRF-TOKEN': csrf() } })
            .always(function () { window.location.reload(); });
    });

    window.abrirSelectorCliente = function () {
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-cliente')).show();
    };
})(jQuery);

/* Tablas del B2B (Mis pedidos): buscador y orden en el navegador */
jQuery(function ($) {
    if (!$.fn.DataTable) { return; }
    $('table.tabla-b2b').each(function () {
        $(this).DataTable({
            paging: true, pageLength: 25, lengthChange: false, info: false,
            order: [[1, 'desc']],
            columnDefs: [{ targets: 'no-orden', orderable: false, searchable: false }],
            language: {
                sSearch: 'Buscar:', sZeroRecords: 'No hay pedidos que coincidan con la búsqueda',
                sEmptyTable: 'No hay pedidos', oPaginate: { sNext: 'Siguiente', sPrevious: 'Anterior', sFirst: 'Primero', sLast: 'Último' }
            }
        });
    });
});

/* Panel de inicio: tarta de pedidos por estado y barras de oportunidades/visitas (datos de /inicio/datos) */
jQuery(function ($) {
    var $panel = $('#panel-inicio');
    if (!$panel.length || typeof Chart === 'undefined') { return; }

    var GRUPOS = ['realizado', 'parcial', 'servido'];
    var ETIQUETAS = ['Realizados', 'Parcialmente servidos', 'Servidos'];
    var COLORES = ['#a8a29e', '#fb923c', '#16a34a'];
    var tarta = null, barras = null, ultimo = null;

    function enlacePedidos(i) {
        if (!ultimo || !ultimo.cliente) { window.abrirSelectorCliente(); return; }
        window.location = $panel.data('pedidos') + '?estado=' + GRUPOS[i] +
            '&desde=' + encodeURIComponent(ultimo.desde) + '&hasta=' + encodeURIComponent(ultimo.hasta);
    }

    function pintarTarta(p) {
        var valores = [p.realizado, p.parcial, p.servido];
        if (!tarta) {
            tarta = new Chart(document.getElementById('grafico-pedidos'), {
                type: 'pie',
                data: { labels: ETIQUETAS, datasets: [{ data: valores, backgroundColor: COLORES, borderColor: '#fff', borderWidth: 2 }] },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: {
                        legend: { position: window.innerWidth < 576 ? 'bottom' : 'right', onClick: null, labels: { boxWidth: 14, generateLabels: function (c) {
                            return Chart.overrides.pie.plugins.legend.labels.generateLabels(c).map(function (l) {
                                l.text = l.text + ' (' + c.data.datasets[0].data[l.index] + ')'; return l;
                            });
                        } } }
                    },
                    onClick: function (e, el) { if (el.length) { enlacePedidos(el[0].index); } },
                    onHover: function (e, el) { e.native.target.style.cursor = el.length ? 'pointer' : 'default'; }
                }
            });
        } else {
            tarta.data.datasets[0].data = valores;
        }
        $('.panel-estado').each(function () {
            var i = +this.value;
            if (tarta.getDataVisibility(i) !== this.checked) { tarta.toggleDataVisibility(i); }
        });
        tarta.update();
        var visibles = valores.filter(function (v, i) { return $('.panel-estado')[i].checked && v > 0; });
        $('#pedidos-vacio').toggleClass('d-none', visibles.length > 0);
    }

    function pintarBarras(a) {
        if (barras) { return; }
        barras = new Chart(document.getElementById('grafico-actividad'), {
            type: 'bar',
            data: { labels: a.meses, datasets: [
                { label: 'Oportunidades de negocio', data: a.oportunidades, backgroundColor: '#ea580c', borderRadius: 4 },
                { label: 'Visitas pendientes', data: a.visitas, backgroundColor: '#1c1917', borderRadius: 4 }
            ] },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 14 } } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } }
            }
        });
    }

    function cargar() {
        $.getJSON($panel.data('url'), { desde: $('#panel-desde').val(), hasta: $('#panel-hasta').val() }).done(function (r) {
            ultimo = r;
            $('#panel-desde').val(r.desde); $('#panel-hasta').val(r.hasta);
            $('#panel-cliente').text(r.cliente ? 'Cliente: ' + r.cliente.nombre : 'Sin cliente elegido: elige uno en la barra de arriba para ver los suyos');
            $('#demo-pedidos').toggleClass('d-none', !r.pedidos.demo);
            $('#demo-actividad').toggleClass('d-none', !r.actividad.demo);
            pintarTarta(r.pedidos);
            pintarBarras(r.actividad);
        });
    }

    $('#panel-desde, #panel-hasta').on('change', function () {
        if ($('#panel-desde').val() && $('#panel-hasta').val()) { cargar(); }
    });
    $('.panel-estado').on('change', function () { if (ultimo) { pintarTarta(ultimo.pedidos); } });
    cargar();
});
