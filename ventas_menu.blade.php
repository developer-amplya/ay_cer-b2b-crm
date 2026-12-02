<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-shopping-cart"></i> Ventas</span>
            <ul class="nav navbar-nav collapse in" id="one">
                @if (!in_array('presupuestos',auth()->user()->accesos))
                    <li><a href="presupuestos">Estudio Obra</a></li>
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
        var titulos_ventas = {
            'ventas': 'Ventas',
            'presupuestos': 'Estudio Obra',
            'pedidos_cl': 'Pedidos',
            'alb-venta': 'Albaranes',
            'facturas-e': 'Facturas'
        };
        var titulo = titulos_ventas[current_href] || capitalizeFirstLetter(current_href);
        $('title').text('ayCloud | ' + titulo);

        sessionStorage.mainmenu_item = 'ventas';
        $('#main-menu .navbar-left li').removeClass('active');
        $('#main-menu .navbar-left a[href="ventas"]').closest('li').addClass('active');
        $('#submenu a').each(function () {
            var linkPath = (this.pathname || '').replace(/^\//, '');
            if (linkPath === current_href) {
                $(this).closest('li').addClass('active');
            }
        });
    });

    function capitalizeFirstLetter(string) { return string.charAt(0).toUpperCase() + string.slice(1); }
</script>
