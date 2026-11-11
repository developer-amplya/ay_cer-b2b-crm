<?php if(session()->has('message')): ?>
    <div class="box no-border">
        <div class="box-tools">
            <p class="alert alert-success alert-dismissible">
                <?php echo session()->pull('message'); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </p>
        </div>
    </div>
<?php elseif(session()->has('warning')): ?>
    <div class="box no-border">
        <div class="box-tools">
            <p class="alert alert-warning alert-dismissible">
                <?php echo session()->pull('warning'); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </p>
        </div>
    </div>
<?php elseif(session()->has('error')): ?>
    <div class="box no-border">
        <div class="box-tools">
            <p class="alert alert-danger alert-dismissible">
                <?php echo session()->pull('error'); ?>

                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </p>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\kikec\SynologyDrive\CRM_CLOUD\Amplya_CRM_Clean\Amplya_CRM\resources\views/errors/errors-and-messages.blade.php ENDPATH**/ ?>