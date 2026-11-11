<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-th-large"></i> Almacén</span>
            <ul class="nav navbar-nav collapse in" id="one">
                @if (!in_array('inventario',auth()->user()->accesos))
                    <li><a href="inventario">Inventario</a></li>
                @endif
                @if (!in_array('trasvases',auth()->user()->accesos))
                    <li><a href="trasvases">Trasvases</a></li>
                @endif
                @if (!in_array('reposauto',auth()->user()->accesos))
                    <li><a href="reposauto">Reposición Automática</a></li>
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
