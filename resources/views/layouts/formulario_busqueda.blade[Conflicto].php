<!-- Modal -->
<div id="formulario-busqueda" class="modal fade" role="dialog">
    <div class="modal-dialog">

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
                    <p><i class="glyphicon glyphicon-filter"></i> Añadir filtro</p>
                    <br>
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
    $(document).ready(function() {

        // cambia el color de fondo del TR al poner el foco en un enlaceb de la línea
        $('.list').on('focus', '.fake-tabindex', function(){
           var padre = this.parent('tr');
           //console.log((padre);
           $(this).parent('tr').css('background-color','red');

        });

        //Responde al evento de teclado INTRO para seleccionar el registro que tiene el foco
    });
</script>
