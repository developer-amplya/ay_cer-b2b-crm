<?php $__env->startSection('content'); ?>

<?php echo $__env->make('layouts.menu', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="container">
    <?php if(session()->has('error') || session()->has('message') || session()->has('warning')): ?>
        <div style="margin-top: 16px;">
            <?php echo $__env->make('errors.errors-and-messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    <?php endif; ?>

    <div class="dashboard-hero">
        <div>
            <h2>Bienvenido, <?php echo e(Auth::user()->nombre); ?></h2>
            <p>Selecciona un módulo del menú superior o accede directamente desde los accesos rápidos.</p>
        </div>
    </div>

    <div class="dashboard-grid">
        <?php if(!in_array('crm', auth()->user()->accesos)): ?>
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-bullhorn"></i></div>
                    <h3 class="module-card-title">CRM Comercial</h3>
                </div>
                <div class="module-card-links">
                    <?php if(!in_array('fclientes', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/fclientes')); ?>" class="module-chip quick-nav-link" data-mainmenu="crm">Futuros Clientes</a>
                    <?php endif; ?>
                    <?php if(!in_array('visitas', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/visitas')); ?>" class="module-chip quick-nav-link" data-mainmenu="crm">Visitas</a>
                    <?php endif; ?>
                    <?php if(!in_array('llamadas', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/llamadas')); ?>" class="module-chip quick-nav-link" data-mainmenu="crm">Llamadas</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!in_array('archivos', auth()->user()->accesos)): ?>
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-folder-open"></i></div>
                    <h3 class="module-card-title">Archivos Maestros</h3>
                </div>
                <div class="module-card-links">
                    <?php if(!in_array('clientes', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/clientes')); ?>" class="module-chip quick-nav-link" data-mainmenu="archivos">Clientes</a>
                    <?php endif; ?>
                    <?php if(!in_array('proveedores', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/proveedores')); ?>" class="module-chip quick-nav-link" data-mainmenu="archivos">Proveedores</a>
                    <?php endif; ?>
                    <?php if(!in_array('articulos', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/articulos')); ?>" class="module-chip quick-nav-link" data-mainmenu="archivos">Artículos</a>
                    <?php endif; ?>
                    <?php if(!in_array('vendedores', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/vendedores')); ?>" class="module-chip quick-nav-link" data-mainmenu="archivos">Vendedores</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!in_array('ventas', auth()->user()->accesos)): ?>
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-shopping-cart"></i></div>
                    <h3 class="module-card-title">Ventas</h3>
                </div>
                <div class="module-card-links">
                    <?php if(!in_array('presupuestos', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/presupuestos')); ?>" class="module-chip quick-nav-link" data-mainmenu="ventas">Presupuestos</a>
                    <?php endif; ?>
                    <?php if(!in_array('pedidos_cl', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/pedidos_cl')); ?>" class="module-chip quick-nav-link" data-mainmenu="ventas">Pedidos</a>
                    <?php endif; ?>
                    <?php if(!in_array('alb-venta', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/alb-venta')); ?>" class="module-chip quick-nav-link" data-mainmenu="ventas">Albaranes</a>
                    <?php endif; ?>
                    <?php if(!in_array('facturas-e', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/facturas-e')); ?>" class="module-chip quick-nav-link" data-mainmenu="ventas">Facturas</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!in_array('compras', auth()->user()->accesos)): ?>
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-inbox"></i></div>
                    <h3 class="module-card-title">Compras</h3>
                </div>
                <div class="module-card-links">
                    <?php if(!in_array('pedidos_pr', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/pedidos_pr')); ?>" class="module-chip quick-nav-link" data-mainmenu="compras">Pedidos</a>
                    <?php endif; ?>
                    <?php if(!in_array('alb-compra', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/alb-compra')); ?>" class="module-chip quick-nav-link" data-mainmenu="compras">Albaranes</a>
                    <?php endif; ?>
                    <?php if(!in_array('facturas-r', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/facturas-r')); ?>" class="module-chip quick-nav-link" data-mainmenu="compras">Facturas</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!in_array('tesoreria', auth()->user()->accesos)): ?>
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-euro"></i></div>
                    <h3 class="module-card-title">Tesorería</h3>
                </div>
                <div class="module-card-links">
                    <a href="<?php echo e(url('/cobros')); ?>" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Cobros</a>
                    <a href="<?php echo e(url('/pagos')); ?>" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Pagos</a>
                    <a href="<?php echo e(url('/remesas')); ?>" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Remesas</a>
                    <a href="<?php echo e(url('/prtesoreria')); ?>" class="module-chip quick-nav-link" data-mainmenu="tesoreria">Previsión</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!in_array('almacen', auth()->user()->accesos)): ?>
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-th-large"></i></div>
                    <h3 class="module-card-title">Almacén</h3>
                </div>
                <div class="module-card-links">
                    <?php if(!in_array('inventario', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/inventario')); ?>" class="module-chip quick-nav-link" data-mainmenu="almacen">Inventario</a>
                    <?php endif; ?>
                    <?php if(!in_array('trasvases', auth()->user()->accesos)): ?>
                        <a href="<?php echo e(url('/trasvases')); ?>" class="module-chip quick-nav-link" data-mainmenu="almacen">Trasvases</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!in_array('produccion', auth()->user()->accesos)): ?>
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-wrench"></i></div>
                    <h3 class="module-card-title">S.A.T. & Producción</h3>
                </div>
                <div class="module-card-links">
                    <a href="<?php echo e(url('/partes')); ?>" class="module-chip quick-nav-link" data-mainmenu="produccion">Asistencias</a>
                    <a href="<?php echo e(url('/maquinas')); ?>" class="module-chip quick-nav-link" data-mainmenu="produccion">Máquinas</a>
                    <a href="<?php echo e(url('/partes-p')); ?>" class="module-chip quick-nav-link" data-mainmenu="produccion">Partes Prod.</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if(!in_array('utilidades', auth()->user()->accesos)): ?>
        <div class="module-card">
            <div>
                <div class="module-card-head">
                    <div class="module-card-icon"><i class="glyphicon glyphicon-cog"></i></div>
                    <h3 class="module-card-title">Utilidades</h3>
                </div>
                <div class="module-card-links">
                    <a href="<?php echo e(url('/parametros')); ?>" class="module-chip quick-nav-link" data-mainmenu="utilidades">Parámetros</a>
                    <a href="<?php echo e(url('/conexcontable')); ?>" class="module-chip quick-nav-link" data-mainmenu="utilidades">Contabilidad</a>
                    <a href="<?php echo e(url('/hmail')); ?>" class="module-chip quick-nav-link" data-mainmenu="utilidades">E-mails</a>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    $(document).ready(function () {
        var rutas_origen = [];
        rutas_origen.push(window.location.href);
        sessionStorage.rutas_origen = JSON.stringify(rutas_origen);

        $('.quick-nav-link').on('click', function () {
            sessionStorage.removeItem('entidad');
            sessionStorage.removeItem('registro_activo');
            sessionStorage.removeItem('registros_entidad_relacionada');
            sessionStorage.removeItem('formulario_obj');
            sessionStorage.accion = 'insertar';
            sessionStorage.mainmenu_item = $(this).data('mainmenu');
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marco', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/layouts/inicio.blade.php ENDPATH**/ ?>