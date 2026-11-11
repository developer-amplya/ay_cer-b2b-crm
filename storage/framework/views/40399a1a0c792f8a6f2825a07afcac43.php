<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>ayCloud</title>
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <!-- Tipografía moderna Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- CSS And JavaScript -->
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset('css/bootstrap.min.css')); ?>"/>
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset('css/jquery.dataTables.min.css')); ?>"/><!-- CSS de los Datatables -->
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset('css/bootstrap-datepicker.css')); ?>"/><!-- CSS de los Datepickers -->
        <link rel="stylesheet" type="text/css" href="<?php echo e(asset('css/custom.css')); ?>?v=2.4"/>

        <link rel="shortcut icon" href="<?php echo e(asset('images/favicon.ico')); ?>" type="image/x-icon">

        <script src="<?php echo e(asset('js/jquery-3.1.1.min.js')); ?>"></script>
        <script src="<?php echo e(asset('js/bootstrap.min.js')); ?>"></script>
        <script src="<?php echo e(asset('js/functions.js')); ?>"></script>
        <script src="<?php echo e(asset('js/jquery.dataTables.min.js')); ?>"></script>
        <script src="<?php echo e(asset('js/datatables_sum.js')); ?>"></script>
        <script src="<?php echo e(asset('js/datagrids.js')); ?>"></script>
        <script src="<?php echo e(asset('js/bootstrap-datepicker.js')); ?>"></script>
        <script src="<?php echo e(asset('js/calendarios.js')); ?>"></script>

    </head>

    <body>
        <input type="hidden" name="csrf-token" value="<?php echo e(csrf_token()); ?>">
        <header class="top-brand-bar">
            <div class="container">
                <div class="brand-bar-inner">
                    <div id="header-left">
                        <a href="<?php echo e(Auth::check() ? url('/inicio') : url('/')); ?>" class="brand-logo-link">
                            <img src="<?php echo e(asset('images/logo-1.png')); ?>" alt="Logo Amplya">
                        </a>
                    </div>
                    <div id="header-right">
                        <?php if(Auth::check()): ?>
                            <div class="header-session-badges">
                                <?php if(!empty(Auth::user()->gestora)): ?>
                                    <span class="session-pill"><i class="glyphicon glyphicon-briefcase"></i> <?php echo e(strtoupper(Auth::user()->gestora)); ?></span>
                                <?php endif; ?>
                                <?php if(!empty(Auth::user()->ejercicio)): ?>
                                    <span class="session-pill session-pill-accent"><i class="glyphicon glyphicon-calendar"></i> <?php echo e(strtoupper(Auth::user()->ejercicio)); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </header>

        <main class="app-main-content">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="app-footer">
            <div class="container">
                <div class="app-footer-bar">
                    <div class="footer-col-left">
                        &copy;<?php echo e(date('Y')); ?> Amplya, S.L. &middot; Versión 2.0
                    </div>
                    <div class="footer-col-center">
                        <a href="<?php echo e(url('/aviso_legal')); ?>">Aviso Legal</a>
                        <span class="footer-dot">&middot;</span>
                        <a href="<?php echo e(url('/politica_cookies')); ?>">Política de Cookies</a>
                    </div>
                    <div class="footer-col-right">
                        <span>Implementado con tecnología</span>
                        <img src="<?php echo e(asset('images/logo-gsbase.png')); ?>" alt="Logotipo de gsBase | Sistema de Desarrollo" title="gsBase | Sistema de Desarrollo" class="footer-gsbase-logo">
                    </div>
                </div>
            </div>
        </footer>

        <script src="<?php echo e(asset('js/list.min.js')); ?>"></script>
        <script src="<?php echo e(asset('js/scripts.js')); ?>"></script>

    </body>

</html>
<?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/layouts/marco.blade.php ENDPATH**/ ?>