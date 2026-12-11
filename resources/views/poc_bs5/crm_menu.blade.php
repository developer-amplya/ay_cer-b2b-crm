{{-- PoC Bootstrap 5: copia de layouts/crm_menu.blade.php (rama poc/bootstrap-5) --}}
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
        $('title').append(' | ' + capitalizeFirstLetter(current_href) + ' (PoC BS5)');
    });

    function capitalizeFirstLetter(string) { return string.charAt(0).toUpperCase() + string.slice(1); }
</script>
