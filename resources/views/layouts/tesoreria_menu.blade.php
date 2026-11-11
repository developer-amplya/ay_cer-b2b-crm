<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-euro"></i> Tesorería</span>
            <ul class="nav navbar-nav collapse in" id="one">
                <li><a href="cobros">Cartera Cobros</a></li>
                <li><a href="remesas">Remesas Cobros</a></li>
                <li><a href="mvcaja">Movimientos Caja/Bancos</a></li>
                <li><a href="prtesoreria">Previsión Tesorería</a></li>
                <li><a href="pagos">Cartera Pagos</a></li>
                <li><a href="transferencias">Remesas Pagos</a></li>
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
