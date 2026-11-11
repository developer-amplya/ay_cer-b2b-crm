<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-shopping-cart"></i> Ventas</span>
            <ul class="nav navbar-nav collapse in" id="one">
                @if (!in_array('presupuestos',auth()->user()->accesos))
                    <li><a href="presupuestos">Presupuestos</a></li>
                @endif
                @if (!in_array('pedidos_cl',auth()->user()->accesos))
                    <li><a href="pedidos_cl">Pedidos</a></li>
                @endif
                @if (!in_array('alb-venta',auth()->user()->accesos))
                    <li><a href="alb-venta">Albaranes</a></li>
                @endif
                @if (!in_array('facturas-e',auth()->user()->accesos))
                    <li><a href="facturas-e">Facturas</a></li>
                @endif
            </ul>
        </nav>
    </div>
</div>
<script>
    $(document).ready(function () {
        var current_href = this.location.pathname.substr(1);
        $('title').append(' | ' + capitalizeFirstLetter(current_href));
    });

    function capitalizeFirstLetter(string) { return string.charAt(0).toUpperCase() + string.slice(1); }
</script>
