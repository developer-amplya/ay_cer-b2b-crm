$(document).ready(function () {

    //Inicializamos y configuramos todos los calendarios
    $('.calendario input').datepicker({
        format: "dd/mm/yyyy",
        weekStart: 1, //Para que empieze lunes
        clearBtn: true, //Botón borrar fecha
        autoclose: true, //Para que se cierre automáticamente al seleccionar una fecha  
        todayHighlight: true //Para que destaque la fecha de hoy
    });
    
});