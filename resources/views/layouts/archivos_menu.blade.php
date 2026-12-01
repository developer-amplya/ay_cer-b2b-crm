<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-folder-open"></i> Archivos</span>
            <ul class="nav navbar-nav collapse in" id="one">
                @if (!in_array('clientes',auth()->user()->accesos))
                    <li><a href="clientes">Clientes</a></li>
                @endif
                @if (!in_array('proveedores',auth()->user()->accesos))
                    <li><a href="proveedores">Proveedores</a></li>
                @endif
                @if (!in_array('articulos',auth()->user()->accesos))
                    <li><a href="articulos">Artículos</a></li>
                @endif
                @if (!in_array('almacenes',auth()->user()->accesos))
                    <li><a href="almacenes">Almacenes</a></li>
                @endif
                @if (!in_array('bancos',auth()->user()->accesos))
                    <li><a href="bancos">Bancos</a></li>
                @endif
                @if (!in_array('vendedores',auth()->user()->accesos))
                    <li><a href="vendedores">Captadores / Gestores</a></li>
                @endif
            </ul>
            <span class="subbar-divider"></span>
            <ul class="nav navbar-nav collapse in" id="two">
                @if (!in_array('fpago',auth()->user()->accesos))
                    <li><a href="fpago">F.Pago</a></li>
                @endif
                @if (!in_array('tarifas',auth()->user()->accesos))
                    <li><a href="tarifas">Tarifas</a></li>
                @endif
                @if (!in_array('familias',auth()->user()->accesos))
                    <li><a href="familias">Familias y Grupos</a></li>
                @endif
                @if (!in_array('capitulos',auth()->user()->accesos))
                    <li><a href="capitulos">Capítulos</a></li>
                @endif
                @if (!in_array('categorias',auth()->user()->accesos))
                    <li><a href="categorias">Categorías Profesionales</a></li>
                @endif
                @if (!in_array('actividad-pro',auth()->user()->accesos))
                    <li><a href="actividad-pro">Actividad del Proveedor</a></li>
                @endif
                @if (!in_array('zonas',auth()->user()->accesos))
                    <li><a href="zonas">Zonas</a></li>
                @endif
                @if (!in_array('fcli_acs',auth()->user()->accesos))
                    <li><a href="fcli_acs">Ac. Comerciales</a></li>
                @endif
            </ul>
        </nav>
    </div>
</div>
<script>
    $(document).ready(function () {
        var current_href = this.location.pathname.substr(1);
        var titulos_archivos = {
            'vendedores': 'Captadores / Gestores',
            'capitulos': 'Capítulos',
            'categorias': 'Categorías Profesionales',
            'actividad-pro': 'Actividad del Proveedor',
            'familias': 'Familias y Grupos',
            'fpago': 'Formas de Pago'
        };
        var titulo = titulos_archivos[current_href] || capitalizeFirstLetter(current_href);
        $('title').text('ayCloud | ' + titulo);
    });

    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
</script>
