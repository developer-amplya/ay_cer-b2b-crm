<!-- Modal -->
<div id="exportar-sepa-xml" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h2 class="modal-title">Exportar SEPA-XML</h2>
            </div>

            <div class="modal-body">
                
                <!-- ID Remesa pago -->
                <div class="form-group">
                    <label for="id_transferencia"><span class="asterisco">(*)</span> ID Remesa:</label>                    
                    <input type="text" id="id_transferencia" name="id_transferencia"  class="form-control" value="" readonly="readonly">
                </div>

                <!-- Fecha -->
                <div class="form-group" style="overflow: hidden;">
                    <label for="fecha_env" style="float: left; width:100%"><span class="asterisco">(*)</span> Fecha Envío:</label>
                    <div class="span5 col-md-5 calendario">
                        <input type="text" id="fecha_env" name="fecha_env"  class="form-control" value="">
                    </div>
                </div>

                <!-- Fecha -->
                <div class="form-group" style="overflow: hidden;">
                    <label for="fecha_car" style="float: left; width:100%"><span class="asterisco">(*)</span> Fecha Cargo:</label>
                    <div class="span5 col-md-5 calendario">
                        <input type="text" id="fecha_car" name="fecha_car"  class="form-control" value="">
                    </div>
                </div>

            </div>

            <div class="modal-footer">                
                <button type="button" class="btn btn-custom btn-custom-blue" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Cancelar</button>
                <a class="exportar-sepa-xml-btn btn btn-custom btn-custom-red" href="#">
                    <i class="glyphicon glyphicon-plus-sign"></i> Aceptar
                </a>
            </div>
        </div>

    </div>
</div>
