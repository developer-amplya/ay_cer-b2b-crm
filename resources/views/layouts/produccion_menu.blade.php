<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-wrench"></i> S.A.T & Producción</span>
            <ul class="nav navbar-nav collapse in" id="one">
                <li><a href="partes">Apertura de Asistencias</a></li>
                <li><a href="maquinas">Máquinas</a></li>
                <li><a href="partes-p">Partes de Producción</a></li>
                <li><a href="posibilidades-produccion">Posibilidades de Producción</a></li>
                <li><a href="necesidades-produccion">Necesidades de Producción</a></li>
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
