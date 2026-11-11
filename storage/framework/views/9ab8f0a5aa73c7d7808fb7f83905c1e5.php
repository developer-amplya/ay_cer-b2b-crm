<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-bullhorn"></i> CRM</span>
            <ul class="nav navbar-nav collapse in" id="one">
                <?php if(!in_array('llamadas',auth()->user()->accesos)): ?>
                    <li><a href="llamadas">Llamadas</a></li>
                <?php endif; ?>
                <?php if(!in_array('visitas',auth()->user()->accesos)): ?>
                    <li><a href="visitas">Visitas</a></li>
                <?php endif; ?>
                <?php if(!in_array('fclientes',auth()->user()->accesos)): ?>
                    <li><a href="fclientes">Futuros Clientes</a></li>
                <?php endif; ?>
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
<?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/layouts/crm_menu.blade.php ENDPATH**/ ?>