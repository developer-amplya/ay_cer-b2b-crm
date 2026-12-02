<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-stats"></i> Proyectos</span>
            <ul class="nav navbar-nav collapse in" id="one">
                @if (!in_array('obras-visor-global', auth()->user()->accesos))
                    <li><a href="obras-visor-global">Visor Global de Proyectos</a></li>
                @endif
                @if (!in_array('capitulos', auth()->user()->accesos))
                    <li><a href="capitulos?menu=proyectos">Capítulos</a></li>
                @endif
                @if (!in_array('presupuestos', auth()->user()->accesos))
                    <li><a href="presupuestos?menu=proyectos">Estudio Obra</a></li>
                @endif
            </ul>
        </nav>
    </div>
</div>
<script>
    $(document).ready(function () {
        var current_href = this.location.pathname.substr(1);
        var titulos_proyectos = {
            'proyectos': 'Proyectos',
            'obras-visor-global': 'Visor Global de Proyectos',
            'capitulos': 'Capítulos',
            'presupuestos': 'Estudio Obra'
        };
        var titulo = titulos_proyectos[current_href] || capitalizeFirstLetter(current_href);
        $('title').text('ayCloud | ' + titulo);

        sessionStorage.mainmenu_item = 'proyectos';
        $('#main-menu .navbar-left li').removeClass('active');
        $('#main-menu .navbar-left a[href="proyectos"]').closest('li').addClass('active');
        $('#submenu a').each(function () {
            var linkPath = (this.pathname || '').replace(/^\//, '');
            if (linkPath === current_href) {
                $(this).closest('li').addClass('active');
            }
        });
    });

    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
</script>
