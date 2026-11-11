<div class="unified-subbar">
    <div class="container">
        <nav class="navbar navbar-default" id="submenu">
            <span class="subbar-label"><i class="glyphicon glyphicon-folder-open"></i> Archivos</span>
            <ul class="nav navbar-nav collapse in" id="one">
                <?php if(!in_array('clientes',auth()->user()->accesos)): ?>
                    <li><a href="clientes">Clientes</a></li>
                <?php endif; ?>
                <?php if(!in_array('proveedores',auth()->user()->accesos)): ?>
                    <li><a href="proveedores">Proveedores</a></li>
                <?php endif; ?>
                <?php if(!in_array('articulos',auth()->user()->accesos)): ?>
                    <li><a href="articulos">Artículos</a></li>
                <?php endif; ?>
                <?php if(!in_array('almacenes',auth()->user()->accesos)): ?>
                    <li><a href="almacenes">Almacenes</a></li>
                <?php endif; ?>
                <?php if(!in_array('bancos',auth()->user()->accesos)): ?>
                    <li><a href="bancos">Bancos</a></li>
                <?php endif; ?>
                <?php if(!in_array('vendedores',auth()->user()->accesos)): ?>
                    <li><a href="vendedores">Vendedores</a></li>
                <?php endif; ?>
            </ul>
            <span class="subbar-divider"></span>
            <ul class="nav navbar-nav collapse in" id="two">
                <?php if(!in_array('fpago',auth()->user()->accesos)): ?>
                    <li><a href="fpago">F.Pago</a></li>
                <?php endif; ?>
                <?php if(!in_array('tarifas',auth()->user()->accesos)): ?>
                    <li><a href="tarifas">Tarifas</a></li>
                <?php endif; ?>
                <?php if(!in_array('familias',auth()->user()->accesos)): ?>
                    <li><a href="familias">Grupos/Familias</a></li>
                <?php endif; ?>
                <?php if(!in_array('sectores',auth()->user()->accesos)): ?>
                    <li><a href="sectores">Sectores</a></li>
                <?php endif; ?>
                <?php if(!in_array('zonas',auth()->user()->accesos)): ?>
                    <li><a href="zonas">Zonas</a></li>
                <?php endif; ?>
                <?php if(!in_array('fcli_acs',auth()->user()->accesos)): ?>
                    <li><a href="fcli_acs">Ac. Comerciales</a></li>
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

    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
</script>
<?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/layouts/archivos_menu.blade.php ENDPATH**/ ?>