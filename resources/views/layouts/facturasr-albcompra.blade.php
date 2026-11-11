<!-- Modal -->
<div id="facturasr-albcompra" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h2 class="modal-title">Facturar albarán</h2>
            </div>

            <div class="modal-body">

                <!-- ID albarán -->
                <div class="form-group">
                    <label for="id_alb"><span class="asterisco">(*)</span> ID Albarán:</label>                    
                    <input type="text" id="id_alb" name="id_alb"  class="form-control" value="" readonly="readonly">
                </div>

                <!-- Fecha -->
                <div class="form-group" style="overflow: hidden;">
                    <label for="fecha" style="float: left; width:100%"><span class="asterisco">(*)</span> Fecha:</label>
                    <div class="span5 col-md-5 calendario">
                        <input type="text" id="fecha" name="fecha"  class="form-control" value="">
                    </div>
                </div>

                <!-- Número factura -->
                <div class="form-group">
                    <!--<label for="num_factura">Nº Factura:</label>                    -->
                    <input type="hidden" id="num_factura" name="num_factura"  class="form-control" value="">                 
                </div>

                <!-- Su factura -->
                <div class="form-group">
                    <label for="su_factura"><span class="asterisco">(*)</span> Su Nº Factura:</label>                    
                    <input type="text" id="su_factura" name="su_factura"  class="form-control" value="">                 
                </div>

            </div>

            <div class="modal-footer">                
                <button type="button" class="btn btn-custom btn-custom-blue" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Cancelar</button>
                <a class="facturar-alb-compra btn btn-custom btn-custom-red" href="#">
                    <i class="glyphicon glyphicon-plus-sign"></i> Aceptar
                </a>
            </div>
        </div>

    </div>
</div>
