<!-- Modal -->
<div id="albcompra-pedidospr" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">

            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Recepcionar pedido</h4>
            </div>

            <div class="modal-body">

                <!-- ID pedido -->
                <div class="form-group">
                    <label for="id_ped"><span class="asterisco">(*)</span> ID Pedido:</label>                    
                    <input type="text" id="id_ped" name="id_ped"  class="form-control" value="" readonly="readonly">
                </div>
                
                <!-- Su albarán -->
                <div class="form-group">
                    <label for="su_albaran"><span class="asterisco">(*)</span> Su Nº Albarán:</label>                    
                    <input type="text" id="su_albaran" name="su_albaran"  class="form-control" value="">
                </div>

            </div>

            <div class="modal-footer">                
                <button type="button" class="btn btn-custom btn-custom-blue" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Cancelar</button>
                <a class="recepcionar-pedido-pr btn btn-custom btn-custom-red" href="#">
                    <i class="glyphicon glyphicon-plus-sign"></i> Aceptar
                </a>
            </div>
        </div>

    </div>
</div>
