{{-- Submenú CRM en Bootstrap 5 (sustituirá a layouts/crm_menu al terminar la migración) --}}
<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-expand navbar-default" id="submenu">
            <span class="subbar-label"><i class="bi bi-megaphone"></i> CRM</span>
            <ul class="navbar-nav collapse show" id="one">
                @if (!in_array('visitas',auth()->user()->accesos))
                    <li class="nav-item"><a class="nav-link active" href="visitas">Visitas</a></li>
                @endif
                @if (!in_array('fclientes',auth()->user()->accesos))
                    <li class="nav-item"><a class="nav-link" href="fclientes">Futuros Clientes</a></li>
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
