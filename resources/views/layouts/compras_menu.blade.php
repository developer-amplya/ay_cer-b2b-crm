<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-inbox"></i> Compras</span>
            <ul class="nav navbar-nav collapse in" id="one">
                @if (!in_array('pedidos_pr',auth()->user()->accesos))
                    <li><a href="pedidos_pr">Pedidos</a></li>
                @endif
                @if (!in_array('alb-compra',auth()->user()->accesos))
                    <li><a href="alb-compra">Albaranes</a></li>
                @endif
                @if (!in_array('facturas-r',auth()->user()->accesos))
                    <li><a href="facturas-r">Facturas</a></li>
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

    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
</script>
