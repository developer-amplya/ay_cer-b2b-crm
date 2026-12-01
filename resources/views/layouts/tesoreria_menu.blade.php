<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-euro"></i> Tesorería</span>
            <ul class="nav navbar-nav collapse in" id="one">
                @if (!in_array('cobros', auth()->user()->accesos))
                    <li><a href="cobros">Cartera Cobros</a></li>
                @endif
                @if (!in_array('remesas', auth()->user()->accesos))
                    <li><a href="remesas">Remesas Cobros</a></li>
                @endif
                @if (!in_array('mvcaja', auth()->user()->accesos))
                    <li><a href="mvcaja">Movimientos Caja/Bancos</a></li>
                @endif
                @if (!in_array('prtesoreria', auth()->user()->accesos))
                    <li><a href="prtesoreria">Previsión Tesorería</a></li>
                @endif
                @if (!in_array('pagos', auth()->user()->accesos))
                    <li><a href="pagos">Cartera Pagos</a></li>
                @endif
                @if (!in_array('transferencias', auth()->user()->accesos))
                    <li><a href="transferencias">Remesas Pagos</a></li>
                @endif
            </ul>
        </nav>
    </div>
</div>
<script>
    $(document).ready(function () {
        var current_href = this.location.pathname.substr(1);
        var titulos_tesoreria = {
            'tesoreria': 'Tesorería',
            'cobros': 'Cartera Cobros',
            'remesas': 'Remesas Cobros',
            'mvcaja': 'Movimientos Caja/Bancos',
            'prtesoreria': 'Previsión Tesorería',
            'pagos': 'Cartera Pagos',
            'transferencias': 'Remesas Pagos'
        };
        var titulo = titulos_tesoreria[current_href] || capitalizeFirstLetter(current_href);
        $('title').text('ayCloud | ' + titulo);
    });

    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
</script>
