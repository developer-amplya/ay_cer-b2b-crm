<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-bullhorn"></i> CRM</span>
            <ul class="nav navbar-nav collapse in" id="one">
                @if (!in_array('llamadas',auth()->user()->accesos))
                    <li><a href="llamadas">Llamadas</a></li>
                @endif
                @if (!in_array('visitas',auth()->user()->accesos))
                    <li><a href="visitas">Visitas</a></li>
                @endif
                @if (!in_array('fclientes',auth()->user()->accesos))
                    <li><a href="fclientes">Futuros Clientes</a></li>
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
