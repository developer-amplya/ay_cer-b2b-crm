<?php $__env->startSection('content'); ?>
<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-card-header">
            <div class="auth-card-icon">
                <i class="glyphicon glyphicon-lock"></i>
            </div>
            <h3 class="auth-card-title">Acceso a ayCloud</h3>
            <p class="auth-card-subtitle">Introduce tus credenciales para continuar</p>
        </div>

        <form class="form-horizontal" role="form" method="POST" action="<?php echo e(url('/login')); ?>">
            <?php echo e(csrf_field()); ?>


            <!-- Este include muestra los errores de validación a nivel de servidor -->
            <?php echo $__env->make('errors.errors', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- Aquí se mostrarán los mensajes flash -->
            <?php echo $__env->make('errors.errors-and-messages', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="form-group<?php echo e($errors->has('company') ? ' has-error' : ''); ?>">
                <label for="company">Gestora</label>
                <input id="company" type="text" class="form-control" name="company" placeholder="Ej. amplya" value="<?php echo e(old('company')); ?>" required autofocus>
                <?php if($errors->has('company')): ?>
                <span class="help-block">
                    <strong><?php echo e($errors->first('company')); ?></strong>
                </span>
                <?php endif; ?>
            </div>

            <div class="form-group<?php echo e($errors->has('email') ? ' has-error' : ''); ?>">
                <label for="email">Usuario</label>
                <input id="email" type="text" class="form-control" name="email" placeholder="Nombre de usuario" value="<?php echo e(old('email')); ?>" required>
                <?php if($errors->has('email')): ?>
                <span class="help-block">
                    <strong><?php echo e($errors->first('email')); ?></strong>
                </span>
                <?php endif; ?>
            </div>

            <div class="form-group<?php echo e($errors->has('password') ? ' has-error' : ''); ?>">
                <label for="password">Contraseña</label>
                <input id="password" type="password" class="form-control" name="password" placeholder="••••••••" required autocomplete="off">
                <?php if($errors->has('password')): ?>
                <span class="help-block">
                    <strong><?php echo e($errors->first('password')); ?></strong>
                </span>
                <?php endif; ?>
            </div>

            <div class="form-group" style="margin-top: 22px;">
                <button type="submit" class="btn btn-custom btn-custom-blue btn-auth-submit" name="submitBtn">
                    <i class="glyphicon glyphicon-log-in"></i> Acceder
                </button>
            </div>

            <div class="text-center" style="margin-top: 12px;">
                <a href="<?php echo e(url('/recupera_pass')); ?>" style="font-size: 13px; font-weight: 500;">¿Has olvidado tu contraseña?</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.marco', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/auth/login.blade.php ENDPATH**/ ?>