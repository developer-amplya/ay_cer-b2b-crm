<div class="unified-topbar">
    <div class="container">
        <nav class="navbar navbar-default unified-navbar">
            <div class="container-fluid">

                <div class="navbar-header">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-menu" aria-expanded="false">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand unified-brand" href="<?php echo e(url('/inicio')); ?>" title="Ir a Inicio">
                        <img src="<?php echo e(asset('images/logo-1.png')); ?>" alt="Logo Amplya">
                    </a>
                </div>

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="main-menu">
                    <ul class="nav navbar-nav navbar-left">
                        <?php if(!in_array('archivos',auth()->user()->accesos)): ?>
                            <li><a href="archivos">Archivos</a></li>
                        <?php endif; ?>
                        <?php if(!in_array('compras',auth()->user()->accesos)): ?>
                            <li><a href="compras">Compras</a></li>
                        <?php endif; ?>
                        <?php if(!in_array('ventas',auth()->user()->accesos)): ?>
                            <li><a href="ventas">Ventas</a></li>
                        <?php endif; ?>
                        <?php if(!in_array('almacen',auth()->user()->accesos)): ?>
                            <li><a href="almacen">Almacén</a></li>
                        <?php endif; ?>
                        <?php if(!in_array('tesoreria',auth()->user()->accesos)): ?>
                            <li><a href="tesoreria">Tesorería</a></li>
                        <?php endif; ?>
                        <?php if(!in_array('crm',auth()->user()->accesos)): ?>
                            <li><a href="crm">CRM</a></li>
                        <?php endif; ?>
                        <?php if(!in_array('produccion',auth()->user()->accesos)): ?>
                            <li><a href="produccion">S.A.T & Producción</a></li>
                        <?php endif; ?>
                        <?php if(!in_array('utilidades',auth()->user()->accesos)): ?>
                            <li><a href="utilidades">Utilidades</a></li>
                        <?php endif; ?>
                    </ul>

                    <ul class="nav navbar-nav navbar-right unified-nav-right">
                        <li>
                            <a class="enlace-tooltip nav-icon-only" href="<?php echo e(url('/mapa_web')); ?>" target="_blank" data-toggle="tooltip" data-placement="bottom" title="Mapa Web (nueva ventana)">
                                <span class="glyphicon glyphicon-equalizer"></span><span class="visible-xs-inline"> Mapa Web</span>
                            </a>
                        </li>
                        <li>
                            <a class="enlace-tooltip nav-icon-only" href="<?php echo e(url('/ayuda')); ?>" target="_blank" data-toggle="tooltip" data-placement="bottom" title="Ayuda (nueva ventana)">
                                <span class="glyphicon glyphicon-info-sign"></span><span class="visible-xs-inline"> Ayuda</span>
                            </a>
                        </li>
                        <li>
                            <?php if(count(Auth::user()->lista_ejercicios) > 1): ?>
                                <a class="enlace-tooltip nav-badge-pill" href="<?php echo e(url('/cambio_bd')); ?>" data-toggle="tooltip" data-placement="bottom" title="Cambiar ejercicio (<?php echo e(strtoupper(Auth::user()->gestora)); ?>)">
                                    <span class="glyphicon glyphicon-list-alt"></span>
                                    <span><?php echo e(!empty(Auth::user()->gestora) ? strtoupper(Auth::user()->gestora).' · ' : ''); ?><?php echo e(strtoupper(Auth::user()->ejercicio)); ?></span>
                                </a>
                            <?php else: ?>
                                <a class="nav-badge-pill" href="#">
                                    <span class="glyphicon glyphicon-briefcase"></span>
                                    <span><?php echo e(!empty(Auth::user()->gestora) ? strtoupper(Auth::user()->gestora).' · ' : ''); ?><?php echo e(strtoupper(Auth::user()->ejercicio)); ?></span>
                                </a>
                            <?php endif; ?>
                        </li>
                        <li>
                            <a class="nav-user-pill" href="#">
                                <span class="glyphicon glyphicon-user"></span>
                                <span><?php echo e(Auth::user()->nombre); ?></span>
                            </a>
                        </li>
                        <li>
                            <a class="nav-logout-btn" href="<?php echo e(url('/logout')); ?>" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" title="Cerrar sesión">
                                <span class="glyphicon glyphicon-log-out"></span> <span>Salir</span>
                            </a>
                        </li>

                        <form id="logout-form" action="<?php echo e(url('/logout')); ?>" method="POST" style="display: none;">
                            <?php echo e(csrf_field()); ?>

                        </form>
                    </ul>
                </div><!-- /.navbar-collapse -->
            </div><!-- /.container-fluid -->
        </nav>
    </div>
</div>
<?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/layouts/menu.blade.php ENDPATH**/ ?>