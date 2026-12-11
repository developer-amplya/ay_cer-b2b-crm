/*
 * Bootstrap 5: compatibilidad con el JS compartido que sigue escrito para BS3 (se quita en la tarea 6 de la migración).
 * Se carga después de jQuery y de bootstrap.bundle, y antes de scripts.js.
 */
$(function () {
    // Tooltips con el atributo de BS5 (scripts.js solo inicializa [data-toggle="tooltip"])
    $('[data-bs-toggle="tooltip"]').tooltip();

    // El JS compartido genera alertas y modales con data-dismiss (BS3), que BS5 ya no reconoce
    $(document).on('click', '[data-dismiss="alert"]', function () {
        $(this).closest('.alert').remove();
    });
    $(document).on('click', '[data-dismiss="modal"]', function () {
        $(this).closest('.modal').modal('hide');
    });

    // En BS3 $(x).modal() sin argumentos abre el modal; en BS5 solo crea la instancia
    var bs5Modal = $.fn.modal;
    if (!bs5Modal) { console.error('bs5-compat: $.fn.modal no está definido (¿jQuery cargado antes que Bootstrap?)'); return; }
    $.fn.modal = function (config) {
        return bs5Modal.call(this, arguments.length === 0 ? 'show' : config, arguments[1]);
    };
    $.fn.modal.Constructor = bs5Modal.Constructor;
    $.fn.modal.noConflict = bs5Modal.noConflict;
});
