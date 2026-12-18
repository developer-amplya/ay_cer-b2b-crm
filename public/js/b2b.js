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
