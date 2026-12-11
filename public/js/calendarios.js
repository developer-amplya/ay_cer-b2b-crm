$(document).ready(function () {

    //Inicializamos y configuramos todos los calendarios
    // La clase .calendario va en el propio <input> en todas las vistas; se mantiene también '.calendario input'
    $('input.calendario, .calendario input').datepicker({
        format: "dd/mm/yyyy",
        weekStart: 1, //Para que empieze lunes
        clearBtn: true, //Botón borrar fecha
        autoclose: true, //Para que se cierre automáticamente al seleccionar una fecha  
        todayHighlight: true //Para que destaque la fecha de hoy
    }).on('show', function () {
        // El datepicker sólo lee el campo al iniciarse o al teclear: si el JS ha escrito
        // la fecha después (al cargar un registro), su fecha interna sigue vacía y al
        // salir sin elegir día borraba el campo. Se relee aquí (sin disparar 'change').
        $(this).datepicker('update');
    });
    
});