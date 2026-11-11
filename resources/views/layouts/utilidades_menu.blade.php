<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-cog"></i> Utilidades</span>
            <ul class="nav navbar-nav collapse in" id="one">
                <li><a href="conexcontable">Conexión Contable</a></li>
                <li><a href="importatarifas">Importación Tarifas</a></li>
                <li><a href="parametros">Parámetros</a></li>
                <li><a href="hmail">E-mails Enviados</a></li>
                <li><a href="hincidencias">Incidencias Doc</a></li>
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
